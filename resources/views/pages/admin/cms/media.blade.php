@extends('pages.admin.shell')

@section('title', 'Admin · CMS Media & Gallery | Kedia Builders')
@section('admin_title', __('Website CMS · Media Library & Gallery'))
@section('admin_actions')
    <a href="{{ route('gallery') }}" target="_blank" class="btn-ghost btn-sm">{{ __('View Public Gallery') }}</a>
@endsection

@section('admin_subnav')
    @include('pages.admin.cms._tabs', ['currentTabKey' => $activeTab])
@endsection

@section('admin')

@if($activeTab === 'library')
    <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm">
        <div class="border-b border-paper-200 pb-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Media Uploader') }}</div>
            <h2 class="font-serif text-xl font-bold text-ink">{{ __('Upload Images to Media Library') }}</h2>
            <p class="text-xs text-zinc-500 mt-1">{{ __('Supports JPG, PNG, and WEBP up to 5 MB. Uploaded files are stored directly in /uploads/cms/.') }}</p>
        </div>

        <form action="{{ route('admin.cms.media.upload') }}" method="POST" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-12 items-end">
            @csrf
            <div class="sm:col-span-4">
                <label for="cms_file" class="field-label">{{ __('Image File') }} *</label>
                <input id="cms_file" name="file" type="file" accept=".jpg,.jpeg,.png,.webp" required class="w-full text-xs text-zinc-600 file:mr-3 file:rounded-lg file:border file:border-paper-300 file:bg-paper-100 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-ink hover:file:bg-paper-200">
            </div>
            <div class="sm:col-span-3">
                <label for="cms_cap" class="field-label">{{ __('Caption (Optional)') }}</label>
                <input id="cms_cap" name="caption" placeholder="Township entrance..." class="field !py-2">
            </div>
            <div class="sm:col-span-2">
                <label for="cms_cat" class="field-label">{{ __('Category') }}</label>
                <select id="cms_cat" name="category" class="field !py-2">
                    <option value="Project">{{ __('Project') }}</option>
                    <option value="Event">{{ __('Event') }}</option>
                    <option value="Press Release">{{ __('Press Release') }}</option>
                    <option value="CSR">{{ __('CSR') }}</option>
                </select>
            </div>
            <div class="sm:col-span-3 flex flex-col gap-2">
                <label class="flex items-center gap-2 text-xs text-zinc-600">
                    <input type="checkbox" name="add_to_gallery" value="1" checked class="h-3.5 w-3.5 accent-navy">
                    {{ __('Also add to public Gallery') }}
                </label>
                <button type="submit" class="btn-brass btn-sm w-full">{{ __('Upload File') }}</button>
            </div>
        </form>

        @if(!empty($uploads))
            <div class="mt-6 border-t border-paper-200 pt-5">
                <div class="field-label">{{ __('Uploaded Assets') }} ({{ count($uploads) }})</div>
                <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($uploads as $file)
                        <div class="rounded-lg border border-paper-200 bg-paper-100/50 p-2.5 flex flex-col gap-2">
                            <img src="{{ asset(ltrim($file['url'], '/')) }}" alt="{{ $file['name'] }}" class="aspect-[16/10] w-full rounded object-cover">
                            <div class="truncate font-mono text-[11px] text-ink" title="{{ $file['url'] }}">{{ $file['url'] }}</div>
                            <div class="flex items-center justify-between gap-2 text-[11px] text-zinc-500">
                                <span>{{ $file['size'] }}</span>
                                <div class="flex items-center gap-2">
                                    <button type="button" onclick="navigator.clipboard && navigator.clipboard.writeText(@json($file['url'])); this.textContent='Copied';" class="font-semibold text-navy hover:underline">{{ __('Copy URL') }}</button>
                                    @if(str_starts_with($file['url'], '/uploads/cms/'))
                                        <form action="{{ route('admin.cms.media.delete') }}" method="POST" onsubmit="return confirm('{{ __('Delete this file from disk?') }}')">
                                            @csrf @method('DELETE')
                                            <input type="hidden" name="path" value="{{ $file['url'] }}">
                                            <button type="submit" class="font-semibold text-red-700 hover:underline">{{ __('Delete') }}</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <p class="mt-6 border-t border-paper-200 pt-5 text-xs text-zinc-500">{{ __('No custom CMS uploads yet. Upload an image above to add it to /uploads/cms/.') }}</p>
        @endif
    </section>

@else
    <section class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-paper-200 pb-4">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-brass-700">{{ __('Public Gallery Page') }}</div>
                <h2 class="font-serif text-xl font-bold text-ink">{{ __('Gallery Photos & Drone Flyovers') }}</h2>
            </div>
            <div class="flex items-center gap-2">
                @if(in_array('gallery', $overridden, true))
                    <form action="{{ route('admin.cms.reset', 'gallery') }}" method="POST" onsubmit="return confirm('{{ __('Reset gallery to default?') }}')">
                        @csrf
                        <button class="btn btn-sm border border-paper-300 text-xs text-zinc-600 hover:border-ink">{{ __('Reset') }}</button>
                    </form>
                @endif
                <button type="button" id="addGalleryRowBtn" class="btn-brass btn-sm">+ {{ __('Add Gallery Item') }}</button>
            </div>
        </div>

        <form action="{{ route('admin.cms.gallery.update') }}" method="POST" class="mt-5 space-y-4">
            @csrf @method('PUT')
            <div id="galleryList" class="space-y-3">
                @foreach($gallery as $i => $item)
                    <div class="cms-gallery-row grid gap-3 rounded-lg border border-paper-200 bg-paper-100/50 p-3.5 sm:grid-cols-12 items-end">
                        <div class="sm:col-span-2">
                            <label class="field-label">{{ __('Category') }}</label>
                            <select name="items[{{ $i }}][category]" class="field !py-2 text-xs">
                                @foreach(['Project', 'Event', 'Press Release', 'CSR'] as $cat)
                                    <option value="{{ $cat }}" @selected(($item['category'] ?? '') === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="field-label">{{ __('Type') }}</label>
                            <select name="items[{{ $i }}][type]" class="field !py-2 text-xs">
                                <option value="image" @selected(($item['type'] ?? 'image') !== 'video')>{{ __('Image') }}</option>
                                <option value="video" @selected(($item['type'] ?? '') === 'video')>{{ __('Video') }}</option>
                            </select>
                        </div>
                        <div class="sm:col-span-4">
                            <label class="field-label">{{ __('Media Path / URL') }}</label>
                            <input name="items[{{ $i }}][src]" value="{{ $item['src'] }}" required class="field !py-2 font-mono text-xs">
                            <input type="hidden" name="items[{{ $i }}][thumb]" value="{{ $item['thumb'] ?? $item['src'] }}">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="field-label">{{ __('Caption') }}</label>
                            <input name="items[{{ $i }}][caption]" value="{{ $item['caption'] }}" required class="field !py-2 text-xs">
                        </div>
                        <div class="sm:col-span-1 flex justify-end">
                            <button type="button" onclick="this.closest('.cms-gallery-row').remove()" class="rounded-lg border border-red-200 bg-white px-2.5 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">{{ __('Remove') }}</button>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-end border-t border-paper-200 pt-4">
                <button type="submit" class="btn-navy btn-sm">{{ __('Save Gallery Items') }}</button>
            </div>
        </form>
    </section>
@endif

<template id="galleryRowTpl">
    <div class="cms-gallery-row grid gap-3 rounded-lg border border-paper-200 bg-paper-100/50 p-3.5 sm:grid-cols-12 items-end">
        <div class="sm:col-span-2"><label class="field-label">{{ __('Category') }}</label><select name="items[__IDX__][category]" class="field !py-2 text-xs"><option>Project</option><option>Event</option><option>Press Release</option><option>CSR</option></select></div>
        <div class="sm:col-span-2"><label class="field-label">{{ __('Type') }}</label><select name="items[__IDX__][type]" class="field !py-2 text-xs"><option value="image">{{ __('Image') }}</option><option value="video">{{ __('Video') }}</option></select></div>
        <div class="sm:col-span-4"><label class="field-label">{{ __('Media Path / URL') }}</label><input name="items[__IDX__][src]" placeholder="/uploads/cms/photo.webp" required class="field !py-2 font-mono text-xs"><input type="hidden" name="items[__IDX__][thumb]" value=""></div>
        <div class="sm:col-span-3"><label class="field-label">{{ __('Caption') }}</label><input name="items[__IDX__][caption]" required class="field !py-2 text-xs"></div>
        <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.cms-gallery-row').remove()" class="rounded-lg border border-red-200 bg-white px-2.5 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">{{ __('Remove') }}</button></div>
    </div>
</template>

@push('scripts')
<script>
document.getElementById('addGalleryRowBtn')?.addEventListener('click', () => {
    const list = document.getElementById('galleryList');
    const tpl = document.getElementById('galleryRowTpl');
    if (!list || !tpl) return;
    const idx = Date.now() + Math.floor(Math.random() * 1000);
    const wrap = document.createElement('div');
    wrap.innerHTML = tpl.innerHTML.replaceAll('__IDX__', String(idx));
    list.prepend(wrap.firstElementChild);
});
</script>
@endpush
@endsection
