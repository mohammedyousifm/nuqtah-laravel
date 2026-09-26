@props(['label' => null, 'name', 'rows' => 4, 'hint' => null, 'required' => false, 'lang' => null])

@php $id = 'f-'.str_replace(['.', '_'], '-', $name); @endphp
<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="a-label">
            {{ $label }}@if ($required)<span class="text-red-500">*</span>@endif
            @if ($lang)<span class="a-lang">{{ $lang }}</span>@endif
        </label>
    @endif
    <textarea id="{{ $id }}" rows="{{ $rows }}" {{ $attributes->except('class')->merge(['class' => 'a-input resize-y leading-7']) }}
              @error($name) aria-invalid="true" @enderror></textarea>
    @if ($hint)<p class="a-hint">{{ $hint }}</p>@endif
    @error($name)<p class="a-error">{{ $message }}</p>@enderror
</div>
