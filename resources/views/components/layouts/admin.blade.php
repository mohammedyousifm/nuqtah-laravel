@props(['title' => null])
@php
    use App\Support\AdminNavigation;
    $user = auth()->user();
    $groups = AdminNavigation::groups();
@endphp
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ? $title.' — ' : '' }}لوحة التحكم | {{ settings()->tr('site_name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <script>
        // Apply the saved theme before paint (no flash).
        try {
            const t = localStorage.getItem('nw-admin-theme');
            if (t === 'dark' || (!t && matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark');
        } catch (e) {}
    </script>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-dvh" x-data="{ sidebar: false }" @keydown.escape.window="sidebar = false">
    <x-icon-sprite />

    {{-- Sidebar --}}
    <div x-cloak x-show="sidebar" x-transition.opacity class="fixed inset-0 z-40 bg-navy-950/60 backdrop-blur-sm lg:hidden" @click="sidebar = false"></div>
    <aside class="fixed inset-y-0 start-0 z-50 flex w-72 translate-x-full flex-col bg-navy-900 transition-transform duration-300 lg:translate-x-0"
           :class="sidebar && '!translate-x-0'" aria-label="القائمة الجانبية">
        <div class="flex h-16 items-center justify-between gap-3 border-b border-white/10 px-5">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5" wire:navigate>
                <svg class="h-8 w-14 shrink-0" aria-hidden="true"><use href="#logo-mark"/></svg>
                <span class="leading-tight">
                    <span class="block font-bold text-white">{{ settings()->tr('site_name') }}</span>
                    <span class="block text-[0.7rem] text-slate-400">لوحة التحكم</span>
                </span>
            </a>
            <button type="button" class="a-icon-btn text-slate-400 hover:bg-white/10 hover:text-white lg:hidden" @click="sidebar = false" aria-label="إغلاق القائمة"><x-icon name="close" /></button>
        </div>
        <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5">
            @foreach ($groups as $group)
                <div>
                    @if ($group['title'])
                        <p class="mb-2 px-3 text-[0.7rem] font-semibold tracking-wide text-slate-500">{{ $group['title'] }}</p>
                    @endif
                    <ul class="space-y-1">
                        @foreach ($group['items'] as $item)
                            <li>
                                <a href="{{ route($item['route']) }}" class="a-nav-link" wire:navigate
                                   @if (request()->routeIs($item['active'])) aria-current="page" @endif>
                                    <x-icon :name="$item['icon']" />
                                    <span class="grow">{{ $item['label'] }}</span>
                                    @if (! empty($item['badge']))
                                        <span class="rounded-full bg-red-500 px-2 py-0.5 text-[0.7rem] font-bold text-white">{{ $item['badge'] }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>
        <div class="border-t border-white/10 p-3">
            <a href="{{ lroute('home', [], 'ar') }}" target="_blank" rel="noopener" class="a-nav-link"><x-icon name="external" /><span>عرض الموقع</span></a>
        </div>
    </aside>

    {{-- Main --}}
    <div class="lg:ps-72">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur md:px-6 dark:border-white/10 dark:bg-navy-900/90">
            <button type="button" class="a-icon-btn lg:hidden" @click="sidebar = true" aria-label="فتح القائمة"><x-icon name="menu" /></button>
            <h1 class="min-w-0 grow truncate text-base font-bold">{{ $title }}</h1>

            <button type="button" class="a-icon-btn" x-data
                    @click="document.documentElement.classList.toggle('dark'); try { localStorage.setItem('nw-admin-theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light') } catch (e) {}"
                    aria-label="تبديل الوضع الليلي">
                <x-icon name="moon" class="dark:hidden" /><x-icon name="sun" class="hidden dark:block" />
            </button>

            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" class="flex items-center gap-2 rounded-xl p-1.5 ps-2 hover:bg-slate-100 dark:hover:bg-white/10" @click="open = !open" :aria-expanded="open">
                    <span class="grid size-8 place-items-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ mb_substr($user->name, 0, 1) }}</span>
                    <span class="hidden text-start text-sm leading-tight sm:block">
                        <span class="block font-semibold text-ink dark:text-white">{{ $user->name }}</span>
                        <span class="block text-xs text-slate-500">{{ $user->isAdmin() ? 'مدير' : 'محرر' }}</span>
                    </span>
                </button>
                <div x-cloak x-show="open" x-transition.origin.top class="absolute end-0 mt-2 w-56 rounded-xl border border-slate-200 bg-white p-1.5 shadow-xl dark:border-white/10 dark:bg-navy-800">
                    <p class="truncate px-3 py-2 text-xs text-slate-500" dir="ltr">{{ $user->email }}</p>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="a-btn a-btn-ghost w-full justify-start"><x-icon name="logout" class="flip-rtl" />تسجيل الخروج</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-7xl p-4 md:p-6 lg:p-8">
            {{ $slot }}
        </main>
    </div>

    <livewire:admin.media-picker />

    {{-- Toasts: $this->dispatch('notify', message: '...', type: 'success|error') or session('notify') --}}
    <div x-data="toasts(@js(session('notify')))" @notify.window="push($event.detail)" aria-live="polite"
         class="pointer-events-none fixed inset-x-4 bottom-4 z-[70] flex flex-col items-center gap-2 sm:inset-x-auto sm:start-6">
        <template x-for="toast in list" :key="toast.id">
            <div x-show="toast.visible" x-transition
                 class="pointer-events-auto flex w-full max-w-sm items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-white shadow-lg"
                 :class="toast.type === 'error' ? 'bg-red-600' : 'bg-navy-800 ring-1 ring-white/10'">
                <x-icon name="check-circle" class="size-5 shrink-0 text-emerald-400" x-show="toast.type !== 'error'" />
                <x-icon name="alert" class="size-5 shrink-0" x-show="toast.type === 'error'" />
                <span x-text="toast.message"></span>
            </div>
        </template>
    </div>
</body>
</html>
