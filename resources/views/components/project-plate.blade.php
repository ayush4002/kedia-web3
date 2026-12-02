{{-- Architectural Bento property project card --}}
@props(['project', 'index' => null])
@php $available = $project->available_units_count ?? null; @endphp
<article {{ $attributes->merge(['class' => 'group relative flex flex-col overflow-hidden rounded-2xl border border-paper-300 bg-white transition duration-300 hover:-translate-y-1 hover:border-navy/40 hover:shadow-[0_20px_40px_-20px_rgba(17,19,21,0.18)]']) }}>
    <a href="{{ route('projects.show', $project->slug) }}" class="flex flex-1 flex-col">
        <div class="relative aspect-[4/3] overflow-hidden bg-stone-200">
            <img src="{{ $project->card_image }}" alt="{{ $project->name }}" decoding="async" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            <div class="absolute inset-x-0 top-0 flex flex-wrap items-start gap-2 p-3.5 pr-14">
                <span class="rounded-full px-3 py-1 text-[11px] font-semibold uppercase tracking-wide shadow-sm {{ $project->status === 'completed' ? 'bg-white/95 text-stone-700' : 'bg-navy text-white' }}">
                    {{ $project->status === 'completed' ? __('Completed') : __('Ongoing') }}
                </span>
                <span class="rounded-full bg-white/90 px-3 py-1 text-[11px] font-medium text-stone-700 backdrop-blur-sm">
                    {{ $project->classification }}
                </span>
            </div>
        </div>
        <div class="flex flex-1 flex-col p-5">
            <h3 class="truncate font-serif text-xl font-bold text-ink transition group-hover:text-brass-700">{{ $project->name }}</h3>
            <p class="mt-1 truncate text-sm text-stone-600">{{ $project->location }} · {{ $project->type }}</p>
            <div class="mt-4 flex items-end justify-between gap-3 border-t border-paper-200 pt-4">
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">{{ __('Starting') }}</div>
                    <div class="text-base font-bold text-ink">{{ str_replace(['Starting at ', '*'], '', $project->price_range) }}</div>
                </div>
                <div class="text-right">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">RERA</div>
                    <div class="text-xs font-medium text-stone-600 tabular-nums">{{ $project->rera_number }}</div>
                </div>
            </div>
            @if($available !== null && $project->status !== 'completed')
                <div class="mt-3 flex items-center justify-between text-xs font-semibold text-status-available">
                    <span>{{ $available }} {{ __('units available') }}</span>
                    <span class="text-ink/70 transition group-hover:translate-x-0.5">→</span>
                </div>
            @endif
        </div>
    </a>
    <button type="button" data-wishlist="{{ json_encode($project->shopItem()) }}" aria-pressed="false" aria-label="{{ __('Save to shortlist') }}: {{ $project->name }}"
        class="absolute right-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-white/95 text-stone-600 shadow transition hover:text-brass [&.is-on]:text-brass">
        <svg class="h-[18px] w-[18px] [.is-on_&]:fill-current" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 20s-7-4.4-7-10a4 4 0 017-2.6A4 4 0 0119 10c0 5.6-7 10-7 10z"/></svg>
    </button>
</article>
