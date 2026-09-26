@props(['label' => null, 'name', 'hint' => null, 'required' => false])

@php $id = 'f-'.str_replace(['.', '_'], '-', $name); @endphp
<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="a-label">{{ $label }}@if ($required)<span class="text-red-500">*</span>@endif</label>
    @endif
    <select id="{{ $id }}" {{ $attributes->except('class')->merge(['class' => 'a-input']) }} @error($name) aria-invalid="true" @enderror>
        {{ $slot }}
    </select>
    @if ($hint)<p class="a-hint">{{ $hint }}</p>@endif
    @error($name)<p class="a-error">{{ $message }}</p>@enderror
</div>
