{{-- Plot layout plan: parcels along both sides of an internal road, widths in proportion to plot area. --}}
@php
    $sorted = $blockUnits->sortBy('unit_number', SORT_NATURAL)->values();
    $rows = $sorted->split(2)->filter(fn ($r) => $r->isNotEmpty())->values();
    $per = max(1, $rows->map->count()->max());
    $road = \Illuminate\Support\Str::after($block, ' · ') ?: $block;
    $short = fn ($u) => preg_replace('/^(plot\s*)/i', '', (string) $u->unit_number);
@endphp
<div class="mt-6 overflow-x-auto pb-2">
    <div class="relative rounded-xl border border-paper/15 p-3" style="min-width: {{ $per * 5 + 5 }}rem">
        {{-- North arrow --}}
        <svg viewBox="0 0 20 28" class="absolute -top-3 right-3 h-7 w-5 text-brass/80" aria-hidden="true"><path d="M10 2l6 16-6-4-6 4z" fill="currentColor" /><text x="10" y="27" text-anchor="middle" font-size="7" font-family="JetBrains Mono, monospace" fill="currentColor">N</text></svg>

        <div class="flex gap-3">
            <div class="min-w-0 flex-1">
                @foreach($rows as $r => $row)
                    @if($r === 1)
                        <div class="relative my-2 flex h-10 items-center justify-center bg-navy-900/80" aria-hidden="true">
                            <div class="absolute inset-x-3 top-1/2 border-t border-dashed border-paper/25"></div>
                            <span class="relative bg-navy-900 px-3 font-mono text-[10px] uppercase tracking-[0.3em] text-paper/50">{{ $road }}</span>
                        </div>
                    @endif
                    <div class="flex h-24 gap-1">
                        @foreach($row as $unit)
                            <button type="button"
                                style="flex: {{ max(1, (float) $unit->area_sqyd) }} 1 0%"
                                class="relative flex min-w-0 flex-col items-center justify-center rounded-sm border text-center {{ $btn }} {{ $tone[$unit->status] ?? $tone['sold'] }} {{ $unit->status === 'sold' ? 'bg-[repeating-linear-gradient(135deg,rgba(246,241,231,.07)_0_3px,transparent_3px_9px)]' : '' }}"
                                aria-pressed="{{ $first && $unit->id === $first->id ? 'true' : 'false' }}"
                                aria-label="{{ $unit->unit_number }}, {{ $sqyd($unit) }} {{ __('sq yd') }}, {{ $unit->facing }} — {{ $unit->status_label }}, {{ $unit->price_formatted }}"
                                data-unit="{{ $payload($unit) }}">
                                <span class="font-mono text-[9px] uppercase opacity-60">{{ __('Plot') }}</span>
                                <span class="font-serif text-xl leading-none">{{ $short($unit) }}</span>
                                <span class="mt-1 font-mono text-[9px] opacity-75">{{ $sqyd($unit) }} {{ __('sq yd') }}</span>
                                {{-- frontage edge, on the road side --}}
                                <span class="absolute inset-x-1 {{ $r === 0 ? 'bottom-0.5' : 'top-0.5' }} h-0.5 bg-current opacity-40" aria-hidden="true"></span>
                            </button>
                        @endforeach
                    </div>
                @endforeach
            </div>
            {{-- Open green / park strip --}}
            <div class="flex w-14 flex-none items-center justify-center rounded-sm border border-status-available/30 bg-status-available/10 bg-[radial-gradient(circle,rgba(63,143,107,.45)_2px,transparent_3px)] bg-[length:12px_12px]" aria-hidden="true">
                <span class="-rotate-90 whitespace-nowrap font-mono text-[10px] uppercase tracking-[0.3em] text-status-available">{{ __('Park') }}</span>
            </div>
        </div>
    </div>
</div>
