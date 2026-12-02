@php
    $locale = app()->getLocale();
    $company = config('kedia.company');
    $aboutLinks = [
        ['route' => 'about', 'label' => __('Our Story')],
        ['route' => 'about.chairman', 'label' => __('Chairman & Leadership')],
        ['route' => 'about.vision', 'label' => __('Vision & Mission')],
        ['route' => 'about.why', 'label' => __('Why Invest')],
        ['route' => 'careers', 'label' => __('Careers')],
    ];
    $mainLinks = [
        ['route' => 'gallery', 'label' => __('Gallery')],
        ['route' => 'tools', 'label' => __('Tools')],
        ['route' => 'nri', 'label' => __('NRI Corner')],
        ['route' => 'contact', 'label' => __('Contact')],
    ];
    $navLink = 'rounded-full px-3.5 py-1.5 text-[13px] font-medium text-stone-700 transition hover:bg-paper-100 hover:text-ink';
    $iconBtn = 'relative grid h-9 w-9 place-items-center rounded-full text-stone-700 transition hover:bg-white hover:text-ink';
@endphp
<header id="siteHeader" class="group/header sticky top-0 z-50 border-b border-paper-300 bg-paper-100/95 text-ink backdrop-blur-md transition-shadow [&.is-scrolled]:shadow-[0_10px_30px_-18px_rgba(17,19,21,0.2)]">
    <div class="container-site flex h-20 items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex flex-none items-center gap-3" aria-label="{{ __('Kedia Builders & Colonizers — home') }}">
            <img src="{{ asset('assets/logo-navy.png') }}" alt="Kedia Builders & Colonizers" class="h-10 w-auto sm:h-11" width="160" height="44">
            <span class="hidden border-l border-paper-300 pl-3 text-[11px] font-semibold uppercase tracking-wider text-stone-500 2xl:inline-block">Est. {{ $company['founded'] }}</span>
        </a>

        {{-- Centered Architectural Capsule Navigation --}}
        <nav class="hidden items-center gap-0.5 rounded-full border border-paper-300 bg-white/90 p-1 shadow-sm xl:flex" aria-label="{{ __('Main') }}">
            <div class="group/menu relative">
                <a href="{{ route('projects.index') }}" class="{{ $navLink }} inline-flex items-center gap-1" aria-haspopup="true">
                    {{ __('Projects') }}
                    <svg class="h-3.5 w-3.5 text-stone-400 transition group-hover/menu:rotate-180 group-hover/menu:text-ink" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 4.5l3 3 3-3"/></svg>
                </a>
                <div class="invisible absolute left-1/2 top-full w-[34rem] -translate-x-1/2 pt-3 opacity-0 transition duration-200 group-hover/menu:visible group-hover/menu:opacity-100 group-focus-within/menu:visible group-focus-within/menu:opacity-100">
                    <div class="grid grid-cols-2 gap-1.5 rounded-2xl border border-paper-300 bg-white p-3 shadow-2xl">
                        @foreach($navProjects as $p)
                            <a href="{{ route('projects.show', $p->slug) }}" class="rounded-xl px-3.5 py-2.5 transition hover:bg-paper-100">
                                <div class="font-serif text-sm font-semibold text-ink">{{ $p->name }}</div>
                                <div class="mt-0.5 text-xs text-stone-500">{{ $p->location }} · {{ $p->status === 'completed' ? __('Completed') : __('Ongoing') }}</div>
                            </a>
                        @endforeach
                        <a href="{{ route('projects.index') }}" class="col-span-2 mt-1 rounded-xl bg-navy py-2.5 text-center text-xs font-semibold uppercase tracking-wider text-white transition hover:bg-navy-900">{{ __('Browse all projects & units') }} →</a>
                    </div>
                </div>
            </div>
            <div class="group/menu relative">
                <a href="{{ route('about') }}" class="{{ $navLink }} inline-flex items-center gap-1" aria-haspopup="true">
                    {{ __('About') }}
                    <svg class="h-3.5 w-3.5 text-stone-400 transition group-hover/menu:rotate-180 group-hover/menu:text-ink" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 4.5l3 3 3-3"/></svg>
                </a>
                <div class="invisible absolute left-0 top-full w-60 pt-3 opacity-0 transition duration-200 group-hover/menu:visible group-hover/menu:opacity-100 group-focus-within/menu:visible group-focus-within/menu:opacity-100">
                    <div class="rounded-2xl border border-paper-300 bg-white p-2 shadow-2xl">
                        @foreach($aboutLinks as $link)
                            <a href="{{ route($link['route']) }}" class="block rounded-xl px-3.5 py-2 text-sm text-stone-700 transition hover:bg-paper-100 hover:text-ink">{{ $link['label'] }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
            @foreach($mainLinks as $link)
                <a href="{{ route($link['route']) }}" class="{{ $navLink }} {{ request()->routeIs($link['route']) ? 'bg-navy text-white hover:bg-navy hover:text-white' : '' }}">{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="flex flex-none items-center gap-1 sm:gap-1.5">
            <button type="button" class="{{ $iconBtn }}" data-open="searchPanel" aria-label="{{ __('Search projects and units') }}">
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2"/></svg>
            </button>
            <button type="button" class="{{ $iconBtn }}" data-open="wishlistDrawer" aria-label="{{ __('Shortlist') }}">
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 20s-7-4.4-7-10a4 4 0 017-2.6A4 4 0 0119 10c0 5.6-7 10-7 10z"/></svg>
                <span data-wishlist-count hidden class="absolute -right-0.5 -top-0.5 grid h-4 min-w-4 place-items-center rounded-full bg-brass px-1 text-[10px] font-bold text-white">0</span>
            </button>
            <a href="{{ route('compare') }}" class="{{ $iconBtn }} hidden sm:grid" aria-label="{{ __('Compare units') }}">
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M7 4v16M17 4v16M3 8h8M13 16h8"/></svg>
                <span data-compare-count hidden class="absolute -right-0.5 -top-0.5 grid h-4 min-w-4 place-items-center rounded-full bg-brass px-1 text-[10px] font-bold text-white">0</span>
            </a>
            <a href="{{ route('account') }}" class="{{ $iconBtn }}" aria-label="{{ __('My account') }}">
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20a7.5 7.5 0 0115 0"/></svg>
                @if(session('customer_phone'))<span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-status-available ring-2 ring-paper-100"></span>@endif
            </a>
            <div class="ml-1 hidden items-center rounded-full border border-paper-300 bg-white p-0.5 text-[11px] font-semibold md:flex" role="group" aria-label="{{ __('Language') }}">
                <a href="{{ route('language.switch', 'en') }}" class="rounded-full px-2.5 py-1 {{ $locale === 'en' ? 'bg-navy text-white' : 'text-stone-600 hover:text-ink' }}" @if($locale === 'en') aria-current="true" @endif lang="en">EN</a>
                <a href="{{ route('language.switch', 'hi') }}" class="rounded-full px-2.5 py-1 {{ $locale === 'hi' ? 'bg-navy text-white' : 'text-stone-600 hover:text-ink' }}" @if($locale === 'hi') aria-current="true" @endif lang="hi">हिन्दी</a>
            </div>
            <button type="button" data-open="visitModal" class="btn-navy ml-2 hidden !py-2.5 lg:inline-flex">
                <span class="h-2 w-2 rounded-full bg-brass" aria-hidden="true"></span>
                {{ __('Book a Visit') }}
            </button>
            <button type="button" data-open="mobileNav" class="{{ $iconBtn }} xl:hidden" aria-label="{{ __('Open menu') }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
            </button>
        </div>
    </div>
</header>
