{{--
    Interactive inventory. Every REAL unit of a project is drawn as part of an
    illustrative site view chosen from the unit type:
      - apartments → a tower elevation inside its society (floors × flats)
      - villas     → a lane of villa façades facing each other across a boulevard
      - plots      → a layout plan with parcels sized by plot area
    Each unit is a <button data-unit> coloured by status; clicking one fills the panel.
--}}
@props(['project', 'units'])
@php
    $type = strtolower((string) ($units->first()->unit_type ?? $project->type));
    $kind = match (true) {
        str_contains($type, 'apart') || str_contains($type, 'flat') => 'tower',
        str_contains($type, 'villa') || str_contains($type, 'house') => 'villas',
        default => 'plots',
    };
    // Normalise block labels: a mis-encoded import can turn "·" into "??".
    $groups = $units->groupBy(fn ($u) => str_replace([' ?? ', ' ? '], ' · ', $u->tower_or_block ?: __('Phase 1')));
    $tone = [
        'available' => 'border-status-available/70 bg-status-available/20 text-paper hover:bg-status-available/40',
        'on_hold' => 'border-brass/70 bg-brass/20 text-paper hover:bg-brass/35',
        'sold' => 'border-paper/15 bg-paper/[0.04] text-paper/35',
    ];
    $first = $units->firstWhere('status', 'available') ?? $units->first();
    $sqyd = fn ($u) => rtrim(rtrim(number_format((float) $u->area_sqyd, 2), '0'), '.');
    $payload = fn ($u) => json_encode([
        'code' => $u->unit_code,
        'number' => $u->unit_number,
        'title' => $u->title,
        'status' => $u->status,
        'statusLabel' => $u->status_label,
        'area' => \App\Support\Format::inr($u->area_sqft) . ' ' . __('sq ft'),
        'plot' => $sqyd($u) . ' ' . __('sq yd'),
        'level' => __($u->floor_level ?: '—'),
        'facing' => $u->facing,
        'price' => $u->price_formatted,
        'url' => $u->url,
        'book' => route('booking.checkout', $u->id),
    ]);
    $btn = 'transition focus-visible:outline-brass aria-pressed:ring-2 aria-pressed:ring-brass aria-pressed:ring-offset-2 aria-pressed:ring-offset-navy';
    $shared = ['tone' => $tone, 'payload' => $payload, 'first' => $first, 'btn' => $btn, 'sqyd' => $sqyd];
@endphp
<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-[2rem] bg-navy text-paper']) }} data-inventory>
    <div class="grid lg:grid-cols-[minmax(0,1fr)_22rem]">
        <div class="relative min-w-0 p-6 sm:p-8">
            <div class="blueprint-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="relative">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="eyebrow">{{ __('Interactive inventory') }}</div>
                        <h3 class="mt-1 font-serif text-2xl">
                            @switch($kind)
                                @case('tower') {{ __('Pick your floor and flat') }} @break
                                @case('villas') {{ __('Pick your villa') }} @break
                                @default {{ __('Pick your plot') }}
                            @endswitch
                        </h3>
                    </div>
                    <ul class="flex flex-wrap gap-4 font-mono text-[11px] uppercase tracking-wider text-paper/70" aria-label="{{ __('Legend') }}">
                        <li class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-status-available" aria-hidden="true"></span>{{ __('Available') }} ({{ $units->where('status', 'available')->count() }})</li>
                        <li class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-brass" aria-hidden="true"></span>{{ __('On Hold') }} ({{ $units->where('status', 'on_hold')->count() }})</li>
                        <li class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-paper/30" aria-hidden="true"></span>{{ __('Sold') }} ({{ $units->where('status', 'sold')->count() }})</li>
                    </ul>
                </div>

                @foreach($groups as $block => $blockUnits)
                    <div class="mt-8">
                        <div class="label flex items-center gap-3 text-paper/50"><span class="h-px flex-1 bg-paper/10" aria-hidden="true"></span>{{ $block }}<span class="h-px flex-1 bg-paper/10" aria-hidden="true"></span></div>
                        @include('components.inventory.' . $kind, ['block' => $block, 'blockUnits' => $blockUnits] + $shared)
                    </div>
                @endforeach

                @if($units->isNotEmpty())
                    <p class="mt-6 font-mono text-[10px] uppercase tracking-wider text-paper/35">{{ __('Illustrative view, not to scale. Tap a unit to see its details.') }}</p>
                @endif
            </div>
        </div>

        {{-- Selected unit --}}
        <div class="border-t border-paper/10 bg-navy-700 p-6 sm:p-8 lg:border-l lg:border-t-0" aria-live="polite">
            @if($first)
                <div class="label text-brass">{{ __('Selected unit') }}</div>
                <div class="mt-2 flex items-start justify-between gap-3">
                    <h4 class="font-serif text-3xl" data-inv="number">{{ $first->unit_number }}</h4>
                    <span class="rounded-full border border-paper/20 px-2.5 py-1 font-mono text-[10px] uppercase tracking-wider" data-inv="statusLabel">{{ $first->status_label }}</span>
                </div>
                <p class="mt-1 text-sm text-paper/60" data-inv="title">{{ $first->title }}</p>
                <dl class="mt-6 space-y-3 border-y border-paper/10 py-5 text-sm">
                    <div class="flex justify-between gap-4"><dt class="label text-paper/50">{{ __('Unit code') }}</dt><dd class="font-mono" data-inv="code">{{ $first->unit_code }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="label text-paper/50">{{ __('Area') }}</dt><dd data-inv="area">{{ \App\Support\Format::inr($first->area_sqft) }} {{ __('sq ft') }}</dd></div>
                    @if($kind === 'tower')
                        <div class="flex justify-between gap-4"><dt class="label text-paper/50">{{ __('Floor') }}</dt><dd data-inv="level">{{ __($first->floor_level ?: '—') }}</dd></div>
                    @else
                        <div class="flex justify-between gap-4"><dt class="label text-paper/50">{{ __('Plot size') }}</dt><dd data-inv="plot">{{ $sqyd($first) }} {{ __('sq yd') }}</dd></div>
                    @endif
                    <div class="flex justify-between gap-4"><dt class="label text-paper/50">{{ __('Facing') }}</dt><dd data-inv="facing">{{ $first->facing }}</dd></div>
                </dl>
                <div class="mt-5">
                    <div class="label text-paper/50">{{ __('All-inclusive') }}</div>
                    <div class="font-serif text-4xl text-brass" data-inv="price">{{ $first->price_formatted }}</div>
                </div>
                <div class="mt-6 grid gap-2">
                    <a href="{{ route('booking.checkout', $first->id) }}" class="btn-brass {{ $first->status !== 'available' ? 'hidden' : '' }}" data-inv-book>{{ __('Book this unit') }}</a>
                    <a href="{{ $first->url }}" class="btn-ghost-light" data-inv-view>{{ __('View unit details') }}</a>
                    <button type="button" data-open="visitModal" class="btn-ghost-light">{{ __('Schedule a visit') }}</button>
                </div>
            @else
                <p class="text-sm text-paper/60">{{ __('Units for this project are not listed online yet. Book a visit and our team will share availability.') }}</p>
                <button type="button" data-open="visitModal" class="btn-brass mt-6">{{ __('Book a Visit') }}</button>
            @endif
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
document.addEventListener('click', function (e) {
    const cell = e.target.closest('[data-inventory] [data-unit]');
    if (!cell) return;
    const root = cell.closest('[data-inventory]');
    const unit = JSON.parse(cell.dataset.unit);
    root.querySelectorAll('[data-unit]').forEach((b) => b.setAttribute('aria-pressed', b === cell ? 'true' : 'false'));
    root.querySelectorAll('[data-inv]').forEach((n) => { n.textContent = unit[n.dataset.inv] ?? ''; });
    const book = root.querySelector('[data-inv-book]');
    const view = root.querySelector('[data-inv-view]');
    if (book) { book.href = unit.book; book.classList.toggle('hidden', unit.status !== 'available'); }
    if (view) view.href = unit.url;
});
</script>
@endpush
@endonce
