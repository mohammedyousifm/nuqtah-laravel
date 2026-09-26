<?php

namespace App\Support;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Stores uploaded images and generates responsive WebP variants with GD.
 */
class MediaService
{
    public const DISK = 'uploads';

    /** Longest edge of the stored main image. */
    public const MAX_EDGE = 2400;

    /** Responsive widths generated below the original width. */
    public const VARIANT_WIDTHS = [480, 960, 1600];

    public const MAX_UPLOAD_KB = 10240;

    public const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/gif', 'image/svg+xml'];

    public function storeUpload(UploadedFile $file, ?int $userId = null, array $attributes = []): Media
    {
        return $this->store($file->getRealPath(), $file->getClientOriginalName(), $file->getMimeType(), $userId, $attributes);
    }

    /** Import a file from the local filesystem (used by seeders). */
    public function importFile(string $path, array $attributes = []): Media
    {
        return $this->store($path, basename($path), mime_content_type($path) ?: 'application/octet-stream', null, $attributes);
    }

    protected function store(string $source, string $originalName, string $mime, ?int $userId, array $attributes): Media
    {
        if ($mime === 'text/xml' || $mime === 'text/plain') {
            $mime = str_ends_with(strtolower($originalName), '.svg') ? 'image/svg+xml' : $mime;
        }
        if (! in_array($mime, self::ALLOWED_MIMES, true)) {
            throw new InvalidArgumentException("Unsupported file type: {$mime}");
        }

        $dir = 'media/'.now()->format('Y/m');
        $base = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) ?: 'image';
        $base = Str::limit($base, 60, '').'-'.Str::lower(Str::random(6));
        $disk = Storage::disk(self::DISK);

        if ($mime === 'image/svg+xml' || $mime === 'image/gif') {
            $contents = file_get_contents($source);
            if ($mime === 'image/svg+xml') {
                $this->assertSafeSvg($contents);
            }
            $ext = $mime === 'image/gif' ? 'gif' : 'svg';
            $path = "{$dir}/{$base}.{$ext}";
            $disk->put($path, $contents);
            [$width, $height] = $mime === 'image/gif' ? (getimagesize($source) ?: [null, null]) : $this->svgSize($contents);

            return Media::create([
                'disk' => self::DISK, 'path' => $path, 'variants' => null, 'original_name' => $originalName,
                'mime_type' => $mime, 'size' => strlen($contents), 'width' => $width, 'height' => $height,
                'uploaded_by' => $userId, ...$attributes,
            ]);
        }

        $image = $this->load($source, $mime);
        [$image, $width, $height] = $this->fit($image, self::MAX_EDGE);

        // Main file is always WebP: smaller than JPEG/PNG at equal quality.
        $path = "{$dir}/{$base}.webp";
        $disk->put($path, $this->encodeWebp($image, 82));

        $variants = [];
        foreach (self::VARIANT_WIDTHS as $w) {
            if ($w >= $width) {
                continue;
            }
            $h = (int) round($height * $w / $width);
            $resized = imagecreatetruecolor($w, $h);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $w, $h, $width, $height);
            $variantPath = "{$dir}/{$base}-{$w}.webp";
            $disk->put($variantPath, $this->encodeWebp($resized, 78));
            imagedestroy($resized);
            $variants[$w] = $variantPath;
        }
        imagedestroy($image);

        return Media::create([
            'disk' => self::DISK, 'path' => $path, 'variants' => $variants ?: null, 'original_name' => $originalName,
            'mime_type' => 'image/webp', 'size' => $disk->size($path), 'width' => $width, 'height' => $height,
            'uploaded_by' => $userId, ...$attributes,
        ]);
    }

    public function delete(Media $media): void
    {
        $disk = Storage::disk($media->disk);
        $disk->delete(array_merge([$media->path], array_values($media->variants ?? [])));
        $media->delete();
    }

    protected function load(string $source, string $mime): \GdImage
    {
        $image = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($source),
            'image/png' => imagecreatefrompng($source),
            'image/webp' => imagecreatefromwebp($source),
            'image/avif' => imagecreatefromavif($source),
        };
        if (! $image) {
            throw new InvalidArgumentException('The image could not be read.');
        }

        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $orientation = @exif_read_data($source)['Orientation'] ?? 1;
            $image = match ((int) $orientation) {
                3 => imagerotate($image, 180, 0),
                6 => imagerotate($image, -90, 0),
                8 => imagerotate($image, 90, 0),
                default => $image,
            };
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, true);
        imagesavealpha($image, true);

        return $image;
    }

    /** @return array{0: \GdImage, 1: int, 2: int} */
    protected function fit(\GdImage $image, int $maxEdge): array
    {
        $w = imagesx($image);
        $h = imagesy($image);
        if (max($w, $h) <= $maxEdge) {
            return [$image, $w, $h];
        }
        $ratio = $maxEdge / max($w, $h);
        $nw = (int) round($w * $ratio);
        $nh = (int) round($h * $ratio);
        $resized = imagecreatetruecolor($nw, $nh);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($image);

        return [$resized, $nw, $nh];
    }

    protected function encodeWebp(\GdImage $image, int $quality): string
    {
        ob_start();
        imagewebp($image, null, $quality);

        return (string) ob_get_clean();
    }

    /** Reject SVGs that could run script when opened directly. */
    protected function assertSafeSvg(string $svg): void
    {
        if (preg_match('/<script|<foreignObject|\son\w+\s*=|javascript:|<!ENTITY/i', $svg)) {
            throw new InvalidArgumentException('SVG contains unsafe content.');
        }
    }

    /** @return array{0: ?int, 1: ?int} */
    protected function svgSize(string $svg): array
    {
        if (preg_match('/viewBox="[\d.\-]+\s+[\d.\-]+\s+([\d.]+)\s+([\d.]+)"/', $svg, $m)) {
            return [(int) $m[1], (int) $m[2]];
        }

        return [null, null];
    }
}
