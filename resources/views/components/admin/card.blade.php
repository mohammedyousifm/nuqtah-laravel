@props(['title' => null, 'description' => null, 'padded' => true])

<section {{ $attributes->merge(['class' => 'a-card']) }}>
    @if ($title || isset($actions))
        <div class="a-card-head">
            <div>
                @if ($title)<h3 class="a-card-title">{{ $title }}</h3>@endif
                @if ($description)<p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ $description }}</p>@endif
            </div>
            @isset($actions)<div class="flex items-center gap-2">{{ $actions }}</div>@endisset
        </div>
    @endif
    <div @class(['p-5' => $padded])>{{ $slot }}</div>
</section>
