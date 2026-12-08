<div>
    <x-admin.page-header :title="'مرحباً، '.auth()->user()->name" description="نظرة سريعة على محتوى الموقع وإحصائيات الزيارات.">
        <a href="{{ route('admin.blog.create') }}" class="a-btn a-btn-primary" wire:navigate><x-icon name="plus" />مقال جديد</a>
        <a href="{{ route('admin.portfolio.create') }}" class="a-btn a-btn-secondary" wire:navigate><x-icon name="plus" />مشروع جديد</a>
        <a href="{{ lroute('home', [], 'ar') }}" target="_blank" rel="noopener" class="a-btn a-btn-secondary"><x-icon name="external" />عرض الموقع</a>
    </x-admin.page-header>

    {{-- Stats row --}}
    <div class="grid gap-4 grid-cols-2 md:grid-cols-3 xl:grid-cols-6">
        @foreach ($stats as $stat)
            <a href="{{ route($stat['route']) }}" wire:navigate class="a-card group flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-md">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600 transition-colors group-hover:bg-brand-600 group-hover:text-white dark:bg-brand-500/15 dark:text-brand-300">
                    <x-icon :name="$stat['icon']" />
                </span>
                <span class="min-w-0">
                    <span class="block text-sm">{{ $stat['label'] }}</span>
                    <span class="block text-2xl font-bold text-ink dark:text-white">{{ number_format($stat['value']) }}</span>
                    <span class="block text-xs text-slate-500">{{ $stat['sub'] }}</span>
                </span>
            </a>
        @endforeach
    </div>

    {{-- Analytics section --}}
    <div class="mt-6 grid gap-6 xl:grid-cols-[1.5fr_1fr]">
        {{-- Daily visits chart --}}
        <x-admin.card title="الزيارات اليومية" description="آخر 30 يوم">
            @php
                $maxVisits = $dailyVisits->max() ?: 1;
                $days = collect();
                for ($i = 29; $i >= 0; $i--) {
                    $date = now()->subDays($i)->format('Y-m-d');
                    $days->put($date, $dailyVisits[$date] ?? 0);
                }
                $barWidth = 100 / 30;
            @endphp
            @if ($days->sum() === 0)
                <x-admin.empty title="لا توجد بيانات بعد" text="ستظهر هنا إحصائيات الزيارات بعد أول زيارة للموقع." />
            @else
                <div class="overflow-x-auto">
                    <svg viewBox="0 0 600 200" class="w-full min-w-[500px]" preserveAspectRatio="xMidYMid meet">
                        {{-- Y-axis labels --}}
                        <text x="0" y="15" class="fill-slate-400 dark:fill-slate-500" font-size="11">{{ number_format($maxVisits) }}</text>
                        <text x="0" y="95" class="fill-slate-400 dark:fill-slate-500" font-size="11">{{ number_format((int) ($maxVisits / 2)) }}</text>
                        <text x="0" y="170" class="fill-slate-400 dark:fill-slate-500" font-size="11">0</text>
                        {{-- Grid lines --}}
                        <line x1="40" y1="10" x2="590" y2="10" stroke="currentColor" stroke-opacity="0.1" />
                        <line x1="40" y1="90" x2="590" y2="90" stroke="currentColor" stroke-opacity="0.1" />
                        <line x1="40" y1="170" x2="590" y2="170" stroke="currentColor" stroke-opacity="0.1" />
                        {{-- Bars --}}
                        @foreach ($days as $date => $count)
                            @php
                                $index = $loop->index;
                                $barH = $maxVisits > 0 ? ($count / $maxVisits) * 155 : 0;
                                $x = 45 + $index * 18;
                                $y = 170 - $barH;
                            @endphp
                            <rect x="{{ $x }}" y="{{ $y }}" width="13" height="{{ max($barH, 1) }}" rx="2" class="fill-brand-500 dark:fill-brand-400" opacity="{{ $count > 0 ? 1 : 0.2 }}">
                                <title>{{ $date }}: {{ number_format($count) }}</title>
                            </rect>
                            @if ($index % 5 === 0 || $loop->last)
                                <text x="{{ $x + 6 }}" y="190" text-anchor="middle" class="fill-slate-400 dark:fill-slate-500" font-size="9">{{ \Carbon\Carbon::parse($date)->format('m/d') }}</text>
                            @endif
                        @endforeach
                    </svg>
                </div>
            @endif
        </x-admin.card>

        <div class="space-y-6">
            {{-- Top pages --}}
            <x-admin.card title="أكثر الصفحات زيارة" :padded="false">
                @if ($topPages->isEmpty())
                    <x-admin.empty title="لا توجد بيانات" />
                @else
                    <ul class="divide-y divide-slate-100 dark:divide-white/10">
                        @foreach ($topPages as $url => $count)
                            <li class="flex items-center justify-between gap-3 px-5 py-3">
                                <span class="min-w-0 truncate text-sm text-ink dark:text-white" dir="ltr">{{ $url }}</span>
                                <span class="shrink-0 rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700 dark:bg-brand-500/15 dark:text-brand-300">{{ number_format($count) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.card>

            {{-- Traffic sources --}}
            <x-admin.card title="مصادر الزيارات" :padded="false">
                @if ($topReferrers->isEmpty())
                    <x-admin.empty title="لا توجد مصادر خارجية" text="جميع الزيارات مباشرة." />
                @else
                    <ul class="divide-y divide-slate-100 dark:divide-white/10">
                        @foreach ($topReferrers as $host => $count)
                            <li class="flex items-center justify-between gap-3 px-5 py-3">
                                <span class="flex items-center gap-2 min-w-0">
                                    <x-icon name="globe" class="size-4 shrink-0 text-slate-400" />
                                    <span class="truncate text-sm text-ink dark:text-white" dir="ltr">{{ $host }}</span>
                                </span>
                                <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-white/10 dark:text-slate-300">{{ number_format($count) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.card>

            {{-- Devices --}}
            <x-admin.card title="الأجهزة">
                @php
                    $totalDevices = $deviceBreakdown->sum() ?: 1;
                    $deviceLabels = ['desktop' => 'حاسوب', 'mobile' => 'جوال', 'tablet' => 'لوحي'];
                    $deviceColors = ['desktop' => 'bg-brand-500', 'mobile' => 'bg-emerald-500', 'tablet' => 'bg-amber-500'];
                @endphp
                @if ($deviceBreakdown->isEmpty())
                    <x-admin.empty title="لا توجد بيانات" />
                @else
                    <div class="mb-4 flex h-4 overflow-hidden rounded-full bg-slate-100 dark:bg-white/10">
                        @foreach (['desktop', 'mobile', 'tablet'] as $type)
                            @php $pct = round(($deviceBreakdown[$type] ?? 0) / $totalDevices * 100); @endphp
                            @if ($pct > 0)
                                <div class="{{ $deviceColors[$type] }} transition-all" style="width: {{ $pct }}%"></div>
                            @endif
                        @endforeach
                    </div>
                    <div class="flex flex-wrap gap-4 text-sm">
                        @foreach (['desktop', 'mobile', 'tablet'] as $type)
                            @php $count = $deviceBreakdown[$type] ?? 0; @endphp
                            <span class="flex items-center gap-2">
                                <span class="size-3 rounded-full {{ $deviceColors[$type] }}"></span>
                                {{ $deviceLabels[$type] }}
                                <span class="font-semibold text-ink dark:text-white">{{ round($count / $totalDevices * 100) }}%</span>
                                <span class="text-slate-500">({{ number_format($count) }})</span>
                            </span>
                        @endforeach
                    </div>
                @endif
            </x-admin.card>

            {{-- Browsers --}}
            <x-admin.card title="المتصفحات">
                @if ($browserBreakdown->isEmpty())
                    <x-admin.empty title="لا توجد بيانات" />
                @else
                    @php $totalBrowsers = $browserBreakdown->sum() ?: 1; @endphp
                    <div class="space-y-3">
                        @foreach ($browserBreakdown as $browser => $count)
                            @php $pct = round($count / $totalBrowsers * 100); @endphp
                            <div>
                                <div class="mb-1 flex items-center justify-between text-sm">
                                    <span class="text-ink dark:text-white">{{ $browser }}</span>
                                    <span class="text-slate-500">{{ $pct }}% ({{ number_format($count) }})</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-white/10">
                                    <div class="h-full rounded-full bg-brand-500 dark:bg-brand-400 transition-all" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-admin.card>
        </div>
    </div>

    {{-- Content section --}}
    <div class="mt-6 grid gap-6 xl:grid-cols-[1.5fr_1fr]">
        <x-admin.card title="أحدث رسائل التواصل" :padded="false">
            <x-slot:actions><a href="{{ route('admin.messages') }}" class="a-btn a-btn-ghost min-h-9" wire:navigate>عرض الكل</a></x-slot:actions>
            @if ($recentMessages->isEmpty())
                <x-admin.empty icon="monitor" title="لا توجد رسائل بعد" text="ستظهر هنا طلبات العملاء القادمة من نموذج التواصل." />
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
                <p class="mt-4 text-xs text-slate-500">آراء العملاء المنشورة: {{ $testimonialsCount }} — تتبع الزيارات مفعّل تلقائياً.</p>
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
