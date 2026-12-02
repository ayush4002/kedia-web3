@extends('layouts.app')

@section('title', 'Kedia Builders & Colonizers | Plots, Villas & Apartments in Jaipur since 1980')
@section('meta_description', 'Browse, compare and book JDA-approved plots, villas and apartments in Jaipur online. Kedia Builders & Colonizers — 200+ land development projects since 1980.')

@php
    $company = config('kedia.company');
    $field = 'w-full bg-transparent py-1 text-sm font-semibold text-navy focus:outline-none';
@endphp

@section('content')

{{-- 1. HERO — Full-width photo-backed banner with clean video showcase & search bar --}}
<section class="relative z-10 overflow-x-clip bg-navy-900 text-white">
    <img src="{{ asset('media/img/2025/04/DSC07902-1920.webp') }}" alt="" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-35" aria-hidden="true">
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#0F213B]/95 via-[#0F213B]/80 to-[#0F213B]/55" aria-hidden="true"></div>

    <div class="container-site relative grid items-center gap-10 pb-36 pt-12 lg:grid-cols-12 lg:pb-32 lg:pt-16">
        <div class="lg:col-span-6">
            <div class="inline-flex items-center gap-2 rounded-md border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-brass-300">
                <span>{{ __('Jaipur') }} · {{ __('Est.') }} {{ $company['founded'] }}</span>
                <span class="text-white/30">•</span>
                <span>{{ __('JDA & RAJ-RERA Approved') }}</span>
            </div>
            <h1 class="display-xl mt-5 text-white">
                {{ __('Homes drawn') }} <span class="text-brass-300">{{ __('with care,') }}</span> {{ __('built to last.') }}
            </h1>
            <p class="mt-4 max-w-xl text-base leading-relaxed text-slate-200 sm:text-lg">
                {{ __($company['tagline']) }}
            </p>
            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a href="{{ route('projects.index') }}" class="btn-brass">{{ __('Browse projects') }}</a>
                <a href="{{ route('projects.index', ['view' => 'units', 'unit_status' => 'available']) }}" class="btn-ghost-light">{{ $inventory['available'] }} {{ __('units available now') }}</a>
            </div>
        </div>

        <div class="relative mx-auto w-full max-w-lg lg:col-span-6">
            <div class="overflow-hidden rounded-2xl border border-white/15 bg-navy shadow-2xl">
                <div class="relative aspect-[16/10] bg-navy-900">
                    <video class="h-full w-full object-cover" autoplay muted loop playsinline preload="metadata" poster="{{ asset('media/video/jaipur-poster.webp') }}" aria-label="{{ __('Drone film of Kedia townships in Jaipur') }}">
                        <source src="{{ asset('media/video/jaipur.webm') }}" type="video/webm">
                        <source src="{{ asset('media/video/jaipur.mp4') }}" type="video/mp4">
                    </video>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3 bg-white px-5 py-3.5 text-slate-900">
                    <div>
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Now booking') }}</div>
                        <div class="text-base font-bold text-navy">{{ $featured->first()->name ?? '' }}</div>
                    </div>
                    <div class="flex items-center gap-3 text-right">
                        <div>
                            <div class="text-lg font-bold text-navy leading-none">200+</div>
                            <div class="mt-0.5 text-[11px] font-medium text-slate-500">{{ __('Projects delivered') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Standard white property finder bar --}}
    <div class="container-site absolute inset-x-0 bottom-0 z-20 translate-y-1/2">
        <form action="{{ route('projects.index') }}" method="GET" role="search" aria-label="{{ __('Find a home') }}"
              class="grid gap-px overflow-hidden rounded-xl border border-slate-200 bg-slate-200 shadow-xl sm:grid-cols-2 lg:grid-cols-[repeat(6,minmax(0,1fr))_auto]">
            <input type="hidden" name="view" value="units">
            <div class="bg-white px-4 py-3.5">
                <label for="hs_status" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ __('Status') }}</label>
                <select id="hs_status" name="status" class="{{ $field }}">
                    <option value="">{{ __('Any') }}</option>
                    <option value="ongoing">{{ __('Ongoing') }}</option>
                    <option value="completed">{{ __('Completed') }}</option>
                </select>
            </div>
            <div class="bg-white px-4 py-3.5">
                <label for="hs_location" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ __('Location') }}</label>
                <select id="hs_location" name="location" class="{{ $field }}">
                    <option value="">{{ __('All Jaipur') }}</option>
                    @foreach($search['locations'] as $loc)
                        <option value="{{ $loc }}">{{ $loc }}</option>
                    @endforeach
                </select>
            </div>
            <div class="bg-white px-4 py-3.5">
                <label for="hs_beds" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ __('Bedrooms') }}</label>
                <select id="hs_beds" name="bedrooms" class="{{ $field }}">
                    <option value="">{{ __('Any') }}</option>
                    @foreach([2, 3, 4] as $n)<option value="{{ $n }}">{{ $n }} {{ __('BHK') }}</option>@endforeach
                </select>
            </div>
            <div class="bg-white px-4 py-3.5">
                <label for="hs_area" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ __('Min. area') }}</label>
                <select id="hs_area" name="min_area" class="{{ $field }}">
                    <option value="">{{ __('Any') }}</option>
                    @foreach([1000, 1500, 2000] as $a)<option value="{{ $a }}">{{ \App\Support\Format::inr($a) }}+ {{ __('sq ft') }}</option>@endforeach
                </select>
            </div>
            <div class="bg-white px-4 py-3.5">
                <label for="hs_baths" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ __('Baths') }}</label>
                <select id="hs_baths" name="bathrooms" class="{{ $field }}">
                    <option value="">{{ __('Any') }}</option>
                    @foreach([2, 3, 4] as $n)<option value="{{ $n }}">{{ $n }}+</option>@endforeach
                </select>
            </div>
            <div class="bg-white px-4 py-3.5">
                <label for="hs_budget" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ __('Budget') }}</label>
                <select id="hs_budget" name="max_price" class="{{ $field }}">
                    <option value="">{{ __('Any') }}</option>
                    <option value="4000000">{{ __('Up to ₹40 L') }}</option>
                    <option value="6000000">{{ __('Up to ₹60 L') }}</option>
                    <option value="10000000">{{ __('Up to ₹1 Cr') }}</option>
                    <option value="15000000">{{ __('Up to ₹1.5 Cr') }}</option>
                </select>
            </div>
            <button type="submit" class="flex items-center justify-center gap-2 bg-navy px-7 py-4 text-sm font-semibold text-white transition hover:bg-navy-700 sm:col-span-2 lg:col-span-1">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2"/></svg>
                {{ __('Search') }}
            </button>
        </form>
    </div>
</section>

{{-- 2. FEATURED PROJECTS --}}
<section class="bg-white pb-16 pt-56 sm:pt-44 lg:pt-28">
    <div class="container-site">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-section-head :eyebrow="__('Signature townships')" :title="__('Featured projects')">
                {{ __('Every project is a product: open it to see live availability, plans and price, then shortlist, compare and book online.') }}
            </x-section-head>
            <div class="flex items-center gap-2">
                <button type="button" class="btn-ghost btn-sm" onclick="document.getElementById('featuredTrack').scrollBy({left: -360, behavior: 'smooth'})" aria-label="{{ __('Previous') }}">←</button>
                <button type="button" class="btn-ghost btn-sm" onclick="document.getElementById('featuredTrack').scrollBy({left: 360, behavior: 'smooth'})" aria-label="{{ __('Next') }}">→</button>
                <a href="{{ route('projects.index') }}" class="btn-navy btn-sm">{{ __('All projects') }}</a>
            </div>
        </div>
        <div id="featuredTrack" class="timeline-track -mx-4 mt-10 flex gap-6 overflow-x-auto px-4 pb-4 sm:-mx-6 sm:px-6" tabindex="0" aria-label="{{ __('Featured projects') }}">
            @foreach($featured as $i => $project)
                <x-project-plate :project="$project" :index="$i" class="w-[82vw] flex-none sm:w-[22rem]" />
            @endforeach
        </div>
    </div>
</section>

{{-- 3. TRUST STATS --}}
<section class="border-y border-slate-200 bg-slate-50 py-14">
    <div class="container-site grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
        @foreach(config('kedia.stats') as $i => $stat)
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="font-serif text-4xl font-bold tracking-tight text-navy sm:text-5xl tabular-nums">
                    <span data-count="{{ $stat['value'] }}" data-suffix="{{ $stat['suffix'] }}" data-plain="{{ !empty($stat['plain']) ? 'true' : 'false' }}">{{ $stat['value'] }}{{ $stat['suffix'] }}</span>
                </div>
                <div class="mt-2 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __($stat['label']) }}</div>
            </div>
        @endforeach
    </div>
</section>

{{-- 4. WHY INVEST — clean light feature grid --}}
<section class="bg-white py-20">
    <div class="container-site">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-section-head :eyebrow="__('Why invest with Kedia')" :title="__('Six reasons families choose us')">
                {{ __('Four decades of clear titles, approved layouts and homes handed over as promised.') }}
            </x-section-head>
            <a href="{{ route('about.why') }}" class="btn-ghost btn-sm">{{ __('Read the full story') }}</a>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach(config('kedia.why_invest') as $i => $why)
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-6 transition hover:border-navy/30 hover:bg-white hover:shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="grid h-10 w-10 place-items-center rounded-lg bg-navy text-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $why['icon'] }}"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-400">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-navy">{{ __($why['title']) }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ __($why['text']) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. ONGOING vs COMPLETED DIRECTORY --}}
<section class="border-y border-slate-200 bg-slate-50 py-20">
    <div class="container-site" data-tabs>
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-section-head :eyebrow="__('Portfolio')" :title="__('Ongoing and completed')" />
            <div class="inline-flex rounded-lg border border-slate-200 bg-white p-1 shadow-sm" role="tablist" aria-label="{{ __('Project status') }}">
                <button type="button" role="tab" id="tab-ongoing" aria-controls="panel-ongoing" aria-selected="true" class="is-active rounded-md px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600 transition [&.is-active]:bg-navy [&.is-active]:text-white">{{ __('Ongoing') }} ({{ $ongoing->count() }})</button>
                <button type="button" role="tab" id="tab-completed" aria-controls="panel-completed" aria-selected="false" class="rounded-md px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600 transition [&.is-active]:bg-navy [&.is-active]:text-white">{{ __('Completed') }} ({{ $completed->count() }})</button>
            </div>
        </div>
        @foreach(['ongoing' => $ongoing, 'completed' => $completed] as $key => $list)
            <div id="panel-{{ $key }}" role="tabpanel" aria-labelledby="tab-{{ $key }}" @if($key !== 'ongoing') hidden @endif class="mt-8 divide-y divide-slate-200 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                @foreach($list as $project)
                    <a href="{{ route('projects.show', $project->slug) }}" class="group grid items-center gap-4 px-5 py-4 transition hover:bg-slate-50 sm:grid-cols-12">
                        <span class="text-base font-bold text-navy transition group-hover:text-brass-600 sm:col-span-4">{{ $project->name }}</span>
                        <span class="text-sm text-slate-600 sm:col-span-3">{{ $project->location }} · {{ $project->type }}</span>
                        <span class="text-xs font-medium text-slate-500 tabular-nums sm:col-span-3">RERA {{ $project->rera_number }}</span>
                        <span class="text-right text-xs font-semibold uppercase tracking-wide sm:col-span-2 {{ $key === 'ongoing' ? 'text-emerald-700' : 'text-slate-400' }}">
                            @if($key === 'ongoing'){{ $project->available_units_count }} {{ __('units available') }}@else{{ __('Delivered') }}@endif →
                        </span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </div>
</section>

{{-- 6. LEADERSHIP --}}
<section class="bg-white py-20">
    <div class="container-site">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-section-head :eyebrow="__('Leadership')" :title="__('Three generations of builders')">
                {{ __(config('kedia.about.intro')) }}
            </x-section-head>
            <a href="{{ route('about.chairman') }}" class="btn-ghost btn-sm">{{ __('Meet the leadership') }}</a>
        </div>
        <div class="mt-10 grid gap-8 md:grid-cols-3">
            @foreach(config('kedia.leaders') as $i => $leader)
                <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                        <img src="{{ str_starts_with($leader['photo'], 'http') ? $leader['photo'] : asset(ltrim($leader['photo'], '/')) }}" alt="{{ $leader['name'] }}" decoding="async" class="h-full w-full object-cover object-top">
                    </div>
                    <div class="p-6">
                        <div class="text-xs font-semibold uppercase tracking-wider text-brass-700">{{ __($leader['role']) }}</div>
                        <h3 class="mt-1 text-xl font-bold text-navy">{{ __($leader['name']) }}</h3>
                        <p class="mt-1 text-xs font-medium text-slate-500">{{ __($leader['meta']) }}</p>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ __($leader['bio']) }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 7. TESTIMONIALS (sample content) --}}
<section class="border-t border-slate-200 bg-slate-50 py-20">
    <div class="container-site">
        <x-section-head :eyebrow="__('In their words')" :title="__('What buyers say')" />
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach(config('kedia.testimonials') as $i => $item)
                <figure class="card flex flex-col">
                    <div class="flex items-center justify-between">
                        <span class="text-3xl font-bold leading-none text-brass" aria-hidden="true">“</span>
                        @if(!empty($item['placeholder']))<x-sample-tag />@endif
                    </div>
                    <blockquote class="mt-3 flex-1 text-base font-medium leading-relaxed text-slate-800">{{ __($item['quote']) }}</blockquote>
                    <figcaption class="mt-6 border-t border-slate-100 pt-4">
                        <div class="text-sm font-bold text-navy">{{ __($item['name']) }}</div>
                        <div class="text-xs font-medium text-slate-500">{{ $item['project'] }}</div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- 8. LATEST OFFERS (sample content) --}}
<section class="bg-white py-20">
    <div class="container-site">
        <div class="overflow-hidden rounded-2xl bg-navy text-white shadow-xl">
            <div class="grid lg:grid-cols-12">
                <div class="p-8 sm:p-10 lg:col-span-4">
                    <div class="text-xs font-semibold uppercase tracking-wider text-brass-300">{{ __('Latest offers') }}</div>
                    <h2 class="display-md mt-3 text-white">{{ __('Open this month') }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ __('Ask our team which offers apply to the unit you like.') }}</p>
                    <button type="button" data-open="visitModal" class="btn-brass mt-7">{{ __('Book a Visit') }}</button>
                </div>
                <div class="divide-y divide-white/10 border-t border-white/10 lg:col-span-8 lg:border-l lg:border-t-0">
                    @foreach(config('kedia.offers') as $offer)
                        <a href="{{ route('projects.show', $offer['project']) }}" class="group flex items-start justify-between gap-6 p-7 transition hover:bg-white/5">
                            <div>
                                <div class="flex flex-wrap items-center gap-3">
                                    <h3 class="text-lg font-bold text-white transition group-hover:text-brass-300">{{ __($offer['title']) }}</h3>
                                    @if(!empty($offer['placeholder']))<x-sample-tag />@endif
                                </div>
                                <p class="mt-1.5 max-w-xl text-sm text-slate-300">{{ __($offer['text']) }}</p>
                            </div>
                            <span class="mt-1 flex-none text-brass-300 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 9. CTA --}}
<section class="border-t border-slate-200 bg-slate-50 py-16">
    <div class="container-site text-center">
        <h2 class="display-lg mx-auto max-w-2xl text-navy">{{ __('Find your address in Jaipur.') }}</h2>
        <p class="mx-auto mt-3 max-w-xl text-slate-600">{{ __('Browse live inventory, hold a unit with a small online token, and track everything from your account.') }}</p>
        <div class="mt-7 flex flex-wrap justify-center gap-3">
            <a href="{{ route('projects.index', ['view' => 'units']) }}" class="btn-navy">{{ __('Browse all units') }}</a>
            <button type="button" data-open="visitModal" class="btn-ghost">{{ __('Book a Visit') }}</button>
            <a href="tel:{{ $company['phone_href'] }}" class="btn-ghost">{{ $company['phone'] }}</a>
        </div>
    </div>
</section>

@endsection
