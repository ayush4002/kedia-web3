@php
    $company = config('kedia.company');
    $latest = \App\Models\Project::where('status', 'ongoing')->orderBy('sort_order')->take(5)->get(['slug', 'name', 'location', 'rera_number']);
@endphp
<footer class="bg-navy-900 pt-16 text-white">
    <div class="container-site">
        <div class="grid gap-10 pb-12 md:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <a href="{{ route('home') }}" class="inline-block" aria-label="{{ __('Home') }}">
                    <img src="{{ asset('assets/logo-white.png') }}" alt="Kedia Builders & Colonizers" class="h-11 w-auto" loading="lazy">
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-stone-300">“{{ __($company['tagline']) }}”</p>
                <div class="mt-5 flex flex-wrap gap-2">
                    <span class="rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-medium text-stone-200">{{ __('Est.') }} {{ $company['founded'] }}</span>
                    <span class="rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-medium text-stone-200">{{ __('200+ projects') }}</span>
                    <span class="rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-medium text-stone-200">{{ __('JDA approved') }}</span>
                </div>
                <div class="mt-5 flex gap-2">
                    @foreach(config('kedia.socials') as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener" class="rounded-full border border-white/15 px-3.5 py-1.5 text-xs font-medium text-stone-300 transition hover:border-brass hover:text-brass-300" aria-label="{{ $social['label'] }} {{ $social['handle'] }}">{{ $social['label'] }}</a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-brass-300">{{ __('Explore') }}</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-stone-300">
                    @foreach([['projects.index', __('All projects')], ['about', __('Our story')], ['about.why', __('Why invest')], ['gallery', __('Gallery')], ['tools', __('EMI & price tools')], ['nri', __('NRI corner')], ['careers', __('Careers')], ['account', __('My account')]] as [$r, $label])
                        <li><a href="{{ route($r) }}" class="transition hover:text-white">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-brass-300">{{ __('Latest projects') }}</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    @foreach($latest as $p)
                        <li>
                            <a href="{{ route('projects.show', $p->slug) }}" class="group block">
                                <span class="font-medium text-white transition group-hover:text-brass-300">{{ $p->name }}</span>
                                <span class="block text-xs text-stone-400">RERA {{ $p->rera_number }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-brass-300">{{ __('Contact') }}</h2>
                <address class="mt-4 space-y-2.5 text-sm not-italic text-stone-300">
                    <p>{{ __($company['address']) }}</p>
                    <p><a href="tel:{{ $company['phone_href'] }}" class="font-serif text-xl font-bold text-white transition hover:text-brass-300">{{ $company['phone'] }}</a></p>
                    <p><a href="https://wa.me/{{ $company['whatsapp_href'] }}" target="_blank" rel="noopener" class="transition hover:text-white">WhatsApp {{ $company['whatsapp'] }}</a></p>
                    <p><a href="mailto:{{ $company['email'] }}" class="break-all transition hover:text-white">{{ $company['email'] }}</a></p>
                    <p class="text-xs text-stone-400">{{ __($company['hours']) }}</p>
                </address>
            </div>
        </div>

        <div class="border-t border-white/10 py-6 grid gap-4 text-xs text-stone-400 lg:grid-cols-2">
            <p class="max-w-xl leading-relaxed">
                {{ __('All Kedia townships are JDA approved. RAJ-RERA registration numbers are shown on every project page; verify them at rera.rajasthan.gov.in. Prices, offers and availability are indicative and subject to change.') }}
            </p>
            <div class="flex flex-wrap items-start gap-x-6 gap-y-2 lg:justify-end">
                <a href="{{ route('legal.privacy') }}" class="hover:text-white">{{ __('Privacy Policy') }}</a>
                <a href="{{ route('legal.terms') }}" class="hover:text-white">{{ __('Terms of Use') }}</a>
                <a href="{{ route('legal.refund') }}" class="hover:text-white">{{ __('Refund & Booking Policy') }}</a>
                <a href="{{ route('legal') }}" class="hover:text-white">{{ __('RERA disclosures') }}</a>
                <a href="{{ route('sitemap') }}" class="hover:text-white">{{ __('Sitemap') }}</a>
            </div>
        </div>
        <div class="border-t border-white/10 py-5 text-xs text-stone-500">
            &copy; {{ date('Y') }} {{ $company['name'] }}. {{ __('All rights reserved.') }}
        </div>
    </div>
</footer>
