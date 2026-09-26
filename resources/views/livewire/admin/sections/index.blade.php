<div>
    <x-admin.page-header title="نصوص الأقسام" description="العناوين والنصوص التعريفية لكل قسم في الموقع. المحتوى نفسه (الخدمات، الأعمال…) يُدار من صفحاته." />

    <ul class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($config as $key => $item)
            @php $section = $sections->get($key); @endphp
            <li>
                <a href="{{ in_array($key, ['hero', 'about']) ? route("admin.{$key}") : route('admin.sections.edit', $key) }}" wire:navigate
                   class="a-card group flex h-full flex-col p-5 transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-md">
                    <span class="flex items-center justify-between gap-2">
                        <span class="font-bold text-ink dark:text-white">{{ $item['title'] }}</span>
                        @if ($section && in_array('visible', $item['fields']))
                            <x-admin.status :on="$section->is_visible" on-label="ظاهر" />
                        @endif
                    </span>
                    <span class="mt-2 line-clamp-2 grow text-sm">{{ $section?->title_ar ?: '—' }}</span>
                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-700 dark:text-brand-300">تعديل <x-icon name="arrow" class="size-4 flip-rtl" /></span>
                </a>
            </li>
        @endforeach
    </ul>
</div>
