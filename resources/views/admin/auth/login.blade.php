<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ __('admin.auth.title') }} | {{ settings()->tr('site_name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/admin.css'])
</head>
<body class="grid min-h-dvh place-items-center bg-navy-950 p-4">
    <x-icon-sprite />
    <div class="bg-grid pointer-events-none fixed inset-0 [mask-image:radial-gradient(ellipse_at_top,black_20%,transparent_70%)]" aria-hidden="true"></div>

    <main class="relative w-full max-w-md">
        <div class="mb-8 flex items-center justify-center gap-3">
            <svg class="h-12 w-21" aria-hidden="true"><use href="#logo-mark"/></svg>
            <span class="text-2xl font-bold text-white">{{ settings()->tr('site_name') }}</span>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
            <h1 class="text-xl font-bold">{{ __('admin.auth.title') }}</h1>

            @if ($errors->any())
                <div class="mt-5 flex items-start gap-2 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">
                    <x-icon name="alert" class="mt-0.5 size-5 shrink-0" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label for="email" class="a-label">{{ __('admin.auth.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" dir="ltr" class="a-input text-right">
                </div>
                <div>
                    <label for="password" class="a-label">{{ __('admin.auth.password') }}</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" dir="ltr" class="a-input text-right">
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300 text-brand-600">
                    {{ __('admin.auth.remember') }}
                </label>
                <button type="submit" class="a-btn a-btn-primary min-h-12 w-full text-base">
                    <x-icon name="lock" />
                    <span>{{ __('admin.auth.submit') }}</span>
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm text-slate-400">
            <a href="{{ lroute('home', [], 'ar') }}" class="hover:text-white">← العودة إلى الموقع</a>
        </p>
    </main>
</body>
</html>
