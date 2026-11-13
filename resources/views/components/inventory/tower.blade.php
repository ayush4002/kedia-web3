{{-- Apartment tower elevation inside its society: floors stacked top-down, each flat a lit window bay. --}}
@php
    $floorNo = fn ($u) => (int) preg_replace('/\D+/', '', (string) $u->floor_level);
    $floors = $blockUnits->sortBy('unit_number', SORT_NATURAL)->groupBy($floorNo)->sortKeysDesc();
    $cols = max(2, $floors->map->count()->max());
    $top = $floors->keys()->first();
    $bhk = fn ($u) => $u->bedrooms ? $u->bedrooms . ' BHK' : \Illuminate\Support\Str::of($u->configuration)->before(' ')->append(' ', __('Flat'));
@endphp
<div class="relative mt-6 overflow-x-auto pb-2">
    <div class="relative mx-auto min-w-[20rem] max-w-xl px-4 sm:px-12">
        {{-- Neighbouring towers of the society (decorative silhouettes) --}}
        <div class="pointer-events-none absolute bottom-24 left-0 hidden h-[62%] w-10 rounded-t-md border border-b-0 border-paper/10 bg-[repeating-linear-gradient(180deg,rgba(246,241,231,.06)_0_6px,transparent_6px_18px)] sm:block" aria-hidden="true"></div>
        <div class="pointer-events-none absolute bottom-24 right-0 hidden h-[48%] w-10 rounded-t-md border border-b-0 border-paper/10 bg-[repeating-linear-gradient(180deg,rgba(246,241,231,.06)_0_6px,transparent_6px_18px)] sm:block" aria-hidden="true"></div>

        {{-- Rooftop: parapet with chhatris and the tower name --}}
        <svg viewBox="0 0 400 54" class="block w-full text-paper/30" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M14 54V40h372v14" />
            <path d="M60 40V30a14 14 0 0 1 28 0v10M312 40V30a14 14 0 0 1 28 0v10" />
            <path d="M74 16v-6M326 16v-6" />
            <rect x="170" y="18" width="60" height="22" rx="2" />
            <path d="M178 26h44M178 32h44" opacity=".6" />
        </svg>
        <div class="mx-[3.5%] -mt-px rounded-t-sm border-2 border-b-0 border-paper/25 bg-navy-600/50 px-2 pt-2 sm:px-3">
            <div class="mb-2 text-center font-mono text-[10px] uppercase tracking-[0.3em] text-brass/80">{{ \Illuminate\Support\Str::before($block, ' · ') }}</div>
            @foreach($floors as $floor => $flats)
                <div class="flex items-stretch gap-2 border-t border-paper/10 py-1.5">
                    <span class="flex w-9 flex-none flex-col justify-center font-mono text-[10px] leading-tight text-paper/45">
                        <span>{{ __('Floor') }}</span><span class="text-paper/80">{{ $floor ?: 'G' }}</span>
                    </span>
                    <div class="grid flex-1 gap-1.5" style="grid-template-columns: repeat({{ $cols }}, minmax(0, 1fr))">
                        @foreach($flats as $unit)
                            <button type="button"
                                class="group relative rounded-md border px-1 pb-2 pt-1.5 text-center {{ $btn }} {{ $tone[$unit->status] ?? $tone['sold'] }}"
                                aria-pressed="{{ $first && $unit->id === $first->id ? 'true' : 'false' }}"
                                aria-label="{{ $unit->unit_number }}, {{ $unit->floor_level }}, {{ $unit->configuration }} — {{ $unit->status_label }}, {{ $unit->price_formatted }}"
                                data-unit="{{ $payload($unit) }}">
                                <span class="mx-auto grid h-4 w-12 max-w-full grid-cols-3 gap-px" aria-hidden="true">
                                    <span class="rounded-[1px] bg-current opacity-50"></span><span class="rounded-[1px] bg-current opacity-30"></span><span class="rounded-[1px] bg-current opacity-50"></span>
                                </span>
                                <span class="mt-1 block font-mono text-[11px] font-medium">{{ $unit->unit_number }}</span>
                                <span class="block font-mono text-[9px] opacity-70">{{ $bhk($unit) }}</span>
                                <span class="absolute inset-x-1.5 bottom-1 h-px bg-current opacity-40" aria-hidden="true"></span>
                            </button>
                        @endforeach
                        @for($i = $flats->count(); $i < $cols; $i++)
                            <span class="rounded-md border border-dashed border-paper/10" aria-hidden="true"></span>
                        @endfor
                    </div>
                </div>
            @endforeach

            {{-- Podium: lobby + stilt parking --}}
            <div class="flex items-end gap-2 border-t-2 border-paper/25 pt-2" aria-hidden="true">
                <span class="w-9 flex-none font-mono text-[10px] leading-tight text-paper/45">G</span>
                <div class="grid flex-1 grid-cols-[1fr_auto_1fr] items-end gap-2">
                    <div class="h-8 rounded-t-sm bg-[repeating-linear-gradient(90deg,rgba(246,241,231,.12)_0_2px,transparent_2px_14px)]"></div>
                    <div class="flex h-11 w-16 items-end justify-center rounded-t-full border-2 border-b-0 border-brass/60 font-mono text-[8px] uppercase tracking-wider text-brass/80">{{ __('Lobby') }}</div>
                    <div class="h-8 rounded-t-sm bg-[repeating-linear-gradient(90deg,rgba(246,241,231,.12)_0_2px,transparent_2px_14px)]"></div>
                </div>
            </div>
        </div>

        {{-- Society grounds: lawns, trees, pool, clubhouse, gate --}}
        <svg viewBox="0 0 400 70" class="block w-full" aria-hidden="true">
            <rect x="0" y="0" width="400" height="10" fill="#3F8F6B" opacity=".25" />
            <g fill="#3F8F6B" opacity=".55">
                <circle cx="22" cy="6" r="9" /><circle cx="44" cy="4" r="7" /><circle cx="356" cy="5" r="8" /><circle cx="380" cy="6" r="9" />
            </g>
            <rect x="0" y="16" width="400" height="22" fill="#0A0F17" opacity=".7" />
            <path d="M8 27h384" stroke="#F6F1E7" stroke-opacity=".25" stroke-dasharray="8 8" />
            <rect x="40" y="46" width="70" height="16" rx="8" fill="#4A6FB0" opacity=".35" />
            <rect x="140" y="44" width="80" height="20" rx="2" fill="none" stroke="#F6F1E7" stroke-opacity=".3" />
            <path d="M140 44l40-8 40 8" fill="none" stroke="#F6F1E7" stroke-opacity=".3" />
            <path d="M300 64V46a14 14 0 0 1 28 0v18" fill="none" stroke="#C8A24B" stroke-opacity=".7" stroke-width="1.5" />
            <g font-family="JetBrains Mono, monospace" font-size="7" fill="#F6F1E7" fill-opacity=".45" letter-spacing="1">
                <text x="75" y="57" text-anchor="middle">{{ mb_strtoupper(__('Pool')) }}</text>
                <text x="180" y="57" text-anchor="middle">{{ mb_strtoupper(__('Clubhouse')) }}</text>
                <text x="314" y="60" text-anchor="middle" fill="#C8A24B" fill-opacity=".8">{{ mb_strtoupper(__('Gate')) }}</text>
            </g>
        </svg>
        <div class="mt-1 text-center font-mono text-[10px] uppercase tracking-wider text-paper/40">{{ __('Society grounds and amenities') }}</div>
    </div>
</div>
