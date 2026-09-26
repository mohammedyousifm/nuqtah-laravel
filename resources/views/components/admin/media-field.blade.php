{{--
    Single image from the media library: <x-admin.media-field label="الصورة" name="form.image_id" :value="$form['image_id']" />
    The owning component must use WithMediaFields and list the field in mediaFields().
--}}
@props(['label', 'name', 'value' => null, 'hint' => null])

@php $media = $value ? \App\Models\Media::find($value) : null; @endphp
<div>
    <p class="a-label">{{ $label }}</p>
    <div class="flex items-center gap-4 rounded-xl border border-dashed border-slate-300 p-3 dark:border-white/15">
        <div class="grid size-20 shrink-0 place-items-center overflow-hidden rounded-lg bg-slate-100 dark:bg-white/5">
            @if ($media)
                <img src="{{ $media->urlFor(480) }}" alt="" class="size-full object-cover">
            @else
                <x-icon name="image" class="size-7 text-slate-400" />
            @endif
        </div>
        <div class="min-w-0 grow">
            @if ($media)
                <p class="truncate text-sm font-medium text-ink dark:text-white">{{ $media->title ?: $media->original_name }}</p>
                <p class="text-xs text-slate-500" dir="ltr">{{ $media->width }}×{{ $media->height }} · {{ $media->humanSize() }}</p>
            @else
                <p class="text-sm text-slate-500">لم يتم اختيار صورة</p>
            @endif
            <div class="mt-2 flex flex-wrap gap-2">
                <button type="button" class="a-btn a-btn-secondary min-h-9 px-3" @click="$dispatch('open-media-picker', { field: '{{ $name }}', multiple: false })">
                    <x-icon name="image" />{{ $media ? 'تغيير' : 'اختيار صورة' }}
                </button>
                @if ($media)
                    <button type="button" class="a-btn a-btn-ghost min-h-9 px-3 text-red-600" wire:click="$set('{{ $name }}', null)">إزالة</button>
                @endif
            </div>
        </div>
    </div>
    @if ($hint)<p class="a-hint">{{ $hint }}</p>@endif
    @error($name)<p class="a-error">{{ $message }}</p>@enderror
</div>
