{{-- <x-admin.input label="..." name="form.slug" wire:model="form.slug" hint="..." /> --}}
@props(['label' => null, 'name', 'type' => 'text', 'hint' => null, 'required' => false, 'lang' => null])

@php $id = 'f-'.str_replace(['.', '_'], '-', $name); @endphp
<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="a-label">
            {{ $label }}@if ($required)<span class="text-red-500">*</span>@endif
            @if ($lang)<span class="a-lang">{{ $lang }}</span>@endif
        </label>
    @endif
    <input id="{{ $id }}" type="{{ $type }}" {{ $attributes->except('class')->merge(['class' => 'a-input']) }}
           @error($name) aria-invalid="true" @enderror>
    @if ($hint)<p class="a-hint">{{ $hint }}</p>@endif
    @error($name)<p class="a-error">{{ $message }}</p>@enderror
</div>
