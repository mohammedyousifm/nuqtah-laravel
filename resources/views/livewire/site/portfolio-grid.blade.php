<div>
    @if ($this->categories->count() > 1)
        <div class="-mx-4 mb-8 overflow-x-auto px-4 pb-1 [scrollbar-width:none] md:mb-10">
            <div class="mx-auto flex w-max gap-2" role="group" aria-label="{{ __('site.work.filter_label') }}">
                <button type="button" class="filter-btn" wire:click="filter('all')" aria-pressed="{{ $category === 'all' ? 'true' : 'false' }}">{{ __('site.work.all') }}</button>
                @foreach ($this->categories as $cat)
                    <button type="button" class="filter-btn" wire:click="filter('{{ $cat->slug }}')" wire:key="filter-{{ $cat->id }}"
                            aria-pressed="{{ $category === $cat->slug ? 'true' : 'false' }}">{{ $cat->tr('name') }}</button>
                @endforeach
            </div>
        </div>
    @endif

    <p class="sr-only" aria-live="polite">{{ __('site.work.showing', ['count' => $this->projects->count()]) }}</p>

    <ul class="grid gap-5 transition-opacity duration-200 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
        wire:loading.class="opacity-60" wire:target="filter">
        @forelse ($this->projects as $project)
            <li class="work-card-in" wire:key="project-{{ $project->id }}">
                <x-site.portfolio-card :project="$project" />
            </li>
        @empty
            <li class="col-span-full rounded-2xl border border-dashed border-line p-10 text-center">{{ __('site.work.empty') }}</li>
        @endforelse
    </ul>
</div>
