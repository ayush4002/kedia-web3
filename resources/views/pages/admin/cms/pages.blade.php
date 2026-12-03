@extends('pages.admin.shell')

@section('title', 'Admin · CMS Leadership & Milestones | Kedia Builders')
@section('admin_title', __('Website CMS · Leadership & Milestones'))
@section('admin_actions')
    <a href="{{ route('admin.cms.index') }}" class="btn-ghost btn-sm">{{ __('Brand & Hero') }}</a>
    <a href="{{ route('admin.cms.media') }}" class="btn-ghost btn-sm">{{ __('Media Library') }}</a>
@endsection

@section('admin')
<div class="space-y-8">

    {{-- 1. LEADERSHIP PROFILES --}}
    <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-paper-200 pb-4">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Homepage & About') }}</div>
                <h2 class="font-serif text-xl font-bold text-ink">{{ __('Leadership Profiles') }}</h2>
            </div>
            @if(in_array('leaders', $overridden, true))
                <form action="{{ route('admin.cms.reset', 'leaders') }}" method="POST" onsubmit="return confirm('{{ __('Reset leadership profiles to default?') }}')">
                    @csrf
                    <button class="btn btn-sm border border-paper-300 text-xs text-zinc-600 hover:border-ink">{{ __('Reset to Default') }}</button>
                </form>
            @endif
        </div>

        <form action="{{ route('admin.cms.leaders.update') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-5">
            @csrf @method('PUT')
            <div class="grid gap-5 lg:grid-cols-3">
                @foreach($leaders as $i => $leader)
                    <div class="flex flex-col justify-between rounded-xl border border-paper-200 bg-paper-100/50 p-4 space-y-3">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset(ltrim($leader['photo'], '/')) }}" alt="{{ $leader['name'] }}" class="h-16 w-16 rounded-lg border border-paper-300 object-cover object-top">
                                <div class="min-w-0 flex-1">
                                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-zinc-500 mb-1">{{ __('Replace Photo') }}</label>
                                    <input type="file" name="leader_uploads[{{ $i }}]" accept=".jpg,.jpeg,.png,.webp" class="w-full text-[11px] text-zinc-600 file:mr-2 file:rounded file:border file:border-paper-300 file:bg-white file:px-2 file:py-1 file:text-[11px] file:font-semibold">
                                </div>
                            </div>
                            <input type="hidden" name="leaders[{{ $i }}][slug]" value="{{ $leader['slug'] }}">
                            <div>
                                <label class="field-label">{{ __('Name') }}</label>
                                <input name="leaders[{{ $i }}][name]" value="{{ $leader['name'] }}" required class="field !py-2">
                            </div>
                            <div>
                                <label class="field-label">{{ __('Role / Title') }}</label>
                                <input name="leaders[{{ $i }}][role]" value="{{ $leader['role'] }}" required class="field !py-2">
                            </div>
                            <div>
                                <label class="field-label">{{ __('Credentials / Tenure') }}</label>
                                <input name="leaders[{{ $i }}][meta]" value="{{ $leader['meta'] }}" required class="field !py-2 text-xs">
                            </div>
                            <div>
                                <label class="field-label">{{ __('Photo Path') }}</label>
                                <input name="leaders[{{ $i }}][photo]" value="{{ $leader['photo'] }}" required class="field !py-2 font-mono text-xs">
                            </div>
                            <div>
                                <label class="field-label">{{ __('Biography') }}</label>
                                <textarea name="leaders[{{ $i }}][bio]" rows="3" required class="field text-xs">{{ $leader['bio'] }}</textarea>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-end border-t border-paper-200 pt-4">
                <button type="submit" class="btn-navy btn-sm">{{ __('Save Leadership Team') }}</button>
            </div>
        </form>
    </section>

    {{-- 2. WHY INVEST PILLARS --}}
    <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-paper-200 pb-4">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Homepage & Why Invest') }}</div>
                <h2 class="font-serif text-xl font-bold text-ink">{{ __('Six Reasons Families Choose Us') }}</h2>
            </div>
            @if(in_array('why_invest', $overridden, true))
                <form action="{{ route('admin.cms.reset', 'why_invest') }}" method="POST" onsubmit="return confirm('{{ __('Reset pillars to default?') }}')">
                    @csrf
                    <button class="btn btn-sm border border-paper-300 text-xs text-zinc-600 hover:border-ink">{{ __('Reset to Default') }}</button>
                </form>
            @endif
        </div>

        <form action="{{ route('admin.cms.why.update') }}" method="POST" class="mt-5">
            @csrf @method('PUT')
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($whyInvest as $i => $item)
                    <div class="rounded-lg border border-paper-200 bg-paper-100/50 p-4 space-y-2.5">
                        <input type="hidden" name="items[{{ $i }}][key]" value="{{ $item['key'] }}">
                        <input type="hidden" name="items[{{ $i }}][icon]" value="{{ $item['icon'] }}">
                        <div>
                            <label class="field-label">{{ __('Pillar Title') }}</label>
                            <input name="items[{{ $i }}][title]" value="{{ $item['title'] }}" required class="field !py-2">
                        </div>
                        <div>
                            <label class="field-label">{{ __('Description') }}</label>
                            <textarea name="items[{{ $i }}][text]" rows="2" required class="field text-xs">{{ $item['text'] }}</textarea>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 flex justify-end border-t border-paper-200 pt-4">
                <button type="submit" class="btn-navy btn-sm">{{ __('Save Pillars') }}</button>
            </div>
        </form>
    </section>

    {{-- 3. TIMELINE, CONSTRUCTION PROGRESS & NEARBY LANDMARKS --}}
    <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-paper-200 pb-4">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Project Details & Heritage') }}</div>
                <h2 class="font-serif text-xl font-bold text-ink">{{ __('Timeline Milestones, Construction Phases & Landmarks') }}</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                @if(in_array('timeline', $overridden, true))
                    <form action="{{ route('admin.cms.reset', 'timeline') }}" method="POST">@csrf <button class="btn btn-sm border border-paper-300 text-xs">{{ __('Reset Timeline') }}</button></form>
                @endif
                @if(in_array('construction', $overridden, true))
                    <form action="{{ route('admin.cms.reset', 'construction') }}" method="POST">@csrf <button class="btn btn-sm border border-paper-300 text-xs">{{ __('Reset Phases') }}</button></form>
                @endif
            </div>
        </div>

        <form action="{{ route('admin.cms.timeline.update') }}" method="POST" class="mt-5 space-y-6">
            @csrf @method('PUT')

            <div>
                <div class="field-label">{{ __('Company Timeline (Our Story Page)') }}</div>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($timeline as $i => $t)
                        <div class="rounded-lg border border-paper-200 bg-paper-100/50 p-3 space-y-2">
                            <div class="grid grid-cols-3 gap-2">
                                <input name="timeline[{{ $i }}][year]" value="{{ $t['year'] }}" required class="field !py-1.5 font-mono text-xs">
                                <input name="timeline[{{ $i }}][title]" value="{{ $t['title'] }}" required class="col-span-2 field !py-1.5 text-xs font-semibold">
                            </div>
                            <textarea name="timeline[{{ $i }}][text]" rows="2" required class="field text-xs">{{ $t['text'] }}</textarea>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-6 border-t border-paper-200 pt-5 lg:grid-cols-2">
                <div>
                    <div class="field-label">{{ __('Construction Progress Phases') }}</div>
                    <div class="space-y-2">
                        @foreach($construction as $i => $c)
                            <div class="grid grid-cols-12 gap-2 rounded-lg border border-paper-200 bg-paper-100/50 p-2.5">
                                <input name="construction[{{ $i }}][phase]" value="{{ $c['phase'] }}" required class="col-span-6 field !py-1.5 text-xs">
                                <input name="construction[{{ $i }}][progress]" type="number" min="0" max="100" value="{{ $c['progress'] }}" required class="col-span-2 field !py-1.5 font-mono text-xs">
                                <input name="construction[{{ $i }}][date]" value="{{ $c['date'] }}" required class="col-span-4 field !py-1.5 text-xs">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <div class="field-label">{{ __('Nearby Jaipur Landmarks') }}</div>
                    <div class="space-y-2">
                        @foreach($landmarks as $i => $l)
                            <div class="grid grid-cols-12 gap-2 rounded-lg border border-paper-200 bg-paper-100/50 p-2.5">
                                <input name="landmarks[{{ $i }}][name]" value="{{ $l['name'] }}" required class="col-span-8 field !py-1.5 text-xs">
                                <input name="landmarks[{{ $i }}][distance]" value="{{ $l['distance'] }}" required class="col-span-4 field !py-1.5 text-xs">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex justify-end border-t border-paper-200 pt-4">
                <button type="submit" class="btn-navy btn-sm">{{ __('Save Timeline, Phases & Landmarks') }}</button>
            </div>
        </form>
    </section>

</div>
@endsection
