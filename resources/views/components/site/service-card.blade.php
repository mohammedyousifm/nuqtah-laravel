@props(['service'])

<a href="{{ lroute('services.show', $service) }}" class="card card-hover group flex h-full flex-col p-6">
    <span class="icon-tile group-hover:bg-brand-600 group-hover:text-white"><x-icon :name="$service->icon" /></span>
    <h3 class="mt-5 text-lg font-bold">{{ $service->tr('title') }}</h3>
    <p class="mt-2 grow text-[0.9375rem]">{{ $service->tr('short') }}</p>
    <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700">
        <span>{{ __('site.cta.request_service') }}</span>
        <x-icon name="arrow" class="size-4 flip-rtl transition-transform duration-300 group-hover:translate-x-1 rtl:group-hover:-translate-x-1" />
    </span>
</a>
