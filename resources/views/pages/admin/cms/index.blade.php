@extends('pages.admin.shell')

@section('title', 'Admin · Website CMS | Kedia Builders')
@section('admin_title', __('Website CMS · Site & Brand'))
@section('admin_actions')
    <a href="{{ route('home') }}" target="_blank" class="btn-ghost btn-sm">{{ __('Preview Homepage') }}</a>
@endsection

@section('admin_subnav')
    @include('pages.admin.cms._tabs', ['currentTabKey' => $activeTab])
@endsection

@section('admin')

@if($activeTab === 'hero')
    <div class="grid gap-6 xl:grid-cols-12">
        <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm xl:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-paper-200 pb-4">
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Homepage Hero') }}</div>
                    <h2 class="font-serif text-xl font-bold text-ink">{{ __('Headline, Eyebrow & Call to Action') }}</h2>
                </div>
                @if(in_array('hero', $overridden, true))
                    <form action="{{ route('admin.cms.reset', 'hero') }}" method="POST" onsubmit="return confirm('{{ __('Reset hero text to default?') }}')">
                        @csrf
                        <button class="btn btn-sm border border-paper-300 text-xs text-zinc-600 hover:border-ink hover:text-ink">{{ __('Reset to Default') }}</button>
                    </form>
                @endif
            </div>

            <form action="{{ route('admin.cms.hero.update') }}" method="POST" class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @csrf @method('PUT')
                <div class="sm:col-span-2">
                    <label for="cms_hero_eyebrow" class="field-label">{{ __('Eyebrow Kicker') }}</label>
                    <input id="cms_hero_eyebrow" name="eyebrow" value="{{ old('eyebrow', $hero['eyebrow']) }}" required class="field">
                </div>
                <div>
                    <label for="cms_hero_badge" class="field-label">{{ __('Spotlight Badge') }}</label>
                    <input id="cms_hero_badge" name="spotlight_badge" value="{{ old('spotlight_badge', $hero['spotlight_badge']) }}" required class="field">
                </div>
                <div>
                    <label for="cms_hero_prefix" class="field-label">{{ __('Headline Part 1') }}</label>
                    <input id="cms_hero_prefix" name="title_prefix" value="{{ old('title_prefix', $hero['title_prefix']) }}" required class="field">
                </div>
                <div>
                    <label for="cms_hero_accent" class="field-label">{{ __('Headline Accent (Green)') }}</label>
                    <input id="cms_hero_accent" name="title_accent" value="{{ old('title_accent', $hero['title_accent']) }}" required class="field">
                </div>
                <div>
                    <label for="cms_hero_suffix" class="field-label">{{ __('Headline Line 2') }}</label>
                    <input id="cms_hero_suffix" name="title_suffix" value="{{ old('title_suffix', $hero['title_suffix']) }}" required class="field">
                </div>
                <div class="sm:col-span-2">
                    <label for="cms_hero_sub" class="field-label">{{ __('Hero Subtitle') }}</label>
                    <textarea id="cms_hero_sub" name="subtitle" rows="3" required class="field">{{ old('subtitle', $hero['subtitle']) }}</textarea>
                </div>
                <div>
                    <label for="cms_hero_cta" class="field-label">{{ __('Primary Button Label') }}</label>
                    <input id="cms_hero_cta" name="primary_cta" value="{{ old('primary_cta', $hero['primary_cta']) }}" required class="field">
                </div>
                <div class="sm:col-span-2 lg:col-span-3 flex justify-end border-t border-paper-200 pt-4">
                    <button type="submit" class="btn-navy btn-sm">{{ __('Save Hero Copy') }}</button>
                </div>
            </form>
        </section>

        {{-- Live Hero Copy Preview --}}
        <aside class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm xl:col-span-4 space-y-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Live Preview') }}</div>
            <div class="rounded-xl border border-paper-200 bg-paper-100/60 p-5">
                <div class="text-[10px] font-semibold uppercase tracking-widest text-brass-700">{{ $hero['eyebrow'] }}</div>
                <div class="mt-2 font-serif text-2xl font-bold leading-tight text-ink">
                    {{ $hero['title_prefix'] }} <span class="text-navy">{{ $hero['title_accent'] }}</span><br>{{ $hero['title_suffix'] }}
                </div>
                <p class="mt-2.5 text-xs leading-relaxed text-zinc-600">{{ $hero['subtitle'] }}</p>
                <div class="mt-4 inline-block rounded-lg bg-navy-900 px-3.5 py-2 text-xs font-semibold text-white">{{ $hero['primary_cta'] }}</div>
            </div>
        </aside>
    </div>

@elseif($activeTab === 'company')
    <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-paper-200 pb-4">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Global Brand & Contacts') }}</div>
                <h2 class="font-serif text-xl font-bold text-ink">{{ __('Company Info, Contact Desk & Social Channels') }}</h2>
            </div>
            @if(in_array('company', $overridden, true))
                <form action="{{ route('admin.cms.reset', 'company') }}" method="POST" onsubmit="return confirm('{{ __('Reset company settings to default?') }}')">
                    @csrf
                    <button class="btn btn-sm border border-paper-300 text-xs text-zinc-600 hover:border-ink hover:text-ink">{{ __('Reset Company') }}</button>
                </form>
            @endif
        </div>

        <form action="{{ route('admin.cms.company.update') }}" method="POST" class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @csrf @method('PUT')
            <div>
                <label for="cms_co_name" class="field-label">{{ __('Company Name') }}</label>
                <input id="cms_co_name" name="name" value="{{ old('name', $company['name']) }}" required class="field">
            </div>
            <div>
                <label for="cms_co_founded" class="field-label">{{ __('Founded Year') }}</label>
                <input id="cms_co_founded" name="founded" type="number" value="{{ old('founded', $company['founded']) }}" required class="field">
            </div>
            <div>
                <label for="cms_co_rera" class="field-label">{{ __('Primary RAJ-RERA Number') }}</label>
                <input id="cms_co_rera" name="lead_rera" value="{{ old('lead_rera', $company['lead_rera']) }}" required class="field font-mono text-xs">
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <label for="cms_co_tag" class="field-label">{{ __('Brand Tagline') }}</label>
                <input id="cms_co_tag" name="tagline" value="{{ old('tagline', $company['tagline']) }}" required class="field">
            </div>
            <div>
                <label for="cms_co_phone" class="field-label">{{ __('Phone Number') }}</label>
                <input id="cms_co_phone" name="phone" value="{{ old('phone', $company['phone']) }}" required class="field">
            </div>
            <div>
                <label for="cms_co_wa" class="field-label">{{ __('WhatsApp Number') }}</label>
                <input id="cms_co_wa" name="whatsapp" value="{{ old('whatsapp', $company['whatsapp']) }}" required class="field">
            </div>
            <div>
                <label for="cms_co_email" class="field-label">{{ __('Official Email') }}</label>
                <input id="cms_co_email" name="email" type="email" value="{{ old('email', $company['email']) }}" required class="field">
            </div>
            <div class="sm:col-span-2">
                <label for="cms_co_addr" class="field-label">{{ __('Office Address') }}</label>
                <input id="cms_co_addr" name="address" value="{{ old('address', $company['address']) }}" required class="field">
            </div>
            <div>
                <label for="cms_co_hours" class="field-label">{{ __('Visiting Hours') }}</label>
                <input id="cms_co_hours" name="hours" value="{{ old('hours', $company['hours']) }}" required class="field">
            </div>
            <div>
                <label for="cms_hold_hours" class="field-label">{{ __('Token Hold Window (Hours)') }}</label>
                <input id="cms_hold_hours" name="hold_hours" type="number" min="1" max="720" value="{{ old('hold_hours', $holdHours) }}" required class="field">
            </div>
            <div class="sm:col-span-2">
                <label for="cms_advisors" class="field-label">{{ __('Sales Advisors (One Per Line)') }}</label>
                <textarea id="cms_advisors" name="advisors_text" rows="3" required class="field">{{ old('advisors_text', implode("\n", (array) $advisors)) }}</textarea>
            </div>

            <div class="sm:col-span-2 lg:col-span-3 border-t border-paper-200 pt-4">
                <div class="field-label">{{ __('Social Channels') }}</div>
                <div class="grid gap-3 sm:grid-cols-3">
                    @foreach($socials as $i => $social)
                        <div class="rounded-lg border border-paper-200 bg-paper-100/60 p-3 space-y-2">
                            <input name="socials[{{ $i }}][label]" value="{{ $social['label'] }}" placeholder="Platform" required class="field !py-1.5 text-xs font-semibold">
                            <input name="socials[{{ $i }}][handle]" value="{{ $social['handle'] }}" placeholder="@handle" required class="field !py-1.5 text-xs">
                            <input name="socials[{{ $i }}][url]" value="{{ $social['url'] }}" placeholder="https://..." type="url" required class="field !py-1.5 font-mono text-xs">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="sm:col-span-2 lg:col-span-3 flex justify-end border-t border-paper-200 pt-4">
                <button type="submit" class="btn-navy btn-sm">{{ __('Save Company & Contact Settings') }}</button>
            </div>
        </form>
    </section>

@else
    <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-paper-200 pb-4">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Heritage & Key Numbers') }}</div>
                <h2 class="font-serif text-xl font-bold text-ink">{{ __('About Us, Vision, Mission & Statistics') }}</h2>
            </div>
            @if(in_array('about', $overridden, true))
                <form action="{{ route('admin.cms.reset', 'about') }}" method="POST" onsubmit="return confirm('{{ __('Reset About copy to default?') }}')">
                    @csrf
                    <button class="btn btn-sm border border-paper-300 text-xs text-zinc-600 hover:border-ink hover:text-ink">{{ __('Reset About') }}</button>
                </form>
            @endif
        </div>

        <form action="{{ route('admin.cms.about.update') }}" method="POST" class="mt-5 space-y-5">
            @csrf @method('PUT')
            <div class="grid gap-4 lg:grid-cols-2">
                <div>
                    <label for="cms_ab_intro" class="field-label">{{ __('Homepage & Story Intro') }}</label>
                    <textarea id="cms_ab_intro" name="intro" rows="3" required class="field">{{ old('intro', $about['intro']) }}</textarea>
                </div>
                <div>
                    <label for="cms_ab_port" class="field-label">{{ __('Portfolio Summary') }}</label>
                    <textarea id="cms_ab_port" name="portfolio" rows="3" required class="field">{{ old('portfolio', $about['portfolio']) }}</textarea>
                </div>
                <div>
                    <label for="cms_ab_vis" class="field-label">{{ __('Our Vision') }}</label>
                    <textarea id="cms_ab_vis" name="vision" rows="3" required class="field">{{ old('vision', $about['vision']) }}</textarea>
                </div>
                <div>
                    <label for="cms_ab_mis" class="field-label">{{ __('Our Mission') }}</label>
                    <textarea id="cms_ab_mis" name="mission" rows="3" required class="field">{{ old('mission', $about['mission']) }}</textarea>
                </div>
            </div>

            <div class="border-t border-paper-200 pt-4">
                <div class="field-label">{{ __('Headline Statistics Band') }}</div>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($stats as $i => $stat)
                        <div class="rounded-lg border border-paper-200 bg-paper-100/60 p-3 space-y-2">
                            <div class="grid grid-cols-3 gap-2">
                                <input name="stats[{{ $i }}][value]" value="{{ $stat['value'] }}" placeholder="1980" required class="col-span-2 field !py-1.5 font-mono text-xs">
                                <input name="stats[{{ $i }}][suffix]" value="{{ $stat['suffix'] ?? '' }}" placeholder="+" class="field !py-1.5 font-mono text-xs">
                            </div>
                            <input name="stats[{{ $i }}][label]" value="{{ $stat['label'] }}" placeholder="Label" required class="field !py-1.5 text-xs">
                            <label class="flex items-center gap-2 text-xs text-zinc-600">
                                <input type="checkbox" name="stats[{{ $i }}][plain]" value="1" class="h-3.5 w-3.5 accent-navy" @checked(!empty($stat['plain']))>
                                {{ __('Plain year (no comma)') }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end border-t border-paper-200 pt-4">
                <button type="submit" class="btn-navy btn-sm">{{ __('Save About & Statistics') }}</button>
            </div>
        </form>
    </section>
@endif

@endsection
