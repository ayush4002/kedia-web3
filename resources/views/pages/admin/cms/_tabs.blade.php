@php
    $cmsTabs = [
        ['key' => 'hero', 'route' => 'admin.cms.index', 'tab' => 'hero', 'label' => __('Hero Banner')],
        ['key' => 'company', 'route' => 'admin.cms.index', 'tab' => 'company', 'label' => __('Company & Contact')],
        ['key' => 'about', 'route' => 'admin.cms.index', 'tab' => 'about', 'label' => __('About & Stats')],
        ['key' => 'seo-global', 'route' => 'admin.cms.seo', 'tab' => 'global', 'label' => __('SEO & Analytics')],
        ['key' => 'seo-pages', 'route' => 'admin.cms.seo', 'tab' => 'pages', 'label' => __('Page Meta')],
        ['key' => 'seo-technical', 'route' => 'admin.cms.seo', 'tab' => 'technical', 'label' => __('Sitemap & Robots')],
        ['key' => 'offers', 'route' => 'admin.cms.marketing', 'tab' => 'offers', 'label' => __('Offers')],
        ['key' => 'testimonials', 'route' => 'admin.cms.marketing', 'tab' => 'testimonials', 'label' => __('Testimonials')],
        ['key' => 'careers', 'route' => 'admin.cms.marketing', 'tab' => 'careers', 'label' => __('Careers')],
        ['key' => 'leaders', 'route' => 'admin.cms.pages', 'tab' => 'leaders', 'label' => __('Leadership')],
        ['key' => 'why', 'route' => 'admin.cms.pages', 'tab' => 'why', 'label' => __('Why Invest')],
        ['key' => 'timeline', 'route' => 'admin.cms.pages', 'tab' => 'timeline', 'label' => __('Timeline & Phases')],
        ['key' => 'library', 'route' => 'admin.cms.media', 'tab' => 'library', 'label' => __('Media Library')],
        ['key' => 'gallery', 'route' => 'admin.cms.media', 'tab' => 'gallery', 'label' => __('Gallery')],
    ];
@endphp
<nav class="-mb-px flex gap-1 overflow-x-auto" aria-label="{{ __('CMS section tabs') }}">
    @foreach($cmsTabs as $t)
        @php
            $isActive = ($currentTabKey ?? '') === $t['key'];
        @endphp
        <a href="{{ route($t['route'], ['tab' => $t['tab']]) }}"
           @if($isActive) aria-current="page" @endif
           class="flex-none border-b-2 px-3.5 py-2.5 text-xs font-semibold transition {{ $isActive ? 'border-navy text-navy' : 'border-transparent text-zinc-500 hover:border-paper-300 hover:text-ink' }}">
            {{ $t['label'] }}
        </a>
    @endforeach
</nav>
