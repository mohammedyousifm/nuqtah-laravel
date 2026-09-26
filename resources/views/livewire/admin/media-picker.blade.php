<div>
    <x-admin.modal wire:model="open" :title="$multiple ? 'اختيار صور' : 'اختيار صورة'" size="max-w-5xl">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row">
            <label class="relative grow">
                <span class="sr-only">بحث</span>
                <x-icon name="search" class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="ابحث باسم الصورة…" class="a-input ps-9">
            </label>
            <label class="a-btn a-btn-secondary cursor-pointer">
                <x-icon name="upload" />
                <span wire:loading.remove wire:target="uploads">رفع صور جديدة</span>
                <span wire:loading wire:target="uploads">جارٍ الرفع…</span>
                <input type="file" wire:model="uploads" multiple accept="image/*" class="sr-only">
            </label>
        </div>
        @error('uploads.*') <p class="a-error mb-3">{{ $message }}</p> @enderror

        @php $items = $this->items; @endphp
        @if ($items->isEmpty())
            <x-admin.empty icon="image" title="لا توجد صور" text="ارفع صورة جديدة للبدء." />
        @else
            <ul class="grid grid-cols-2 gap-3 xs:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                @foreach ($items->take($perPage) as $media)
                    @php $isSelected = in_array($media->id, $selected, true); @endphp
                    <li wire:key="pick-{{ $media->id }}">
                        <button type="button" wire:click="toggle({{ $media->id }})" aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                                @class(['group relative block w-full overflow-hidden rounded-xl border-2 bg-slate-100 text-start dark:bg-white/5',
                                        'border-brand-600 ring-4 ring-brand-500/20' => $isSelected, 'border-transparent hover:border-slate-300' => ! $isSelected])>
                            <img src="{{ $media->urlFor(480) }}" alt="{{ $media->alt() }}" loading="lazy" class="aspect-square w-full object-cover">
                            @if ($isSelected)
                                <span class="absolute end-2 top-2 grid size-6 place-items-center rounded-full bg-brand-600 text-white"><x-icon name="check" class="size-4" /></span>
                            @endif
                            <span class="block truncate px-2 py-1.5 text-xs">{{ $media->title ?: $media->original_name }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>
            @if ($items->count() > $perPage)
                <div class="mt-4 text-center"><button type="button" class="a-btn a-btn-secondary" wire:click="loadMore">عرض المزيد</button></div>
            @endif
        @endif

        <x-slot:footer>
            <span class="me-auto text-sm text-slate-500">{{ count($selected) ? 'تم اختيار '.count($selected) : 'لم يتم اختيار شيء' }}</span>
            <button type="button" class="a-btn a-btn-secondary" @click="open = false">إلغاء</button>
            <button type="button" class="a-btn a-btn-primary" wire:click="choose" @disabled(! $selected)>اعتماد الاختيار</button>
        </x-slot:footer>
    </x-admin.modal>
</div>
