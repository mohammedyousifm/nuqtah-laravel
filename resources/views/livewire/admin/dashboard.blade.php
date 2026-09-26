<div>
    <x-admin.page-header :title="'مرحباً، '.auth()->user()->name" description="نظرة سريعة على محتوى الموقع ورسائل العملاء.">
        <a href="{{ route('admin.blog.create') }}" class="a-btn a-btn-primary" wire:navigate><x-icon name="plus" />مقال جديد</a>
        <a href="{{ route('admin.portfolio.create') }}" class="a-btn a-btn-secondary" wire:navigate><x-icon name="plus" />مشروع جديد</a>
        <a href="{{ lroute('home', [], 'ar') }}" target="_blank" rel="noopener" class="a-btn a-btn-secondary"><x-icon name="external" />عرض الموقع</a>
    </x-admin.page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <a href="{{ route($stat['route']) }}" wire:navigate class="a-card group flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-md">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600 transition-colors group-hover:bg-brand-600 group-hover:text-white dark:bg-brand-500/15 dark:text-brand-300">
                    <x-icon :name="$stat['icon']" />
                </span>
                <span class="min-w-0">
                    <span class="block text-sm">{{ $stat['label'] }}</span>
                    <span class="block text-2xl font-bold text-ink dark:text-white">{{ $stat['value'] }}</span>
                    <span class="block text-xs text-slate-500">{{ $stat['sub'] }}</span>
                </span>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.5fr_1fr]">
        <x-admin.card title="أحدث رسائل التواصل" :padded="false">
            <x-slot:actions><a href="{{ route('admin.messages') }}" class="a-btn a-btn-ghost min-h-9" wire:navigate>عرض الكل</a></x-slot:actions>
            @if ($recentMessages->isEmpty())
                <x-admin.empty title="لا توجد رسائل بعد" text="ستظهر هنا طلبات العملاء القادمة من نموذج التواصل." />
            @else
                <ul class="divide-y divide-slate-100 dark:divide-white/10">
                    @foreach ($recentMessages as $message)
                        <li class="flex items-start gap-3 px-5 py-4">
                            <span @class(['mt-2 size-2 shrink-0 rounded-full', 'bg-red-500' => $message->status === 'new', 'bg-slate-300 dark:bg-white/20' => $message->status !== 'new'])></span>
                            <div class="min-w-0 grow">
                                <p class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-ink dark:text-white">{{ $message->name }}</span>
                                    <span class="text-xs text-slate-500" dir="ltr">{{ $message->phone }}</span>
                                </p>
                                <p class="mt-0.5 line-clamp-1 text-sm">{{ $message->message }}</p>
                            </div>
                            <time class="shrink-0 text-xs text-slate-500" datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->locale('ar')->diffForHumans() }}</time>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-admin.card>

        <div class="space-y-6">
            <x-admin.card title="ملخص">
                <dl class="grid grid-cols-2 gap-4 text-center">
                    <div class="rounded-xl bg-slate-50 p-4 dark:bg-white/5"><dt class="text-xs">رسائل هذا الشهر</dt><dd class="mt-1 text-2xl font-bold text-ink dark:text-white">{{ $messagesThisMonth }}</dd></div>
                    <div class="rounded-xl bg-slate-50 p-4 dark:bg-white/5"><dt class="text-xs">صور المكتبة</dt><dd class="mt-1 text-2xl font-bold text-ink dark:text-white">{{ $mediaCount }}</dd></div>
                </dl>
                <p class="mt-4 text-xs text-slate-500">آراء العملاء المنشورة: {{ $testimonialsCount }} — يمكن إضافة إحصائيات الزيارات لاحقاً عبر Google Analytics من إعدادات الموقع.</p>
            </x-admin.card>

            <x-admin.card title="آخر المشاريع" :padded="false">
                <x-slot:actions><a href="{{ route('admin.portfolio.index') }}" class="a-btn a-btn-ghost min-h-9" wire:navigate>الكل</a></x-slot:actions>
                <ul class="divide-y divide-slate-100 dark:divide-white/10">
                    @foreach ($recentProjects as $project)
                        <li>
                            <a href="{{ route('admin.portfolio.edit', $project->id) }}" wire:navigate class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 dark:hover:bg-white/5">
                                <span class="size-12 shrink-0 overflow-hidden rounded-lg bg-slate-100 dark:bg-white/5">
                                    @if ($project->image)<img src="{{ $project->image->urlFor(480) }}" alt="" class="size-full object-cover">@endif
                                </span>
                                <span class="min-w-0 grow">
                                    <span class="block truncate font-semibold text-ink dark:text-white">{{ $project->name_ar }}</span>
                                    <span class="block text-xs text-slate-500">{{ $project->category?->name_ar }}</span>
                                </span>
                                <x-admin.status :on="$project->is_published" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </x-admin.card>

            <x-admin.card title="آخر آراء العملاء" :padded="false">
                <ul class="divide-y divide-slate-100 dark:divide-white/10">
                    @foreach ($recentTestimonials as $testimonial)
                        <li class="px-5 py-3">
                            <p class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-ink dark:text-white">{{ $testimonial->name_ar }}</span>
                                <span class="text-star" aria-label="التقييم {{ $testimonial->rating }} من 5">{{ str_repeat('★', $testimonial->rating) }}</span>
                            </p>
                            <p class="mt-0.5 line-clamp-1 text-sm">{{ $testimonial->body_ar }}</p>
                        </li>
                    @endforeach
                </ul>
            </x-admin.card>
        </div>
    </div>
</div>
