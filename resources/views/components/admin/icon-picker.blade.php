{{-- Grid of sprite icons: <x-admin.icon-picker name="form.icon" :value="$form['icon']" /> --}}
@props(['label' => 'الأيقونة', 'name', 'value' => null])

<div>
    <p class="a-label">{{ $label }}</p>
    <div class="flex flex-wrap gap-1.5 rounded-xl border border-slate-200 p-2 dark:border-white/10" role="radiogroup" aria-label="{{ $label }}">
        @foreach (\App\Support\Icons::CHOICES as $icon)
            <button type="button" wire:click="$set('{{ $name }}', '{{ $icon }}')" role="radio" aria-checked="{{ $value === $icon ? 'true' : 'false' }}" title="{{ $icon }}"
                    @class(['grid size-10 place-items-center rounded-lg transition-colors',
                            'bg-brand-600 text-white' => $value === $icon,
                            'text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-white/10' => $value !== $icon])>
                <x-icon :name="$icon" class="size-5" />
            </button>
        @endforeach
    </div>
    @error($name)<p class="a-error">{{ $message }}</p>@enderror
</div>
