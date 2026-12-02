@props(['eyebrow' => null, 'title', 'image' => null, 'crumb' => null])
<section class="bg-navy text-white">
    <div class="container-site grid items-center gap-8 py-12 lg:grid-cols-12 lg:py-16">
        <div class="{{ $image ? 'lg:col-span-7' : 'lg:col-span-10' }}">
            <nav class="text-xs font-medium text-stone-300" aria-label="{{ __('Breadcrumb') }}">
                <a href="{{ route('home') }}" class="hover:text-brass-300">{{ __('Home') }}</a> <span class="mx-1.5 text-stone-500">/</span> <span>{{ $crumb ?? $title }}</span>
            </nav>
            @if($eyebrow)<div class="mt-4 text-xs font-semibold uppercase tracking-wider text-brass-300">{{ $eyebrow }}</div>@endif
            <h1 class="display-xl mt-2 text-white">{{ $title }}</h1>
            @if(trim($slot))<div class="mt-4 max-w-2xl text-base leading-relaxed text-stone-200">{{ $slot }}</div>@endif
        </div>
        @if($image)
            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-2xl border border-white/15 bg-navy-900 shadow-lg">
                    <img fetchpriority="high" src="{{ str_starts_with($image, 'http') ? $image : asset(ltrim($image, '/')) }}" alt="" class="aspect-[16/10] w-full object-cover">
                </div>
            </div>
        @endif
    </div>
</section>
