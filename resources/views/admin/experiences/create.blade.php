@extends('layouts.admin')

@section('title', 'Add New Experience')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-on-surface">Add New Experience</h2>
            <p class="text-sm text-secondary">Record a new role, job, internship, or organizational experience.</p>
        </div>
        <a href="{{ route('admin.experiences.index') }}" class="text-xs font-semibold text-secondary hover:text-primary transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            Back to List
        </a>
    </div>

    <form action="{{ route('admin.experiences.store') }}" method="POST" enctype="multipart/form-data" 
          class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 md:p-8 space-y-5 shadow-2xs">
        @csrf

        {{-- Position & Organization --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="position" class="block text-xs font-semibold text-on-surface mb-1">Position / Role <span class="text-error">*</span></label>
                <input type="text" id="position" name="position" value="{{ old('position') }}" required
                       placeholder="e.g. Senior Frontend Developer"
                       class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
            </div>

            <div>
                <label for="organization" class="block text-xs font-semibold text-on-surface mb-1">Organization / Company <span class="text-error">*</span></label>
                <input type="text" id="organization" name="organization" value="{{ old('organization') }}" required
                       placeholder="e.g. TechFront Solutions"
                       class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
            </div>
        </div>

        {{-- Period --}}
        <div>
            <label for="period" class="block text-xs font-semibold text-on-surface mb-1">Period / Duration</label>
            <input type="text" id="period" name="period" value="{{ old('period') }}"
                   placeholder="e.g. 2024 - Present or Jan 2022 - Dec 2023"
                   class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
        </div>

        {{-- Description --}}
        <div>
            <label for="description" class="block text-xs font-semibold text-on-surface mb-1">Key Responsibilities & Achievements <span class="text-error">*</span></label>
            <textarea id="description" name="description" rows="4" required
                      placeholder="Detailed responsibilities, leadership roles, and technologies used in this position..."
                      class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none leading-relaxed">{{ old('description') }}</textarea>
        </div>

        {{-- Photo / Logo Upload --}}
        <div>
            <label for="photo" class="block text-xs font-semibold text-on-surface mb-1">Company / Organization Logo</label>
            <input type="file" id="photo" name="photo" accept="image/*"
                   class="w-full text-xs text-secondary file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary cursor-pointer">
            <span class="text-[11px] text-outline mt-1 block">Square ratio recommended (1:1), JPG, PNG, WebP up to 2MB</span>
        </div>

        {{-- Sort Order & Active Status --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-outline-variant items-center">
            <div>
                <label for="sort_order" class="block text-xs font-semibold text-on-surface mb-1">Sort Order (Lower appears first)</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}"
                       class="w-32 bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
            </div>

            <div class="flex items-center pt-5">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary bg-surface cursor-pointer">
                <label for="is_active" class="ml-2 block text-xs font-semibold text-on-surface cursor-pointer">
                    Active (Visible on public timeline)
                </label>
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex justify-end gap-3 pt-4 border-t border-outline-variant">
            <a href="{{ route('admin.experiences.index') }}" class="px-4 py-2.5 rounded-lg border border-outline-variant text-secondary text-sm font-semibold hover:bg-surface-container-low transition-colors">
                Cancel
            </a>
            <button type="submit" class="bg-primary hover:bg-primary-container text-on-primary font-semibold px-6 py-2.5 rounded-lg text-sm transition-colors shadow-xs cursor-pointer">
                Save Experience
            </button>
        </div>
    </form>
</div>
@endsection
