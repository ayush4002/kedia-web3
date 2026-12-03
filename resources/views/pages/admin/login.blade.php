<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Sign In · Kedia Builders</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/site.css') }}?v={{ @filemtime(public_path('assets/site.css')) }}">
</head>
<body class="min-h-screen bg-paper-100 text-ink antialiased">
<div class="grid min-h-screen lg:grid-cols-12">

    {{-- Left Brand & Architectural Overview --}}
    <aside class="flex flex-col justify-between bg-navy-900 px-8 py-10 text-white lg:col-span-5 lg:px-12 lg:py-14">
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <img src="{{ asset('assets/logo-white.png') }}" alt="Kedia Builders" class="h-10 w-auto">
                <span class="border-l border-white/20 pl-3 text-[11px] font-semibold uppercase tracking-widest text-brass-300">{{ __('Admin & CMS') }}</span>
            </a>

            <div class="mt-14 max-w-md">
                <p class="text-xs font-semibold uppercase tracking-widest text-brass-300">{{ __('Operations & Publishing') }}</p>
                <h1 class="mt-3 font-serif text-3xl font-bold leading-tight text-white sm:text-4xl">
                    {{ __('Manage projects, inventory, and live site content.') }}
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-zinc-300">
                    {{ __('Centralised control room for Jaipur township listings, unit pricing, booking verifications, buyer leads, and website CMS blocks.') }}
                </p>

                <dl class="mt-10 grid gap-4 border-t border-white/10 pt-8 text-sm">
                    <div class="flex items-start justify-between gap-4">
                        <dt class="font-semibold text-white">{{ __('Inventory & Pricing') }}</dt>
                        <dd class="text-right text-xs text-zinc-400">{{ __('Live availability, unit breakdowns & projects') }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="font-semibold text-white">{{ __('Bookings & Leads CRM') }}</dt>
                        <dd class="text-right text-xs text-zinc-400">{{ __('Token verification, CSV exports & advisor tracking') }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="font-semibold text-white">{{ __('Website CMS') }}</dt>
                        <dd class="text-right text-xs text-zinc-400">{{ __('Hero copy, offers, testimonials, media & team') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-6 text-xs text-zinc-400">
            <span>{{ __('Jaipur · Est. 1980 · Internal Staff Only') }}</span>
            <a href="{{ route('home') }}" class="font-semibold text-white hover:text-brass-300">{{ __('Back to public website') }}</a>
        </div>
    </aside>

    {{-- Right Sign-In Form --}}
    <main class="flex items-center justify-center px-6 py-12 lg:col-span-7 lg:px-14">
        <div class="w-full max-w-md rounded-2xl border border-paper-300 bg-white p-8 shadow-sm sm:p-10">
            <div>
                <div class="text-xs font-semibold uppercase tracking-widest text-brass-700">{{ __('Authorised Access') }}</div>
                <h2 class="mt-2 font-serif text-2xl font-bold text-ink sm:text-3xl">{{ __('Sign in to Admin') }}</h2>
                <p class="mt-1.5 text-sm text-zinc-500">{{ __('Enter your administrator username and password to continue.') }}</p>
            </div>

            @if(session('status'))
                <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label for="admin_username" class="field-label">{{ __('Username') }}</label>
                    <input
                        id="admin_username"
                        name="username"
                        type="text"
                        required
                        autofocus
                        autocomplete="username"
                        value="{{ old('username') }}"
                        placeholder="admin"
                        class="field"
                    >
                </div>

                <div>
                    <label for="admin_password" class="field-label">{{ __('Password') }}</label>
                    <div class="relative">
                        <input
                            id="admin_password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••••••"
                            class="field pr-16"
                        >
                        <button
                            type="button"
                            id="togglePasswordBtn"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-md px-2.5 py-1 text-xs font-semibold text-zinc-500 hover:bg-paper-100 hover:text-ink"
                            aria-label="{{ __('Show password') }}"
                        >
                            {{ __('Show') }}
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-navy w-full">
                    {{ __('Sign in to Console') }}
                </button>
            </form>

            <div class="mt-6 border-t border-paper-200 pt-5 text-xs leading-relaxed text-zinc-500">
                {{ __('Credentials are configured in the server .env file (ADMIN_USER / ADMIN_PASSWORD). Failed attempts are rate-limited.') }}
            </div>
        </div>
    </main>

</div>

<script>
(function () {
    const input = document.getElementById('admin_password');
    const toggle = document.getElementById('togglePasswordBtn');
    if (!input || !toggle) return;
    toggle.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        toggle.textContent = show ? @json(__('Hide')) : @json(__('Show'));
        toggle.setAttribute('aria-label', show ? @json(__('Hide password')) : @json(__('Show password')));
    });
})();
</script>
</body>
</html>
