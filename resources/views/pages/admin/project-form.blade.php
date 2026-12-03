@extends('pages.admin.shell')

@php $editing = $project->exists; @endphp

@section('title', 'Admin · ' . ($editing ? 'Edit ' . $project->name : 'New project') . ' | Kedia Builders')
@section('admin_title', $editing ? __('Edit project') . ' · ' . $project->name : __('New project'))
@section('admin_actions')
    @if($editing)
        <a href="{{ route('projects.show', $project->slug) }}" target="_blank" class="btn-ghost btn-sm">{{ __('View on site') }}</a>
    @endif
@endsection

@section('admin')
<form action="{{ $editing ? route('admin.projects.update', $project->id) : route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-12">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="grid gap-5 rounded-xl border border-paper-300 bg-white p-6 shadow-sm sm:grid-cols-2 lg:col-span-8">
        @foreach([
            ['name', __('Name'), 'text', true],
            ['type', __('Type (e.g. Villas & Plots)'), 'text', true],
            ['location', __('Location'), 'text', true],
            ['rera_number', __('RERA number'), 'text', false],
            ['starting_price', __('Starting price (INR)'), 'number', false],
            ['price_label', __('Fallback price label'), 'text', false],
            ['possession_label', __('Possession'), 'text', false],
            ['sales_phone', __('Project sales phone'), 'text', false],
            ['latitude', __('Latitude'), 'number', false],
            ['longitude', __('Longitude'), 'number', false],
        ] as [$name, $label, $type, $required])
            <div>
                <label for="pf_{{ $name }}" class="field-label">{{ $label }}{{ $required ? ' *' : '' }}</label>
                <input id="pf_{{ $name }}" name="{{ $name }}" type="{{ $type }}" @if($type === 'number') step="any" @endif @if($required) required @endif value="{{ old($name, $project->$name) }}" class="field">
            </div>
        @endforeach

        <div>
            <label for="pf_class" class="field-label">{{ __('Property type') }} *</label>
            <select id="pf_class" name="classification" class="field">@foreach(['Residential', 'Commercial', 'Single-Family', 'Township'] as $c)<option @selected(old('classification', $project->classification) === $c)>{{ $c }}</option>@endforeach</select>
        </div>

        <div>
            <label for="pf_status" class="field-label">{{ __('Status') }} *</label>
            <select id="pf_status" name="status" class="field"><option value="ongoing" @selected(old('status', $project->status) === 'ongoing')>{{ __('Ongoing') }}</option><option value="completed" @selected(old('status', $project->status) === 'completed')>{{ __('Completed') }}</option></select>
        </div>

        <div class="sm:col-span-2">
            <label for="pf_address" class="field-label">{{ __('Address') }}</label>
            <input id="pf_address" name="address" value="{{ old('address', $project->address) }}" class="field">
        </div>

        <div class="sm:col-span-2">
            <label for="pf_desc" class="field-label">{{ __('Description') }}</label>
            <textarea id="pf_desc" name="description" rows="5" class="field">{{ old('description', $project->description) }}</textarea>
        </div>
    </div>

    <div class="space-y-4 lg:col-span-4">
        <div class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm space-y-4">
            <div>
                <div class="field-label">{{ __('Cover image') }}</div>
                @if($editing && $project->hero_image)
                    <img src="{{ $project->hero_image }}" alt="{{ $project->name }}" class="mb-3 aspect-[16/10] w-full rounded-lg border border-paper-200 object-cover">
                @endif
                <label for="pf_cover_upload" class="block text-xs font-medium text-zinc-600 mb-1">{{ __('Upload new cover image (JPG, PNG, WEBP)') }}</label>
                <input id="pf_cover_upload" name="cover_upload" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs text-zinc-600 file:mr-3 file:rounded-md file:border file:border-paper-300 file:bg-paper-100 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-ink hover:file:bg-paper-200">
            </div>
            <div>
                <label for="pf_cover_path" class="field-label">{{ __('Or cover image path / URL') }}</label>
                <input id="pf_cover_path" name="cover_image" value="{{ old('cover_image', $project->cover_image) }}" placeholder="/uploads/projects/... or img/2025/04/..." class="field font-mono text-xs">
            </div>
            <div>
                <label for="pf_brochure_upload" class="field-label">{{ __('Upload Brochure (PDF)') }}</label>
                <input id="pf_brochure_upload" name="brochure_upload" type="file" accept=".pdf" class="w-full text-xs text-zinc-600 file:mr-3 file:rounded-md file:border file:border-paper-300 file:bg-paper-100 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-ink hover:file:bg-paper-200">
                <input id="pf_brochure_path" name="brochure_path" value="{{ old('brochure_path', $project->brochure_path) }}" placeholder="/uploads/brochures/...pdf" class="field mt-2 font-mono text-xs">
            </div>
            <div>
                <label for="pf_sort" class="field-label">{{ __('Display order') }}</label>
                <input id="pf_sort" name="sort_order" type="number" min="0" value="{{ old('sort_order', $project->sort_order ?? 10) }}" class="field">
            </div>
        </div>

        <div class="rounded-xl border border-paper-300 bg-white p-6 shadow-sm">
            <label for="pf_amen" class="field-label">{{ __('Amenities (one per line)') }}</label>
            <textarea id="pf_amen" name="amenities_text" rows="8" class="field">{{ old('amenities_text', implode("\n", $project->amenities ?? [])) }}</textarea>
        </div>

        <button class="btn-navy w-full">{{ $editing ? __('Save changes') : __('Create project') }}</button>
        <a href="{{ route('admin.projects') }}" class="btn-ghost w-full">{{ __('Cancel') }}</a>
    </div>
</form>

@if($editing)
    <div class="mt-6 flex items-center justify-between rounded-xl border border-red-200 bg-white p-5">
        <div>
            <div class="text-sm font-semibold text-red-700">{{ __('Delete project') }}</div>
            <p class="text-xs text-zinc-500">{{ __('Projects can be removed only after all their units have been removed.') }}</p>
        </div>
        <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('{{ __('Delete project') }} {{ $project->name }}?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-sm border border-red-300 bg-red-50 text-red-700 hover:bg-red-100">{{ __('Delete project') }}</button>
        </form>
    </div>
@endif
@endsection
