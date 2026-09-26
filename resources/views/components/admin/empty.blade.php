@props(['icon' => 'inbox', 'title', 'text' => null])

<div class="px-6 py-14 text-center">
    <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5"><x-icon :name="$icon" class="size-7" /></span>
    <p class="mt-4 font-semibold text-ink dark:text-white">{{ $title }}</p>
    @if ($text)<p class="mt-1 text-sm">{{ $text }}</p>@endif
    @if ($slot->isNotEmpty())<div class="mt-5">{{ $slot }}</div>@endif
</div>
