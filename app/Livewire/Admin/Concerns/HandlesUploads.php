<?php

namespace App\Livewire\Admin\Concerns;

use App\Http\Requests\Admin\MediaUploadRequest;
use App\Models\Media;
use App\Support\MediaService;
use InvalidArgumentException;
use Livewire\WithFileUploads;

/**
 * Shared upload handling for the media library and the media picker.
 * Files are validated, then converted to WebP with responsive sizes by MediaService.
 */
trait HandlesUploads
{
    use WithFileUploads;

    public array $uploads = [];

    /** @return array<int, Media> */
    protected function storeUploads(): array
    {
        $this->authorize('create', Media::class);
        $this->validate(MediaUploadRequest::rulesFor(), [], __('admin.fields'));

        $stored = [];
        foreach ($this->uploads as $file) {
            try {
                $stored[] = app(MediaService::class)->storeUpload($file, auth()->id(), [
                    'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                ]);
            } catch (InvalidArgumentException $e) {
                $this->toast($file->getClientOriginalName().': '.$e->getMessage(), 'error');
            }
        }
        $this->reset('uploads');

        if ($stored) {
            $this->toast(count($stored) === 1 ? 'تم رفع الصورة.' : 'تم رفع '.count($stored).' صور.');
        }

        return $stored;
    }
}
