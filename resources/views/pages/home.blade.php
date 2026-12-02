@extends('layouts.app')

@section('title', 'Kedia Builders & Colonizers | Plots, Villas & Apartments in Jaipur since 1980')
@section('meta_description', 'Browse, compare and book JDA-approved plots, villas and apartments in Jaipur online. Kedia Builders & Colonizers — 200+ land development projects since 1980.')

@php
    $company = config('kedia.company');
    $field = 'w-full bg-transparent py-1 text-sm font-semibold text-ink focus:outline-none';
    $spotlight = $ongoing->take(4)->values();
    $bentoPool = $ongoing->concat($completed)->unique('slug')->values();
    $bentoLead = $bentoPool->first();
    $bentoSide = $bentoPool->slice(1, 2)->values();
    $bentoRow = $bentoPool->slice(3, 3)->values();
    $leaders = config('kedia.leaders');
    $chairman = $leaders[0] ?? null;
    $nextGenLeaders = array_slice($leaders, 1);
@endphp

@section('content')

{{-- 1. INTERACTIVE SPLIT ARCHITECTURAL HERO --}}
<section class="bg-paper-100 pb-14 pt-8 lg:pb-20 lg:pt-12">
    <div class="container-site">
        <div class="grid items-stretch gap-8 lg:grid-cols-12 lg:gap-10">

            {{-- Left Editorial Studio Panel --}}
            <div class="flex flex-col justify-between lg:col-span-6">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-paper-300 bg-white px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-navy shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-brass" aria-hidden="true"></span>
                        <span>{{ __('Jaipur') }} · {{ __('Est.') }} {{ $company['founded'] }}</span>
                        <span class="text-stone-300">|</span>
                        <span class="text-stone-600">{{ __('JDA & RAJ-RERA') }}</span>
                    </div>

                    <h1 class="display-xl mt-6 text-ink">
                        {{ __('Homes drawn') }}
                        <span class="relative inline-block text-brass">
                            {{ __('with care,') }}
                            <span class="absolute inset-x-0 bottom-1 h-1.5 rounded-full bg-brass/25" aria-hidden="true"></span>
                        </span>
                        <br class="hidden sm:inline">{{ __('built to last.') }}
                    </h1>

                    <p class="mt-4 max-w-xl text-base leading-relaxed text-stone-600 sm:text-lg">
                        {{ __($company['tagline']) }}
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="{{ route('projects.index') }}" class="btn-navy">{{ __('Browse projects') }} →</a>
                        <a href="{{ route('projects.index', ['view' => 'units', 'unit_status' => 'available']) }}" class="btn-ghost">
                            <span class="h-2 w-2 rounded-full bg-status-available" aria-hidden="true"></span>
                            {{ $inventory['available'] }} {{ __('units available now') }}
                        </a>
                    </div>
                </div>

                {{-- Compact White Architectural Finder --}}
                <form action="{{ route('projects.index') }}" method="GET" role="search" aria-label="{{ __('Find a home') }}"
                      class="mt-10 rounded-2xl border border-paper-300 bg-white p-2 shadow-[0_18px_40px_-24px_rgba(17,19,21,0.16)]">
                    <input type="hidden" name="view" value="units">
                    <div class="grid gap-1 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="rounded-xl px-3.5 py-2.5 transition hover:bg-paper-100/70">
                            <label for="hs_status" class="block text-[10px] font-semibold uppercase tracking-wider text-stone-500">{{ __('Status') }}</label>
                            <select id="hs_status" name="status" class="{{ $field }}">
                                <option value="">{{ __('Any') }}</option>
                                <option value="ongoing">{{ __('Ongoing') }}</option>
                                <option value="completed">{{ __('Completed') }}</option>
                            </select>
                        </div>
                        <div class="rounded-xl px-3.5 py-2.5 transition hover:bg-paper-100/70">
                            <label for="hs_location" class="block text-[10px] font-semibold uppercase tracking-wider text-stone-500">{{ __('Location') }}</label>
                            <select id="hs_location" name="location" class="{{ $field }}">
                                <option value="">{{ __('All Jaipur') }}</option>
                                @foreach($search['locations'] as $loc)
                                    <option value="{{ $loc }}">{{ $loc }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="rounded-xl px-3.5 py-2.5 transition hover:bg-paper-100/70">
                            <label for="hs_beds" class="block text-[10px] font-semibold uppercase tracking-wider text-stone-500">{{ __('Bedrooms') }}</label>
                            <select id="hs_beds" name="bedrooms" class="{{ $field }}">
                                <option value="">{{ __('Any') }}</option>
                                @foreach([2, 3, 4] as $n)<option value="{{ $n }}">{{ $n }} {{ __('BHK') }}</option>@endforeach
                            </select>
                        </div>
                        <div class="rounded-xl px-3.5 py-2.5 transition hover:bg-paper-100/70">
                            <label for="hs_budget" class="block text-[10px] font-semibold uppercase tracking-wider text-stone-500">{{ __('Budget') }}</label>
                            <select id="hs_budget" name="max_price" class="{{ $field }}">
                                <option value="">{{ __('Any') }}</option>
                                <option value="4000000">{{ __('Up to ₹40 L') }}</option>
                                <option value="6000000">{{ __('Up to ₹60 L') }}</option>
                                <option value="10000000">{{ __('Up to ₹1 Cr') }}</option>
                                <option value="15000000">{{ __('Up to ₹1.5 Cr') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-2 flex flex-wrap items-center justify-between gap-2 border-t border-paper-200 px-3 pt-2 pb-1">
                        <div class="flex flex-wrap items-center gap-3 text-xs text-stone-500">
                            <select id="hs_area" name="min_area" aria-label="{{ __('Min. area') }}" class="bg-transparent font-medium text-stone-700 focus:outline-none">
                                <option value="">{{ __('Min. area') }}: {{ __('Any') }}</option>
                                @foreach([1000, 1500, 2000] as $a)<option value="{{ $a }}">{{ \App\Support\Format::inr($a) }}+ {{ __('sq ft') }}</option>@endforeach
                            </select>
                            <span class="text-stone-300">·</span>
                            <select id="hs_baths" name="bathrooms" aria-label="{{ __('Baths') }}" class="bg-transparent font-medium text-stone-700 focus:outline-none">
                                <option value="">{{ __('Baths') }}: {{ __('Any') }}</option>
                                @foreach([2, 3, 4] as $n)<option value="{{ $n }}">{{ $n }}+ {{ __('Baths') }}</option>@endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn-brass btn-sm">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2"/></svg>
                            {{ __('Search') }}
                        </button>
                    </div>
                </form>
            </div>

            {{-- Right Interactive Township Switcher Showcase --}}
            <div class="lg:col-span-6" data-hero-switcher>
                @php $firstHero = $spotlight->first(); @endphp
                <div class="relative flex h-[430px] flex-col justify-between overflow-hidden rounded-3xl border border-paper-300 bg-navy-900 p-5 text-white shadow-2xl sm:h-[510px] sm:p-6">
                    <img id="heroPreviewImg" src="{{ $firstHero ? $firstHero->hero_image : asset('media/img/2025/04/DSC07902-1920.webp') }}" alt="{{ $firstHero->name ?? 'Kedia Township' }}" class="absolute inset-0 h-full w-full object-cover transition duration-500">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-navy-900/95 via-navy-900/20 to-navy-900/45" aria-hidden="true"></div>

                    {{-- Top Interactive Township Switcher Pills --}}
                    <div class="relative z-10 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap gap-1.5 rounded-full bg-navy-900/65 p-1 backdrop-blur-md border border-white/15">
                            @foreach($spotlight as $idx => $sp)
                                <button type="button"
                                    data-hero-pick
                                    data-title="{{ $sp->name }}"
                                    data-meta="{{ $sp->location }} · {{ $sp->type }}"
                                    data-price="{{ str_replace(['Starting at ', '*'], '', $sp->price_range) }}"
                                    data-units="{{ $sp->available_units_count }} {{ __('units available') }}"
                                    data-img="{{ $sp->hero_image }}"
                                    data-url="{{ route('projects.show', $sp->slug) }}"
                                    class="rounded-full px-3 py-1.5 text-xs font-semibold transition {{ $idx === 0 ? 'bg-white text-ink shadow-sm' : 'text-white/80 hover:text-white' }}">
                                    {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }} {{ \Illuminate\Support\Str::after($sp->name, 'Kedia\'s ') ?: $sp->name }}
                                </button>
                            @endforeach
                        </div>
                        <span class="hidden rounded-full bg-brass px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-white sm:inline-block">
                            {{ __('Now booking') }}
                        </span>
                    </div>

                    {{-- Bottom Frosted Project Spotlight Bar --}}
                    <div class="relative z-10 rounded-2xl border border-white/15 bg-navy-900/80 p-5 backdrop-blur-md">
                        <div class="flex flex-wrap items-end justify-between gap-4">
                            <div>
                                <div id="heroPreviewUnits" class="text-[11px] font-semibold uppercase tracking-wider text-brass-300">
                                    {{ $firstHero ? $firstHero->available_units_count . ' ' . __('units available') : '' }}
                                </div>
                                <h2 id="heroPreviewTitle" class="mt-1 font-serif text-2xl font-bold text-white sm:text-3xl">
                                    {{ $firstHero->name ?? '' }}
                                </h2>
                                <p id="heroPreviewMeta" class="mt-0.5 text-sm text-stone-300">
                                    {{ $firstHero ? ($firstHero->location . ' · ' . $firstHero->type) : '' }}
                                </p>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="text-right">
                                    <div class="text-[10px] font-semibold uppercase tracking-wider text-stone-400">{{ __('Starting') }}</div>
                                    <div id="heroPreviewPrice" class="text-lg font-bold text-white sm:text-xl">
                                        {{ $firstHero ? str_replace(['Starting at ', '*'], '', $firstHero->price_range) : '' }}
                                    </div>
                                </div>
                                <a id="heroPreviewUrl" href="{{ $firstHero ? route('projects.show', $firstHero->slug) : route('projects.index') }}" class="btn-brass btn-sm whitespace-nowrap">
                                    {{ __('View') }} →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- 2. ASYMMETRIC 12-COLUMN BENTO SHOWCASE --}}
<section class="bg-white py-20">
    <div class="container-site">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-section-head :eyebrow="__('Signature townships')" :title="__('Featured projects')">
                {{ __('Every project is a product: open it to see live availability, plans and price, then shortlist, compare and book online.') }}
            </x-section-head>
            <a href="{{ route('projects.index') }}" class="btn-navy btn-sm">{{ __('All projects') }} ({{ $ongoing->count() + $completed->count() }}) →</a>
        </div>

        {{-- Top Bento Row: 7 cols flagship + 5 cols stacked horizontal plates --}}
        @if($bentoLead)
        <div class="mt-10 grid gap-6 lg:grid-cols-12">
            <a href="{{ route('projects.show', $bentoLead->slug) }}" class="group relative flex min-h-[380px] flex-col justify-end overflow-hidden rounded-3xl border border-paper-300 bg-navy-900 p-7 text-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-span-7 lg:min-h-[460px]">
                <img src="{{ $bentoLead->hero_image }}" alt="{{ $bentoLead->name }}" decoding="async" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-navy-900/95 via-navy-900/35 to-transparent" aria-hidden="true"></div>
                <div class="relative z-10">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-brass px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-white">{{ __('Flagship') }}</span>
                        <span class="rounded-full bg-white/15 px-3 py-1 text-[11px] font-medium text-white backdrop-blur-sm">RERA {{ $bentoLead->rera_number }}</span>
                    </div>
                    <h3 class="mt-4 font-serif text-3xl font-bold text-white sm:text-4xl">{{ $bentoLead->name }}</h3>
                    <p class="mt-1.5 text-sm text-stone-200">{{ $bentoLead->location }} · {{ $bentoLead->type }}</p>
                    <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-t border-white/15 pt-4">
                        <div class="flex items-center gap-6">
                            <div>
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-stone-400">{{ __('Starting') }}</span>
                                <span class="text-lg font-bold text-white">{{ str_replace(['Starting at ', '*'], '', $bentoLead->price_range) }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-stone-400">{{ __('Availability') }}</span>
                                <span class="text-sm font-semibold text-emerald-300">{{ $bentoLead->available_units_count }} {{ __('units available') }}</span>
                            </div>
                        </div>
                        <span class="rounded-full bg-white px-4 py-2 text-xs font-semibold text-ink transition group-hover:bg-brass group-hover:text-white">{{ __('Explore') }} →</span>
                    </div>
                </div>
            </a>

            <div class="flex flex-col justify-between gap-6 lg:col-span-5">
                @foreach($bentoSide as $sideProject)
                    <a href="{{ route('projects.show', $sideProject->slug) }}" class="group grid flex-1 overflow-hidden rounded-3xl border border-paper-300 bg-paper-100/60 transition duration-300 hover:-translate-y-0.5 hover:border-navy/40 hover:bg-white hover:shadow-lg sm:grid-cols-12">
                        <div class="relative aspect-[4/3] overflow-hidden bg-stone-200 sm:col-span-5 sm:aspect-auto">
                            <img src="{{ $sideProject->card_image }}" alt="{{ $sideProject->name }}" decoding="async" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                        <div class="flex flex-col justify-between p-5 sm:col-span-7">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ $sideProject->location }}</span>
                                    <span class="text-[11px] font-semibold text-emerald-700">{{ $sideProject->available_units_count }} {{ __('units') }}</span>
                                </div>
                                <h3 class="mt-1.5 font-serif text-xl font-bold text-ink transition group-hover:text-navy">{{ $sideProject->name }}</h3>
                                <p class="mt-1 text-xs text-stone-600">{{ $sideProject->type }} · RERA {{ $sideProject->rera_number }}</p>
                            </div>
                            <div class="mt-4 flex items-center justify-between border-t border-paper-300/70 pt-3">
                                <span class="text-base font-bold text-ink">{{ str_replace(['Starting at ', '*'], '', $sideProject->price_range) }}</span>
                                <span class="text-xs font-semibold text-navy group-hover:translate-x-0.5 transition">{{ __('View') }} →</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Bottom 3-Column Bento Row --}}
        @if($bentoRow->isNotEmpty())
        <div class="mt-6 grid gap-6 md:grid-cols-3">
            @foreach($bentoRow as $i => $project)
                <x-project-plate :project="$project" :index="$i + 3" />
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- 3. DEEP FOREST OLIVE BAND — JAIPUR CORRIDOR EXPLORER + METRICS --}}
<section class="bg-navy py-20 text-white" data-corridor-root>
    <div class="container-site">
        <div class="grid gap-10 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-7">
                <div class="text-xs font-semibold uppercase tracking-wider text-brass-300">{{ __('Growth corridors') }}</div>
                <h2 class="display-lg mt-2 text-white">{{ __('Explore Jaipur by location') }}</h2>
                <p class="mt-3 max-w-2xl text-stone-300">{{ __('Select a growth corridor to preview active townships, plot sizes, and live availability.') }}</p>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:col-span-5">
                @foreach(config('kedia.stats') as $stat)
                    <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-4">
                        <div class="font-serif text-2xl font-bold text-brass-300 sm:text-3xl tabular-nums">{{ $stat['value'] }}{{ $stat['suffix'] }}</div>
                        <div class="mt-1 text-[10px] font-semibold uppercase tracking-wider text-stone-300">{{ __($stat['label']) }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Corridor Filter Pills --}}
        <div class="mt-8 flex flex-wrap gap-2" role="group" aria-label="{{ __('Filter by Jaipur corridor') }}">
            @foreach(['All' => __('All corridors'), 'Sikar Road' => 'Sikar Road', 'Ajmer Road' => 'Ajmer Road', 'Vaishali Nagar' => 'Vaishali Nagar', 'Jaipur' => __('Central & Bani Park')] as $locKey => $locLabel)
                <button type="button" data-corridor="{{ $locKey }}" aria-pressed="{{ $locKey === 'All' ? 'true' : 'false' }}"
                    class="rounded-full border px-4 py-2 text-xs font-semibold transition {{ $locKey === 'All' ? 'border-brass bg-brass text-white' : 'border-white/20 bg-white/5 text-stone-200 hover:border-white/50 hover:text-white' }}">
                    {{ $locLabel }}
                </button>
            @endforeach
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($ongoing->take(8) as $p)
                <a href="{{ route('projects.show', $p->slug) }}"
                   data-corridor-card="{{ $p->location }}"
                   class="group flex flex-col justify-between rounded-2xl border border-white/12 bg-white/[0.05] p-5 transition hover:-translate-y-0.5 hover:border-brass/70 hover:bg-white/[0.09]">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-[11px] font-semibold uppercase tracking-wider">
                            <span class="text-brass-300">{{ $p->location }}</span>
                            <span class="text-emerald-300">{{ $p->available_units_count }} {{ __('left') }}</span>
                        </div>
                        <h3 class="mt-2 font-serif text-lg font-bold text-white transition group-hover:text-brass-300">{{ $p->name }}</h3>
                        <p class="mt-1 text-xs text-stone-300">{{ $p->type }}</p>
                    </div>
                    <div class="mt-5 flex items-center justify-between border-t border-white/10 pt-3 text-xs">
                        <span class="font-bold text-white">{{ str_replace(['Starting at ', '*'], '', $p->price_range) }}</span>
                        <span class="text-stone-300 transition group-hover:translate-x-0.5 group-hover:text-white">→</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. TRAVERTINE BENTO: WHY KEDIA + LIVE PORTFOLIO LEDGER --}}
<section class="bg-paper-100 py-20">
    <div class="container-site grid gap-10 lg:grid-cols-12" data-tabs>

        {{-- Left Column: Six Pillars Compact Index --}}
        <div class="lg:col-span-4">
            <x-section-head :eyebrow="__('Why invest with Kedia')" :title="__('Six reasons families choose us')" />
            <div class="mt-6 space-y-2.5">
                @foreach(config('kedia.why_invest') as $i => $why)
                    <div class="flex items-start gap-3.5 rounded-2xl border border-paper-300 bg-white p-4">
                        <span class="flex h-7 w-7 flex-none items-center justify-center rounded-full bg-paper-100 text-xs font-bold text-brass-700">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3 class="text-sm font-bold text-ink">{{ __($why['title']) }}</h3>
                            <p class="mt-0.5 text-xs leading-relaxed text-stone-600">{{ __($why['text']) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('about.why') }}" class="btn-ghost btn-sm mt-5">{{ __('Read the full story') }} →</a>
        </div>

        {{-- Right Column: Ongoing vs Completed Interactive Directory --}}
        <div class="lg:col-span-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <x-section-head :eyebrow="__('Portfolio')" :title="__('Ongoing and completed')" />
                <div class="inline-flex rounded-full border border-paper-300 bg-white p-1 shadow-sm" role="tablist" aria-label="{{ __('Project status') }}">
                    <button type="button" role="tab" id="tab-ongoing" aria-controls="panel-ongoing" aria-selected="true" class="is-active rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-wide text-stone-600 transition [&.is-active]:bg-navy-900 [&.is-active]:text-white">{{ __('Ongoing') }} ({{ $ongoing->count() }})</button>
                    <button type="button" role="tab" id="tab-completed" aria-controls="panel-completed" aria-selected="false" class="rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-wide text-stone-600 transition [&.is-active]:bg-navy-900 [&.is-active]:text-white">{{ __('Completed') }} ({{ $completed->count() }})</button>
                </div>
            </div>
            @foreach(['ongoing' => $ongoing, 'completed' => $completed] as $key => $list)
                <div id="panel-{{ $key }}" role="tabpanel" aria-labelledby="tab-{{ $key }}" @if($key !== 'ongoing') hidden @endif class="mt-6 divide-y divide-paper-200 overflow-hidden rounded-3xl border border-paper-300 bg-white shadow-sm">
                    @foreach($list as $project)
                        <a href="{{ route('projects.show', $project->slug) }}" class="group grid items-center gap-3 px-6 py-4 transition hover:bg-paper-100/60 sm:grid-cols-12">
                            <span class="font-serif text-base font-bold text-ink transition group-hover:text-brass-700 sm:col-span-4">{{ $project->name }}</span>
                            <span class="text-sm text-stone-600 sm:col-span-3">{{ $project->location }} · {{ $project->type }}</span>
                            <span class="text-xs font-medium text-stone-500 tabular-nums sm:col-span-3">RERA {{ $project->rera_number }}</span>
                            <span class="text-right text-xs font-semibold uppercase tracking-wide sm:col-span-2 {{ $key === 'ongoing' ? 'text-status-available' : 'text-stone-400' }}">
                                @if($key === 'ongoing'){{ $project->available_units_count }} {{ __('units available') }}@else{{ __('Delivered') }}@endif →
                            </span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. ASYMMETRIC LEADERSHIP STUDIO --}}
<section class="bg-white py-20">
    <div class="container-site">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-section-head :eyebrow="__('Leadership')" :title="__('Three generations of builders')">
                {{ __(config('kedia.about.intro')) }}
            </x-section-head>
            <a href="{{ route('about.chairman') }}" class="btn-ghost btn-sm">{{ __('Meet the leadership') }} →</a>
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-12">
            @if($chairman)
                <article class="flex flex-col overflow-hidden rounded-3xl border border-paper-300 bg-paper-100/50 lg:col-span-5">
                    <div class="aspect-[4/3] overflow-hidden bg-stone-200">
                        <img src="{{ str_starts_with($chairman['photo'], 'http') ? $chairman['photo'] : asset(ltrim($chairman['photo'], '/')) }}" alt="{{ $chairman['name'] }}" decoding="async" class="h-full w-full object-cover object-top">
                    </div>
                    <div class="flex flex-1 flex-col justify-between p-7">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wider text-brass-700">{{ __($chairman['role']) }}</div>
                            <h3 class="mt-1.5 font-serif text-2xl font-bold text-ink">{{ __($chairman['name']) }}</h3>
                            <p class="mt-1 text-xs font-medium text-stone-500">{{ __($chairman['meta']) }}</p>
                            <p class="mt-4 text-sm leading-relaxed text-stone-700">{{ __($chairman['bio']) }}</p>
                        </div>
                    </div>
                </article>
            @endif

            <div class="flex flex-col gap-6 lg:col-span-7">
                @foreach($nextGenLeaders as $leader)
                    <article class="grid flex-1 overflow-hidden rounded-3xl border border-paper-300 bg-white shadow-sm sm:grid-cols-12">
                        <div class="aspect-[4/3] overflow-hidden bg-stone-200 sm:col-span-5 sm:aspect-auto">
                            <img src="{{ str_starts_with($leader['photo'], 'http') ? $leader['photo'] : asset(ltrim($leader['photo'], '/')) }}" alt="{{ $leader['name'] }}" decoding="async" class="h-full w-full object-cover object-top">
                        </div>
                        <div class="flex flex-col justify-center p-6 sm:col-span-7">
                            <div class="text-xs font-semibold uppercase tracking-wider text-brass-700">{{ __($leader['role']) }}</div>
                            <h3 class="mt-1 font-serif text-xl font-bold text-ink">{{ __($leader['name']) }}</h3>
                            <p class="mt-1 text-xs font-medium text-stone-500">{{ __($leader['meta']) }}</p>
                            <p class="mt-3 text-sm leading-relaxed text-stone-600">{{ __($leader['bio']) }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 6. OFFERS & TESTIMONIALS BENTO --}}
<section class="border-t border-paper-300 bg-paper-100 py-20">
    <div class="container-site grid gap-8 lg:grid-cols-12">

        {{-- Left: Monthly Offers Obsidian Bento Card --}}
        <div class="flex flex-col justify-between overflow-hidden rounded-3xl bg-navy-900 p-8 text-white shadow-xl lg:col-span-7 sm:p-10">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-brass-300">{{ __('Latest offers') }}</div>
                        <h2 class="display-md mt-2 text-white">{{ __('Open this month') }}</h2>
                    </div>
                    <button type="button" data-open="visitModal" class="btn-brass btn-sm">{{ __('Book a Visit') }}</button>
                </div>
                <p class="mt-3 max-w-lg text-sm text-stone-300">{{ __('Ask our team which offers apply to the unit you like.') }}</p>

                <div class="mt-8 divide-y divide-white/10 border-t border-white/10">
                    @foreach(config('kedia.offers') as $offer)
                        <a href="{{ route('projects.show', $offer['project']) }}" class="group flex items-start justify-between gap-4 py-5 transition hover:pl-2">
                            <div>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h3 class="font-serif text-lg font-bold text-white transition group-hover:text-brass-300">{{ __($offer['title']) }}</h3>
                                    @if(!empty($offer['placeholder']))<x-sample-tag />@endif
                                </div>
                                <p class="mt-1 text-sm text-stone-300">{{ __($offer['text']) }}</p>
                            </div>
                            <span class="mt-1 flex-none text-brass-300 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-white/10 bg-white/[0.04] px-5 py-4">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-brass-300">{{ __('Find your address in Jaipur.') }}</div>
                    <div class="text-sm text-stone-200">{{ __('Browse live inventory, hold a unit with a small online token, and track everything from your account.') }}</div>
                </div>
                <a href="{{ route('projects.index', ['view' => 'units']) }}" class="btn-ghost-light btn-sm whitespace-nowrap">{{ __('Browse all units') }} →</a>
            </div>
        </div>

        {{-- Right: Buyer Testimonials Stack --}}
        <div class="flex flex-col justify-between gap-5 lg:col-span-5">
            <x-section-head :eyebrow="__('In their words')" :title="__('What buyers say')" />
            <div class="space-y-4">
                @foreach(config('kedia.testimonials') as $item)
                    <figure class="rounded-2xl border border-paper-300 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-bold leading-none text-brass" aria-hidden="true">“</span>
                            @if(!empty($item['placeholder']))<x-sample-tag />@endif
                        </div>
                        <blockquote class="mt-2 text-sm font-medium leading-relaxed text-ink">{{ __($item['quote']) }}</blockquote>
                        <figcaption class="mt-4 flex items-center justify-between border-t border-paper-200 pt-3 text-xs">
                            <span class="font-bold text-ink">{{ __($item['name']) }}</span>
                            <span class="text-stone-500">{{ $item['project'] }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
            <div class="flex flex-wrap gap-2.5">
                <a href="tel:{{ $company['phone_href'] }}" class="btn-navy flex-1">{{ $company['phone'] }}</a>
                <button type="button" data-open="visitModal" class="btn-ghost flex-1">{{ __('Book a Visit') }}</button>
            </div>
        </div>

    </div>
</section>

@push('scripts')
<script>
(function () {
    // Interactive Hero Township Switcher
    const root = document.querySelector('[data-hero-switcher]');
    if (root) {
        const img = document.getElementById('heroPreviewImg');
        const title = document.getElementById('heroPreviewTitle');
        const meta = document.getElementById('heroPreviewMeta');
        const price = document.getElementById('heroPreviewPrice');
        const units = document.getElementById('heroPreviewUnits');
        const url = document.getElementById('heroPreviewUrl');
        const buttons = root.querySelectorAll('[data-hero-pick]');

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                buttons.forEach((b) => {
                    b.classList.remove('bg-white', 'text-ink', 'shadow-sm');
                    b.classList.add('text-white/80');
                });
                btn.classList.add('bg-white', 'text-ink', 'shadow-sm');
                btn.classList.remove('text-white/80');
                if (img) img.src = btn.dataset.img;
                if (title) title.textContent = btn.dataset.title;
                if (meta) meta.textContent = btn.dataset.meta;
                if (price) price.textContent = btn.dataset.price;
                if (units) units.textContent = btn.dataset.units;
                if (url) url.href = btn.dataset.url;
            });
        });
    }

    // Interactive Jaipur Corridor Filter
    const corridorRoot = document.querySelector('[data-corridor-root]');
    if (corridorRoot) {
        const btns = corridorRoot.querySelectorAll('[data-corridor]');
        const cards = corridorRoot.querySelectorAll('[data-corridor-card]');
        btns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const picked = btn.dataset.corridor;
                btns.forEach((b) => {
                    const active = b === btn;
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                    b.className = active
                        ? 'rounded-full border border-brass bg-brass px-4 py-2 text-xs font-semibold text-white transition'
                        : 'rounded-full border border-white/20 bg-white/5 px-4 py-2 text-xs font-semibold text-stone-200 transition hover:border-white/50 hover:text-white';
                });
                cards.forEach((card) => {
                    const loc = (card.dataset.corridorCard || '').toLowerCase();
                    const match = picked === 'All' || loc.includes(picked.toLowerCase());
                    card.classList.toggle('hidden', !match);
                });
            });
        });
    }
})();
</script>
@endpush

@endsection
