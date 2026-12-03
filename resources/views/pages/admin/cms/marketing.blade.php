@extends('pages.admin.shell')

@section('title', 'Admin · CMS Offers, Reviews & Jobs | Kedia Builders')
@section('admin_title', __('Website CMS · Offers, Reviews & Careers'))
@section('admin_actions')
    <a href="{{ route('admin.cms.index') }}" class="btn-ghost btn-sm">{{ __('Brand & Hero') }}</a>
    <a href="{{ route('admin.cms.pages') }}" class="btn-ghost btn-sm">{{ __('Leadership & Milestones') }}</a>
@endsection

@section('admin')
<div class="space-y-8">

    {{-- 1. TOWNSHIP OFFERS --}}
    <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-paper-200 pb-4">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Promotions') }}</div>
                <h2 class="font-serif text-xl font-bold text-ink">{{ __('Township Offers & Schemes') }}</h2>
            </div>
            <div class="flex items-center gap-2">
                @if(in_array('offers', $overridden, true))
                    <form action="{{ route('admin.cms.reset', 'offers') }}" method="POST" onsubmit="return confirm('{{ __('Reset offers to default?') }}')">
                        @csrf
                        <button class="btn btn-sm border border-paper-300 text-xs text-zinc-600 hover:border-ink">{{ __('Reset') }}</button>
                    </form>
                @endif
                <button type="button" data-add-row="offersList" data-template="offerTpl" class="btn-brass btn-sm">+ {{ __('Add Offer') }}</button>
            </div>
        </div>

        <form action="{{ route('admin.cms.offers.update') }}" method="POST" class="mt-5 space-y-4">
            @csrf @method('PUT')
            <div id="offersList" class="space-y-3">
                @foreach($offers as $i => $offer)
                    <div class="cms-row grid gap-3 rounded-lg border border-paper-200 bg-paper-100/50 p-4 sm:grid-cols-12">
                        <div class="sm:col-span-4">
                            <label class="field-label">{{ __('Offer Title') }}</label>
                            <input name="items[{{ $i }}][title]" value="{{ $offer['title'] }}" required class="field !py-2">
                        </div>
                        <div class="sm:col-span-4">
                            <label class="field-label">{{ __('Linked Project') }}</label>
                            <select name="items[{{ $i }}][project]" class="field !py-2">
                                @foreach($projects as $p)
                                    <option value="{{ $p->slug }}" @selected(($offer['project'] ?? '') === $p->slug)>{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-3">
                            <label class="field-label">{{ __('Validity Label') }}</label>
                            <input name="items[{{ $i }}][until]" value="{{ $offer['until'] }}" required class="field !py-2">
                        </div>
                        <div class="sm:col-span-1 flex items-end justify-end">
                            <button type="button" onclick="this.closest('.cms-row').remove()" class="rounded-lg border border-red-200 bg-white px-2.5 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">{{ __('Remove') }}</button>
                        </div>
                        <div class="sm:col-span-12">
                            <label class="field-label">{{ __('Offer Description') }}</label>
                            <textarea name="items[{{ $i }}][text]" rows="2" required class="field">{{ $offer['text'] }}</textarea>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-end border-t border-paper-200 pt-4">
                <button type="submit" class="btn-navy btn-sm">{{ __('Save Township Offers') }}</button>
            </div>
        </form>
    </section>

    {{-- 2. HOMEOWNER TESTIMONIALS --}}
    <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-paper-200 pb-4">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Social Proof') }}</div>
                <h2 class="font-serif text-xl font-bold text-ink">{{ __('Homeowner Testimonials') }}</h2>
            </div>
            <div class="flex items-center gap-2">
                @if(in_array('testimonials', $overridden, true))
                    <form action="{{ route('admin.cms.reset', 'testimonials') }}" method="POST" onsubmit="return confirm('{{ __('Reset testimonials to default?') }}')">
                        @csrf
                        <button class="btn btn-sm border border-paper-300 text-xs text-zinc-600 hover:border-ink">{{ __('Reset') }}</button>
                    </form>
                @endif
                <button type="button" data-add-row="testimonialsList" data-template="testimonialTpl" class="btn-brass btn-sm">+ {{ __('Add Testimonial') }}</button>
            </div>
        </div>

        <form action="{{ route('admin.cms.testimonials.update') }}" method="POST" class="mt-5 space-y-4">
            @csrf @method('PUT')
            <div id="testimonialsList" class="space-y-3">
                @foreach($testimonials as $i => $t)
                    <div class="cms-row grid gap-3 rounded-lg border border-paper-200 bg-paper-100/50 p-4 sm:grid-cols-12">
                        <div class="sm:col-span-5">
                            <label class="field-label">{{ __('Buyer Name') }}</label>
                            <input name="items[{{ $i }}][name]" value="{{ $t['name'] }}" required class="field !py-2">
                        </div>
                        <div class="sm:col-span-6">
                            <label class="field-label">{{ __('Township / Project') }}</label>
                            <input name="items[{{ $i }}][project]" value="{{ $t['project'] }}" required class="field !py-2">
                        </div>
                        <div class="sm:col-span-1 flex items-end justify-end">
                            <button type="button" onclick="this.closest('.cms-row').remove()" class="rounded-lg border border-red-200 bg-white px-2.5 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">{{ __('Remove') }}</button>
                        </div>
                        <div class="sm:col-span-12">
                            <label class="field-label">{{ __('Quote') }}</label>
                            <textarea name="items[{{ $i }}][quote]" rows="2" required class="field">{{ $t['quote'] }}</textarea>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-end border-t border-paper-200 pt-4">
                <button type="submit" class="btn-navy btn-sm">{{ __('Save Testimonials') }}</button>
            </div>
        </form>
    </section>

    {{-- 3. CAREER OPENINGS --}}
    <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-paper-200 pb-4">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Recruitment') }}</div>
                <h2 class="font-serif text-xl font-bold text-ink">{{ __('Career Openings') }}</h2>
            </div>
            <div class="flex items-center gap-2">
                @if(in_array('careers', $overridden, true))
                    <form action="{{ route('admin.cms.reset', 'careers') }}" method="POST" onsubmit="return confirm('{{ __('Reset career openings to default?') }}')">
                        @csrf
                        <button class="btn btn-sm border border-paper-300 text-xs text-zinc-600 hover:border-ink">{{ __('Reset') }}</button>
                    </form>
                @endif
                <button type="button" data-add-row="careersList" data-template="careerTpl" class="btn-brass btn-sm">+ {{ __('Add Role') }}</button>
            </div>
        </div>

        <form action="{{ route('admin.cms.careers.update') }}" method="POST" class="mt-5 space-y-4">
            @csrf @method('PUT')
            <div id="careersList" class="space-y-3">
                @foreach($careers as $i => $job)
                    <div class="cms-row grid gap-3 rounded-lg border border-paper-200 bg-paper-100/50 p-4 sm:grid-cols-12">
                        <div class="sm:col-span-4">
                            <label class="field-label">{{ __('Role Title') }}</label>
                            <input name="items[{{ $i }}][title]" value="{{ $job['title'] }}" required class="field !py-2">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="field-label">{{ __('Department') }}</label>
                            <input name="items[{{ $i }}][team]" value="{{ $job['team'] }}" required class="field !py-2">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="field-label">{{ __('Type') }}</label>
                            <input name="items[{{ $i }}][type]" value="{{ $job['type'] }}" required class="field !py-2">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="field-label">{{ __('Location') }}</label>
                            <input name="items[{{ $i }}][location]" value="{{ $job['location'] }}" required class="field !py-2">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="field-label">{{ __('Experience') }}</label>
                            <input name="items[{{ $i }}][experience]" value="{{ $job['experience'] }}" required class="field !py-2">
                        </div>
                        <div class="sm:col-span-1 flex items-end justify-end">
                            <button type="button" onclick="this.closest('.cms-row').remove()" class="rounded-lg border border-red-200 bg-white px-2.5 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">{{ __('Remove') }}</button>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-end border-t border-paper-200 pt-4">
                <button type="submit" class="btn-navy btn-sm">{{ __('Save Career Openings') }}</button>
            </div>
        </form>
    </section>

</div>

<template id="offerTpl">
    <div class="cms-row grid gap-3 rounded-lg border border-paper-200 bg-paper-100/50 p-4 sm:grid-cols-12">
        <div class="sm:col-span-4"><label class="field-label">{{ __('Offer Title') }}</label><input name="items[__IDX__][title]" required class="field !py-2"></div>
        <div class="sm:col-span-4"><label class="field-label">{{ __('Linked Project') }}</label><select name="items[__IDX__][project]" class="field !py-2">@foreach($projects as $p)<option value="{{ $p->slug }}">{{ $p->name }}</option>@endforeach</select></div>
        <div class="sm:col-span-3"><label class="field-label">{{ __('Validity Label') }}</label><input name="items[__IDX__][until]" value="Limited period" required class="field !py-2"></div>
        <div class="sm:col-span-1 flex items-end justify-end"><button type="button" onclick="this.closest('.cms-row').remove()" class="rounded-lg border border-red-200 bg-white px-2.5 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">{{ __('Remove') }}</button></div>
        <div class="sm:col-span-12"><label class="field-label">{{ __('Offer Description') }}</label><textarea name="items[__IDX__][text]" rows="2" required class="field"></textarea></div>
    </div>
</template>

<template id="testimonialTpl">
    <div class="cms-row grid gap-3 rounded-lg border border-paper-200 bg-paper-100/50 p-4 sm:grid-cols-12">
        <div class="sm:col-span-5"><label class="field-label">{{ __('Buyer Name') }}</label><input name="items[__IDX__][name]" required class="field !py-2"></div>
        <div class="sm:col-span-6"><label class="field-label">{{ __('Township / Project') }}</label><input name="items[__IDX__][project]" required class="field !py-2"></div>
        <div class="sm:col-span-1 flex items-end justify-end"><button type="button" onclick="this.closest('.cms-row').remove()" class="rounded-lg border border-red-200 bg-white px-2.5 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">{{ __('Remove') }}</button></div>
        <div class="sm:col-span-12"><label class="field-label">{{ __('Quote') }}</label><textarea name="items[__IDX__][quote]" rows="2" required class="field"></textarea></div>
    </div>
</template>

<template id="careerTpl">
    <div class="cms-row grid gap-3 rounded-lg border border-paper-200 bg-paper-100/50 p-4 sm:grid-cols-12">
        <div class="sm:col-span-4"><label class="field-label">{{ __('Role Title') }}</label><input name="items[__IDX__][title]" required class="field !py-2"></div>
        <div class="sm:col-span-2"><label class="field-label">{{ __('Department') }}</label><input name="items[__IDX__][team]" value="Sales" required class="field !py-2"></div>
        <div class="sm:col-span-2"><label class="field-label">{{ __('Type') }}</label><input name="items[__IDX__][type]" value="Full time" required class="field !py-2"></div>
        <div class="sm:col-span-2"><label class="field-label">{{ __('Location') }}</label><input name="items[__IDX__][location]" value="Jaipur" required class="field !py-2"></div>
        <div class="sm:col-span-1"><label class="field-label">{{ __('Experience') }}</label><input name="items[__IDX__][experience]" value="2-4 yrs" required class="field !py-2"></div>
        <div class="sm:col-span-1 flex items-end justify-end"><button type="button" onclick="this.closest('.cms-row').remove()" class="rounded-lg border border-red-200 bg-white px-2.5 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">{{ __('Remove') }}</button></div>
    </div>
</template>

@push('scripts')
<script>
document.querySelectorAll('[data-add-row]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const list = document.getElementById(btn.dataset.addRow);
        const tpl = document.getElementById(btn.dataset.template);
        if (!list || !tpl) return;
        const idx = Date.now() + Math.floor(Math.random() * 1000);
        const wrapper = document.createElement('div');
        wrapper.innerHTML = tpl.innerHTML.replaceAll('__IDX__', String(idx));
        list.appendChild(wrapper.firstElementChild);
    });
});
</script>
@endpush
@endsection
