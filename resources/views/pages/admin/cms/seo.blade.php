@extends('pages.admin.shell')

@section('title', 'Admin · SEO & Meta Manager | Kedia Builders')
@section('admin_title', __('Website CMS · SEO & Search Optimisation'))
@section('admin_actions')
    <a href="{{ route('sitemap') }}" target="_blank" class="btn-ghost btn-sm">{{ __('View sitemap.xml') }}</a>
    <a href="{{ route('robots') }}" target="_blank" class="btn-ghost btn-sm">{{ __('View robots.txt') }}</a>
@endsection

@section('admin_subnav')
    @include('pages.admin.cms._tabs', ['currentTabKey' => 'seo-' . $activeTab])
@endsection

@section('admin')

@if($activeTab === 'global')
    <div class="grid gap-6 xl:grid-cols-12">
        {{-- Left Form --}}
        <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm xl:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-paper-200 pb-4">
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Global Defaults & Verification') }}</div>
                    <h2 class="font-serif text-xl font-bold text-ink">{{ __('Search Meta, Social OG Image & Analytics') }}</h2>
                </div>
                @if(in_array('seo', $overridden, true))
                    <form action="{{ route('admin.cms.reset', 'seo') }}" method="POST" onsubmit="return confirm('{{ __('Reset all SEO settings to default?') }}')">
                        @csrf
                        <button class="btn btn-sm border border-paper-300 text-xs text-zinc-600 hover:border-ink">{{ __('Reset All SEO') }}</button>
                    </form>
                @endif
            </div>

            <form action="{{ route('admin.cms.seo.global') }}" method="POST" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf @method('PUT')
                <input type="hidden" name="tab" value="global">
                <input type="hidden" name="robots_extra" value="{{ $seo['robots_extra'] ?? '' }}">

                <div class="sm:col-span-2">
                    <div class="flex items-center justify-between">
                        <label for="seo_title" class="field-label">{{ __('Fallback Meta Title') }}</label>
                        <span id="seoTitleCount" class="font-mono text-[11px] text-zinc-500">0 / 60</span>
                    </div>
                    <input id="seo_title" name="default_title" value="{{ old('default_title', $seo['default_title']) }}" required class="field">
                </div>

                <div class="sm:col-span-2">
                    <div class="flex items-center justify-between">
                        <label for="seo_desc" class="field-label">{{ __('Fallback Meta Description') }}</label>
                        <span id="seoDescCount" class="font-mono text-[11px] text-zinc-500">0 / 160</span>
                    </div>
                    <textarea id="seo_desc" name="default_description" rows="3" required class="field">{{ old('default_description', $seo['default_description']) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="seo_kw" class="field-label">{{ __('Meta Keywords (Comma-Separated)') }}</label>
                    <input id="seo_kw" name="default_keywords" value="{{ old('default_keywords', $seo['default_keywords']) }}" class="field">
                </div>

                <div>
                    <label for="seo_robots" class="field-label">{{ __('Default Robots Indexing') }}</label>
                    <select id="seo_robots" name="robots" class="field">
                        @foreach(['index, follow', 'noindex, nofollow', 'index, nofollow', 'noindex, follow'] as $opt)
                            <option value="{{ $opt }}" @selected(($seo['robots'] ?? 'index, follow') === $opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="seo_og_path" class="field-label">{{ __('Default OpenGraph / Social Share Image Path') }}</label>
                    <input id="seo_og_path" name="og_image" value="{{ old('og_image', $seo['og_image']) }}" class="field font-mono text-xs">
                </div>

                <div class="sm:col-span-2">
                    <label for="seo_og_upload" class="field-label">{{ __('Or Upload New Social Share Banner (1200x630 JPG/PNG/WEBP)') }}</label>
                    <input id="seo_og_upload" name="og_upload" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs text-zinc-600 file:mr-3 file:rounded-lg file:border file:border-paper-300 file:bg-paper-100 file:px-3 file:py-2 file:text-xs file:font-semibold">
                </div>

                <div>
                    <label for="seo_ga4" class="field-label">{{ __('Google Analytics 4 ID (Optional)') }}</label>
                    <input id="seo_ga4" name="ga4_id" value="{{ old('ga4_id', $seo['ga4_id']) }}" placeholder="G-XXXXXXXXXX" class="field font-mono text-xs">
                </div>

                <div>
                    <label for="seo_gtm" class="field-label">{{ __('Google Tag Manager ID (Optional)') }}</label>
                    <input id="seo_gtm" name="gtm_id" value="{{ old('gtm_id', $seo['gtm_id']) }}" placeholder="GTM-XXXXXXX" class="field font-mono text-xs">
                </div>

                <div>
                    <label for="seo_gsv" class="field-label">{{ __('Google Search Console Verification Code') }}</label>
                    <input id="seo_gsv" name="google_verification" value="{{ old('google_verification', $seo['google_verification']) }}" placeholder="google-site-verification token" class="field font-mono text-xs">
                </div>

                <div>
                    <label for="seo_bing" class="field-label">{{ __('Bing Webmaster Verification Code') }}</label>
                    <input id="seo_bing" name="bing_verification" value="{{ old('bing_verification', $seo['bing_verification']) }}" placeholder="msvalidate.01 token" class="field font-mono text-xs">
                </div>

                <div class="sm:col-span-2 border-t border-paper-200 pt-3">
                    <div class="field-label">{{ __('Schema.org LocalBusiness / RealEstateAgent Address') }}</div>
                    <div class="grid gap-3 sm:grid-cols-4">
                        <input name="schema_street" value="{{ old('schema_street', $seo['schema_street']) }}" placeholder="Street" required class="sm:col-span-2 field !py-2 text-xs">
                        <input name="schema_city" value="{{ old('schema_city', $seo['schema_city']) }}" placeholder="City" required class="field !py-2 text-xs">
                        <input name="schema_postal" value="{{ old('schema_postal', $seo['schema_postal']) }}" placeholder="PIN" required class="field !py-2 font-mono text-xs">
                        <input type="hidden" name="schema_region" value="{{ old('schema_region', $seo['schema_region']) }}">
                    </div>
                </div>

                <div class="sm:col-span-2 flex justify-end border-t border-paper-200 pt-4">
                    <button type="submit" class="btn-navy btn-sm">{{ __('Save Global SEO & Analytics') }}</button>
                </div>
            </form>
        </section>

        {{-- Right Live Google Search + Social Preview --}}
        <aside class="space-y-5 xl:col-span-4">
            <div class="rounded-xl border border-paper-300 bg-white p-5 shadow-sm">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Live Search Snippet') }}</div>
                <div class="mt-3 rounded-lg border border-paper-200 bg-paper-100/60 p-4">
                    <div class="text-xs text-zinc-600">{{ parse_url(url('/'), PHP_URL_HOST) ?: 'kediabuilders.com' }}</div>
                    <div id="serpPreviewTitle" class="mt-1 text-base font-semibold leading-snug text-[#1a0dab]">{{ $seo['default_title'] }}</div>
                    <p id="serpPreviewDesc" class="mt-1 text-xs leading-relaxed text-zinc-600">{{ $seo['default_description'] }}</p>
                </div>
            </div>

            <div class="rounded-xl border border-paper-300 bg-white p-5 shadow-sm">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Social Share Card Preview') }}</div>
                <div class="mt-3 overflow-hidden rounded-lg border border-paper-200">
                    <img src="{{ asset(ltrim($seo['og_image'], '/')) }}" alt="OG Share Preview" class="aspect-[1200/630] w-full object-cover bg-paper-100">
                    <div class="bg-paper-100/60 p-3">
                        <div class="text-[10px] uppercase tracking-wider text-zinc-500">{{ parse_url(url('/'), PHP_URL_HOST) ?: 'kediabuilders.com' }}</div>
                        <div class="mt-0.5 truncate text-xs font-bold text-ink">{{ $seo['default_title'] }}</div>
                    </div>
                </div>
            </div>
        </aside>
    </div>

@elseif($activeTab === 'pages')
    <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm">
        <div class="border-b border-paper-200 pb-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Granular Overrides') }}</div>
            <h2 class="font-serif text-xl font-bold text-ink">{{ __('Per-Page & Per-Project Meta Tags') }}</h2>
            <p class="mt-1 text-xs text-zinc-500">{{ __('Leave any field blank to keep the template default. Custom values automatically override title, description, keywords, and robots tags.') }}</p>
        </div>

        <form action="{{ route('admin.cms.seo.pages') }}" method="POST" class="mt-5 space-y-6">
            @csrf @method('PUT')

            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-navy mb-3">{{ __('Public Pages') }}</h3>
                <div class="space-y-3">
                    @foreach($seo['pages'] as $routeKey => $meta)
                        <div class="grid gap-3 rounded-lg border border-paper-200 bg-paper-100/50 p-4 lg:grid-cols-12">
                            <div class="lg:col-span-3">
                                <div class="text-sm font-bold text-ink">{{ $meta['label'] ?? $routeKey }}</div>
                                <div class="font-mono text-[11px] text-zinc-500">{{ $meta['path'] ?? '' }}</div>
                                <select name="pages[{{ $routeKey }}][robots]" class="field mt-2 !py-1.5 text-xs">
                                    <option value="">{{ __('Default robots') }}</option>
                                    @foreach(['index, follow', 'noindex, nofollow', 'index, nofollow', 'noindex, follow'] as $opt)
                                        <option value="{{ $opt }}" @selected(($meta['robots'] ?? '') === $opt)>{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-2 lg:col-span-9">
                                <div class="grid gap-2 sm:grid-cols-2">
                                    <input name="pages[{{ $routeKey }}][title]" value="{{ $meta['title'] ?? '' }}" placeholder="{{ __('Custom SEO title...') }}" class="field !py-2 text-xs">
                                    <input name="pages[{{ $routeKey }}][keywords]" value="{{ $meta['keywords'] ?? '' }}" placeholder="{{ __('Keywords (comma-separated)...') }}" class="field !py-2 text-xs">
                                </div>
                                <textarea name="pages[{{ $routeKey }}][description]" rows="2" placeholder="{{ __('Custom meta description (140-160 characters ideal)...') }}" class="field text-xs">{{ $meta['description'] ?? '' }}</textarea>
                                <input type="hidden" name="pages[{{ $routeKey }}][og_image]" value="{{ $meta['og_image'] ?? '' }}">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="border-t border-paper-200 pt-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-navy mb-3">{{ __('Township Project Pages') }}</h3>
                <div class="space-y-3">
                    @foreach($projects as $p)
                        @php $pSeo = $seo['projects'][$p->slug] ?? []; @endphp
                        <div class="grid gap-3 rounded-lg border border-paper-200 bg-paper-100/50 p-4 lg:grid-cols-12">
                            <div class="lg:col-span-3">
                                <div class="text-sm font-bold text-ink">{{ $p->name }}</div>
                                <div class="font-mono text-[11px] text-zinc-500">/projects/{{ $p->slug }}</div>
                                <select name="projects[{{ $p->slug }}][robots]" class="field mt-2 !py-1.5 text-xs">
                                    <option value="">{{ __('Default robots') }}</option>
                                    @foreach(['index, follow', 'noindex, nofollow'] as $opt)
                                        <option value="{{ $opt }}" @selected(($pSeo['robots'] ?? '') === $opt)>{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-2 lg:col-span-9">
                                <div class="grid gap-2 sm:grid-cols-2">
                                    <input name="projects[{{ $p->slug }}][title]" value="{{ $pSeo['title'] ?? '' }}" placeholder="{{ __('Custom project SEO title...') }}" class="field !py-2 text-xs">
                                    <input name="projects[{{ $p->slug }}][keywords]" value="{{ $pSeo['keywords'] ?? '' }}" placeholder="{{ __('Project keywords...') }}" class="field !py-2 text-xs">
                                </div>
                                <textarea name="projects[{{ $p->slug }}][description]" rows="2" placeholder="{{ __('Custom project meta description...') }}" class="field text-xs">{{ $pSeo['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end border-t border-paper-200 pt-4">
                <button type="submit" class="btn-navy btn-sm">{{ __('Save Page & Project SEO Overrides') }}</button>
            </div>
        </form>
    </section>

@else
    <div class="grid gap-6 lg:grid-cols-12">
        <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm lg:col-span-7">
            <div class="border-b border-paper-200 pb-4">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Crawler Directives') }}</div>
                <h2 class="font-serif text-xl font-bold text-ink">{{ __('robots.txt Configuration') }}</h2>
                <p class="mt-1 text-xs text-zinc-500">{{ __('Core admin, booking, API, and account protections remain enforced automatically. Add extra crawler rules below.') }}</p>
            </div>

            <form action="{{ route('admin.cms.seo.global') }}" method="POST" class="mt-5 space-y-4">
                @csrf @method('PUT')
                <input type="hidden" name="tab" value="technical">
                <input type="hidden" name="default_title" value="{{ $seo['default_title'] }}">
                <input type="hidden" name="default_description" value="{{ $seo['default_description'] }}">
                <input type="hidden" name="default_keywords" value="{{ $seo['default_keywords'] }}">
                <input type="hidden" name="og_image" value="{{ $seo['og_image'] }}">
                <input type="hidden" name="robots" value="{{ $seo['robots'] }}">
                <input type="hidden" name="google_verification" value="{{ $seo['google_verification'] }}">
                <input type="hidden" name="bing_verification" value="{{ $seo['bing_verification'] }}">
                <input type="hidden" name="ga4_id" value="{{ $seo['ga4_id'] }}">
                <input type="hidden" name="gtm_id" value="{{ $seo['gtm_id'] }}">
                <input type="hidden" name="schema_street" value="{{ $seo['schema_street'] }}">
                <input type="hidden" name="schema_city" value="{{ $seo['schema_city'] }}">
                <input type="hidden" name="schema_region" value="{{ $seo['schema_region'] }}">
                <input type="hidden" name="schema_postal" value="{{ $seo['schema_postal'] }}">

                <div>
                    <label for="robots_extra" class="field-label">{{ __('Additional robots.txt Rules (One Per Line)') }}</label>
                    <textarea id="robots_extra" name="robots_extra" rows="5" placeholder="Disallow: /compare&#10;Crawl-delay: 5" class="field font-mono text-xs">{{ old('robots_extra', $seo['robots_extra']) }}</textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn-navy btn-sm">{{ __('Save Robots Rules') }}</button>
                </div>
            </form>
        </section>

        <aside class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm lg:col-span-5 space-y-4">
            <div class="border-b border-paper-200 pb-4">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Dynamic XML Sitemap') }}</div>
                <h2 class="font-serif text-xl font-bold text-ink">{{ __('Indexed URLs Overview') }}</h2>
            </div>

            <dl class="divide-y divide-paper-200 text-sm">
                <div class="flex justify-between py-2.5"><dt class="text-zinc-600">{{ __('Core public routes') }}</dt><dd class="font-mono font-bold text-ink">{{ $sitemapStats['static'] }}</dd></div>
                <div class="flex justify-between py-2.5"><dt class="text-zinc-600">{{ __('Township project pages') }}</dt><dd class="font-mono font-bold text-ink">{{ $sitemapStats['projects'] }}</dd></div>
                <div class="flex justify-between py-2.5"><dt class="text-zinc-600">{{ __('Individual unit pages') }}</dt><dd class="font-mono font-bold text-ink">{{ $sitemapStats['units'] }}</dd></div>
                <div class="flex justify-between py-2.5 font-bold text-navy"><dt>{{ __('Total URLs in sitemap.xml') }}</dt><dd class="font-mono">{{ $sitemapStats['total'] }}</dd></div>
            </dl>

            <div class="flex flex-wrap gap-2 pt-2">
                <a href="{{ route('sitemap') }}" target="_blank" class="btn-brass btn-sm flex-1">{{ __('Open sitemap.xml') }}</a>
                <button type="button" onclick="navigator.clipboard && navigator.clipboard.writeText(@json(route('sitemap'))); this.textContent='Copied URL';" class="btn-ghost btn-sm flex-1">{{ __('Copy Sitemap URL') }}</button>
            </div>
        </aside>
    </div>
@endif

@push('scripts')
<script>
(function () {
    const titleInput = document.getElementById('seo_title');
    const descInput = document.getElementById('seo_desc');
    const titleOut = document.getElementById('serpPreviewTitle');
    const descOut = document.getElementById('serpPreviewDesc');
    const titleCount = document.getElementById('seoTitleCount');
    const descCount = document.getElementById('seoDescCount');
    if (!titleInput || !descInput) return;

    const sync = () => {
        const t = titleInput.value || '';
        const d = descInput.value || '';
        if (titleOut) titleOut.textContent = t;
        if (descOut) descOut.textContent = d;
        if (titleCount) titleCount.textContent = t.length + ' / 60';
        if (descCount) descCount.textContent = d.length + ' / 160';
    };
    sync();
    titleInput.addEventListener('input', sync);
    descInput.addEventListener('input', sync);
})();
</script>
@endpush
@endsection
