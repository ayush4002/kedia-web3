{{-- Unit Bento card with shortlist and compare --}}
@props(['unit', 'layout' => 'grid'])
@php $img = $unit->relationLoaded('project') && $unit->project ? \App\Models\Project::media($unit->project->cover_image, 600) : null; @endphp
<article {{ $attributes->merge(['class' => 'group relative flex flex-col overflow-hidden rounded-2xl border border-paper-300 bg-white transition duration-300 hover:-translate-y-0.5 hover:border-navy/40 hover:shadow-[0_18px_36px_-18px_rgba(17,19,21,0.16)] ' . ($layout === 'list' ? 'sm:flex-row' : '')]) }}>
    <a href="{{ $unit->url }}" class="block {{ $layout === 'list' ? 'sm:w-60 sm:flex-none' : '' }}" tabindex="-1" aria-hidden="true">
        <div class="relative {{ $layout === 'list' ? 'aspect-[4/3] sm:aspect-auto sm:h-full' : 'aspect-[4/3]' }} overflow-hidden bg-stone-200">
            @if($img)
                <img src="{{ $img }}" alt="" decoding="async" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            @endif
            <x-status-pill :status="$unit->status" class="absolute left-3 top-3 !bg-white/95 shadow-sm" />
        </div>
    </a>
    <div class="flex flex-1 flex-col p-5">
        <div class="text-xs font-semibold uppercase tracking-wide text-brass-700">{{ $unit->project_name }}</div>
        <h3 class="mt-1 font-serif text-lg font-bold leading-snug text-ink"><a href="{{ $unit->url }}" class="hover:text-brass-700">{{ $unit->title }}</a></h3>
        <div class="mt-2.5 flex flex-wrap gap-x-3.5 gap-y-1 text-xs font-medium text-stone-600 tabular-nums">
            <span class="font-semibold text-ink">{{ $unit->unit_code }}</span>
            <span>{{ \App\Support\Format::inr($unit->area_sqft) }} {{ __('sq ft') }}</span>
            @if($unit->unit_type !== 'Plot')<span>{{ $unit->bedrooms }} {{ __('BHK') }} · {{ $unit->bathrooms }} {{ __('baths') }}</span>@endif
            <span>{{ $unit->facing }}</span>
        </div>
        <div class="mt-auto flex items-end justify-between gap-3 border-t border-paper-200 pt-4">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">{{ __('All-inclusive') }}</div>
                <div class="text-xl font-bold text-ink tabular-nums">{{ $unit->price_formatted }}</div>
            </div>
            <div class="flex gap-1.5">
                <button type="button" data-compare="{{ json_encode(['id' => 'unit-' . $unit->id, 'title' => $unit->unit_code . ' · ' . $unit->project_name]) }}" aria-pressed="false" aria-label="{{ __('Compare') }} {{ $unit->unit_code }}" title="{{ __('Compare') }}"
                    class="grid h-9 w-9 place-items-center rounded-full border border-paper-300 text-stone-600 transition hover:border-navy-900 hover:text-ink [&.is-on]:border-navy-900 [&.is-on]:bg-navy-900 [&.is-on]:text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M7 4v16M17 4v16M3 8h8M13 16h8"/></svg>
                </button>
                <button type="button" data-wishlist="{{ json_encode($unit->shopItem()) }}" aria-pressed="false" aria-label="{{ __('Save to shortlist') }}: {{ $unit->unit_code }}" title="{{ __('Shortlist') }}"
                    class="grid h-9 w-9 place-items-center rounded-full border border-paper-300 text-stone-600 transition hover:border-brass hover:text-brass [&.is-on]:border-brass [&.is-on]:text-brass">
                    <svg class="h-4 w-4 [.is-on_&]:fill-current" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 20s-7-4.4-7-10a4 4 0 017-2.6A4 4 0 0119 10c0 5.6-7 10-7 10z"/></svg>
                </button>
            </div>
        </div>
    </div>
</article>
