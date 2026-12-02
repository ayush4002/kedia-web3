@props(['eyebrow' => null, 'title', 'dark' => false, 'align' => 'left'])
<div {{ $attributes->merge(['class' => ($align === 'center' ? 'mx-auto text-center ' : '') . 'max-w-3xl']) }}>
    @if($eyebrow)
        <div class="text-xs font-semibold uppercase tracking-wider {{ $dark ? 'text-brass-300' : 'text-brass-700' }} {{ $align === 'center' ? 'justify-center' : '' }}">
            {{ $eyebrow }}
        </div>
    @endif
    <h2 class="display-lg mt-2 {{ $dark ? 'text-white' : 'text-navy' }}">{{ $title }}</h2>
    @if(trim($slot))
        <div class="mt-3 text-base leading-relaxed {{ $dark ? 'text-slate-300' : 'text-slate-600' }}">{{ $slot }}</div>
    @endif
</div>
