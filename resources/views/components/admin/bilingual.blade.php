{{--
    Arabic + English pair for one field: <x-admin.bilingual label="العنوان" name="form.title" required textarea rows="3" />
    Binds to {name}_ar and {name}_en. Only Arabic can be required; empty English falls back to Arabic on the site.
--}}
@props(['label', 'name', 'required' => false, 'textarea' => false, 'rows' => 3, 'hint' => null, 'live' => false])

<div {{ $attributes->merge(['class' => 'grid gap-4 md:grid-cols-2']) }}>
    @foreach (['ar' => 'عربي', 'en' => 'English'] as $lang => $tag)
        @php
            $field = "{$name}_{$lang}";
            $fieldHint = $lang === 'en' ? ($hint ?? 'اتركه فارغاً لعرض النص العربي') : null;
            $dir = $lang === 'ar' ? 'rtl' : 'ltr';
        @endphp
        @if ($textarea)
            @if ($live)
                <x-admin.textarea :label="$label" :name="$field" :rows="$rows" :lang="$tag" :required="$required && $lang === 'ar'" :hint="$fieldHint" :dir="$dir" wire:model.live.debounce.400ms="{{ $field }}" />
            @else
                <x-admin.textarea :label="$label" :name="$field" :rows="$rows" :lang="$tag" :required="$required && $lang === 'ar'" :hint="$fieldHint" :dir="$dir" wire:model="{{ $field }}" />
            @endif
        @else
            @if ($live)
                <x-admin.input :label="$label" :name="$field" :lang="$tag" :required="$required && $lang === 'ar'" :hint="$fieldHint" :dir="$dir" wire:model.live.debounce.400ms="{{ $field }}" />
            @else
                <x-admin.input :label="$label" :name="$field" :lang="$tag" :required="$required && $lang === 'ar'" :hint="$fieldHint" :dir="$dir" wire:model="{{ $field }}" />
            @endif
        @endif
    @endforeach
</div>
