{{-- Villa lane: two rows of villa façades facing each other across a tree-lined boulevard. --}}
@php
    $sorted = $blockUnits->sortBy('unit_number', SORT_NATURAL)->values();
    $rows = $sorted->split(2)->filter(fn ($r) => $r->isNotEmpty())->values();
    $per = max(1, $rows->map->count()->max());
    $road = \Illuminate\Support\Str::after($block, ' · ') ?: $block;
    $bhk = fn ($u) => $u->bedrooms ? $u->bedrooms . ' BHK' : \Illuminate\Support\Str::before((string) $u->configuration, ' Luxury');
@endphp
<div class="mt-6 overflow-x-auto pb-2">
    <div style="min-width: {{ $per * 6 }}rem">
        @foreach($rows as $r => $row)
            @if($r === 1)
                {{-- Boulevard --}}
                <div class="relative my-3 flex h-14 items-center justify-center bg-navy-900/80" aria-hidden="true">
                    <div class="absolute inset-x-0 top-0 flex justify-around">@for($t = 0; $t < $per; $t++)<span class="-mt-1.5 h-3 w-3 rounded-full bg-status-available/60"></span>@endfor</div>
                    <div class="absolute inset-x-4 top-1/2 border-t-2 border-dashed border-paper/20"></div>
                    <span class="relative bg-navy-900 px-3 font-mono text-[10px] uppercase tracking-[0.3em] text-paper/50">{{ $road }}</span>
                    <div class="absolute inset-x-0 bottom-0 flex justify-around">@for($t = 0; $t < $per; $t++)<span class="-mb-1.5 h-3 w-3 rounded-full bg-status-available/60"></span>@endfor</div>
                </div>
            @endif
            <div class="grid gap-2" style="grid-template-columns: repeat({{ $per }}, minmax(0, 1fr))">
                @foreach($row as $unit)
                    <button type="button"
                        class="group flex flex-col items-center rounded-xl border px-1.5 pb-2 pt-2 {{ $r === 1 ? 'flex-col-reverse' : '' }} {{ $btn }} {{ $tone[$unit->status] ?? $tone['sold'] }}"
                        aria-pressed="{{ $first && $unit->id === $first->id ? 'true' : 'false' }}"
                        aria-label="{{ $unit->unit_number }}, {{ $unit->configuration }} — {{ $unit->status_label }}, {{ $unit->price_formatted }}"
                        data-unit="{{ $payload($unit) }}">
                        <svg viewBox="0 0 100 92" class="w-full max-w-[5.5rem] transition group-hover:-translate-y-0.5 {{ $r === 1 ? 'mt-1' : 'mb-1' }}" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true">
                            {{-- chhatri --}}
                            <path d="M38 20a12 12 0 0 1 24 0" /><path d="M40 20v-1M60 20v-1M50 8V5" />
                            {{-- parapet + upper storey --}}
                            <rect x="12" y="20" width="76" height="6" fill="currentColor" fill-opacity=".25" />
                            <rect x="16" y="26" width="68" height="26" fill="currentColor" fill-opacity=".12" />
                            <path d="M26 46V38a6 6 0 0 1 12 0v8zM62 46V38a6 6 0 0 1 12 0v8z" fill="currentColor" fill-opacity=".35" />
                            <path d="M44 34h12v12H44z" fill="currentColor" fill-opacity=".2" />
                            {{-- balcony slab --}}
                            <path d="M10 52h80" stroke-width="2.4" />
                            {{-- ground storey --}}
                            <rect x="16" y="52" width="68" height="28" fill="currentColor" fill-opacity=".08" />
                            <path d="M43 80V66a7 7 0 0 1 14 0v14" fill="currentColor" fill-opacity=".4" />
                            <path d="M22 60h14v10H22zM64 60h14v10H64z" fill="currentColor" fill-opacity=".25" />
                            {{-- garden plinth --}}
                            <path d="M4 80h92" />
                            <circle cx="9" cy="75" r="5" fill="currentColor" fill-opacity=".3" stroke="none" />
                            <circle cx="91" cy="75" r="5" fill="currentColor" fill-opacity=".3" stroke="none" />
                            <path d="M46 80l-6 10M54 80l6 10" opacity=".4" />
                        </svg>
                        <span class="text-center">
                            <span class="block font-mono text-[11px] font-medium">{{ $unit->unit_number }}</span>
                            <span class="block font-mono text-[9px] opacity-70">{{ $bhk($unit) }} · {{ $sqyd($unit) }} {{ __('sq yd') }}</span>
                        </span>
                    </button>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
