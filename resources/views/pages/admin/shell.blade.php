<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin · Kedia Builders')</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/site.css') }}?v={{ @filemtime(public_path('assets/site.css')) }}">
    @stack('head')
</head>
@php
    $pendingBookingsCount = \App\Models\Booking::where('status', \App\Models\Booking::STATUS_PENDING_VERIFICATION)->count();
    $dueLeadsCount = \App\Models\SiteVisitLead::whereDate('follow_up_at', '<=', today())->whereNotIn('status', ['won', 'closed'])->count();
    $opsNav = [
        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => __('Overview'), 'icon' => 'M3 13h8V3H3v10zm10 8h8V11h-8v10zm0-18v6h8V3h-8zM3 21h8v-6H3v6z'],
        ['route' => 'admin.inventory', 'match' => 'admin.inventory|admin.units.*', 'label' => __('Inventory'), 'icon' => 'M4 6h16M4 12h16M4 18h16'],
        ['route' => 'admin.projects', 'match' => 'admin.projects*', 'label' => __('Projects'), 'icon' => 'M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6'],
        ['route' => 'admin.bookings', 'match' => 'admin.bookings*', 'label' => __('Bookings'), 'badge' => $pendingBookingsCount, 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ['route' => 'admin.leads', 'match' => 'admin.leads*', 'label' => __('Leads CRM'), 'badge' => $dueLeadsCount, 'icon' => 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zm13 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75'],
    ];
    $cmsNav = [
        ['route' => 'admin.cms.index', 'match' => 'admin.cms.index|admin.cms.hero.*|admin.cms.company.*|admin.cms.about.*', 'label' => __('Site & Brand'), 'icon' => 'M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z'],
        ['route' => 'admin.cms.seo', 'match' => 'admin.cms.seo*', 'label' => __('SEO & Meta'), 'icon' => 'M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z'],
        ['route' => 'admin.cms.marketing', 'match' => 'admin.cms.marketing*|admin.cms.offers.*|admin.cms.testimonials.*|admin.cms.careers.*', 'label' => __('Offers & Reviews'), 'icon' => 'M7 7h10v10H7z M3 11h1M3 15h1M20 11h1M20 15h1'],
        ['route' => 'admin.cms.pages', 'match' => 'admin.cms.pages*|admin.cms.leaders.*|admin.cms.why.*|admin.cms.timeline.*', 'label' => __('Leadership & Pages'), 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['route' => 'admin.cms.media', 'match' => 'admin.cms.media*|admin.cms.gallery.*', 'label' => __('Media & Gallery'), 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
    ];
    $adminUser = session('admin_user', config('app.admin.user', 'admin'));
@endphp
<body class="min-h-screen bg-paper-100 text-ink antialiased lg:h-screen lg:overflow-hidden">
<div class="flex min-h-screen lg:h-screen lg:overflow-hidden">

    {{-- Mobile Backdrop --}}
    <div id="adminSidebarBackdrop" class="fixed inset-0 z-40 hidden bg-navy-900/60 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

    {{-- Sidebar (Locked in viewport) --}}
    <aside id="adminSidebar" class="no-print fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 -translate-x-full flex-col justify-between bg-navy-900 text-white transition-transform duration-200 lg:static lg:h-screen lg:translate-x-0">
        <div class="flex-1 overflow-y-auto px-4 py-6">
            <div class="flex items-center justify-between px-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('assets/logo-white.png') }}" alt="Kedia Builders" class="h-8 w-auto">
                    <span class="border-l border-white/15 pl-2.5 text-[10px] font-semibold uppercase tracking-widest text-brass-300">Kedia Console</span>
                </a>
                <button type="button" id="adminSidebarClose" class="rounded-lg p-1.5 text-zinc-400 hover:bg-white/10 hover:text-white lg:hidden" aria-label="{{ __('Close navigation') }}">&times;</button>
            </div>

            <div class="mt-8">
                <div class="px-3 text-[10px] font-semibold uppercase tracking-widest text-zinc-400">{{ __('Operations') }}</div>
                <nav class="mt-2 space-y-1" aria-label="{{ __('Operations navigation') }}">
                    @foreach($opsNav as $item)
                        @php
                            $patterns = explode('|', $item['match']);
                            $active = collect($patterns)->contains(fn ($p) => request()->routeIs($p));
                        @endphp
                        <a href="{{ route($item['route']) }}"
                           @if($active) aria-current="page" @endif
                           class="flex items-center justify-between rounded-lg px-3 py-2.5 text-xs font-semibold transition {{ $active ? 'bg-navy text-white ring-1 ring-white/15' : 'text-zinc-300 hover:bg-white/5 hover:text-white' }}">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0 {{ $active ? 'text-brass-300' : 'text-zinc-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                                {{ $item['label'] }}
                            </span>
                            @if(!empty($item['badge']) && $item['badge'] > 0)
                                <span class="rounded-md bg-brass px-1.5 py-0.5 font-mono text-[10px] font-bold text-white">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="mt-8">
                <div class="px-3 text-[10px] font-semibold uppercase tracking-widest text-zinc-400">{{ __('Website CMS') }}</div>
                <nav class="mt-2 space-y-1" aria-label="{{ __('Website CMS navigation') }}">
                    @foreach($cmsNav as $item)
                        @php
                            $patterns = explode('|', $item['match']);
                            $active = collect($patterns)->contains(fn ($p) => request()->routeIs($p));
                        @endphp
                        <a href="{{ route($item['route']) }}"
                           @if($active) aria-current="page" @endif
                           class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-xs font-semibold transition {{ $active ? 'bg-navy text-white ring-1 ring-white/15' : 'text-zinc-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0 {{ $active ? 'text-brass-300' : 'text-zinc-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>

        <div class="shrink-0 border-t border-white/10 p-4 text-xs">
            <div class="rounded-lg bg-white/5 px-3 py-2.5">
                <div class="text-[10px] uppercase tracking-wider text-zinc-400">{{ __('Signed in as') }}</div>
                <div class="mt-0.5 truncate font-semibold text-white">{{ $adminUser }}</div>
            </div>
            <div class="mt-3 flex gap-2">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex-1 rounded-lg border border-white/15 px-3 py-2 text-center font-semibold text-zinc-200 transition hover:border-white/40 hover:text-white">{{ __('View Site') }}</a>
                <form action="{{ route('admin.logout') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full rounded-lg bg-white/10 px-3 py-2 font-semibold text-white transition hover:bg-brass">{{ __('Sign Out') }}</button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main Workspace (Independent scroll container) --}}
    <div class="flex min-w-0 flex-1 flex-col lg:h-screen lg:overflow-hidden">
        <header class="no-print shrink-0 border-b border-paper-300 bg-white">
            <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-3.5 sm:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" id="adminSidebarOpen" class="rounded-lg border border-paper-300 p-2 text-ink hover:bg-paper-100 lg:hidden" aria-label="{{ __('Open navigation') }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div>
                        <div class="text-[10px] font-semibold uppercase tracking-widest text-brass-700">{{ __('Kedia Builders Console') }}</div>
                        <h1 class="font-serif text-xl font-bold text-ink sm:text-2xl">@yield('admin_title')</h1>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @yield('admin_actions')
                </div>
            </div>
        </header>

        @hasSection('admin_subnav')
            <div class="no-print shrink-0 border-b border-paper-300 bg-white px-5 sm:px-8">
                @yield('admin_subnav')
            </div>
        @endif

        <main class="flex-1 overflow-y-auto px-5 py-6 sm:px-8">
            @if(session('success'))
                <div role="status" class="mb-6 flex items-start justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950" aria-label="{{ __('Dismiss') }}">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div role="alert" class="mb-6 flex items-start justify-between gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-900">
                    <span>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-950" aria-label="{{ __('Dismiss') }}">&times;</button>
                </div>
            @endif
            @if($errors->any())
                <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                    <div class="flex items-start justify-between gap-3">
                        <div class="font-semibold">{{ __('Please check the highlighted fields:') }}</div>
                        <button type="button" onclick="this.closest('[role=alert]').remove()" class="text-red-700 hover:text-red-950" aria-label="{{ __('Dismiss') }}">&times;</button>
                    </div>
                    <ul class="mt-1.5 list-disc space-y-0.5 pl-5 text-xs">
                        @foreach($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('admin')
        </main>
    </div>
</div>

<script>
(function () {
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('adminSidebarBackdrop');
    const openBtn = document.getElementById('adminSidebarOpen');
    const closeBtn = document.getElementById('adminSidebarClose');

    const toggleSidebar = (open) => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
    };

    if (openBtn) openBtn.addEventListener('click', () => toggleSidebar(true));
    if (closeBtn) closeBtn.addEventListener('click', () => toggleSidebar(false));
    if (backdrop) backdrop.addEventListener('click', () => toggleSidebar(false));

    // Modal / dialog handler for admin panels (e.g. Add Unit modal)
    document.querySelectorAll('[data-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const panel = document.getElementById(btn.dataset.open);
            if (!panel) return;
            panel.hidden = false;
            panel.setAttribute('aria-hidden', 'false');
            requestAnimationFrame(() => panel.classList.add('is-open'));
        });
    });

    document.querySelectorAll('[data-panel]').forEach((panel) => {
        panel.querySelectorAll('[data-close]').forEach((close) => {
            close.addEventListener('click', () => {
                panel.classList.remove('is-open');
                panel.setAttribute('aria-hidden', 'true');
                setTimeout(() => { panel.hidden = true; }, 150);
            });
        });
        panel.addEventListener('click', (e) => {
            if (e.target === panel) {
                panel.classList.remove('is-open');
                panel.setAttribute('aria-hidden', 'true');
                setTimeout(() => { panel.hidden = true; }, 150);
            }
        });
    });
})();
</script>
@stack('scripts')
</body>
</html>
