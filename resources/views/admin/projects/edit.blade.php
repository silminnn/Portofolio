@extends('layouts.admin')

@section('title', 'Edit Project: ' . $project->title)

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-on-surface">Edit Project</h2>
            <p class="text-sm text-secondary">Update project information, media, and visibility.</p>
        </div>
        <a href="{{ route('admin.projects.index') }}" class="text-xs font-semibold text-secondary hover:text-primary transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            Back to List
        </a>
    </div>

    <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" 
          class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 md:p-8 space-y-5 shadow-2xs">
        @csrf
        @method('PUT')

        {{-- Title --}}
        <div>
            <label for="title" class="block text-xs font-semibold text-on-surface mb-1">Project Title <span class="text-error">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" required
                   class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
        </div>

        {{-- Description --}}
        <div>
            <label for="description" class="block text-xs font-semibold text-on-surface mb-1">Description <span class="text-error">*</span></label>
            <textarea id="description" name="description" rows="4" required
                      class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none leading-relaxed">{{ old('description', $project->description) }}</textarea>
        </div>

        {{-- Technologies & Year --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label for="technologies" class="block text-xs font-semibold text-on-surface mb-1">
                    Technologies (comma separated)
                </label>
                <input type="text" id="technologies" name="technologies" value="{{ old('technologies', $project->technologies) }}"
                       class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
            </div>

            <div>
                <label for="year" class="block text-xs font-semibold text-on-surface mb-1">Year</label>
                <input type="number" id="year" name="year" value="{{ old('year', $project->year) }}" min="2000" max="2100"
                       class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
            </div>
        </div>

        {{-- GitHub URL --}}
        <div>
            <label for="github_url" class="block text-xs font-semibold text-on-surface mb-1">GitHub Repository URL</label>
            <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $project->github_url) }}"
                   class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
        </div>

        {{-- Image Upload & Current Image Preview --}}
        <div>
            <label for="image" class="block text-xs font-semibold text-on-surface mb-1">Project Thumbnail Image</label>
            @if($project->image)
                <div class="mb-3 w-48 h-28 rounded-lg overflow-hidden border border-outline-variant bg-surface-container-low relative">
                    <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
                </div>
            @endif
            <input type="file" id="image" name="image" accept="image/*"
                   class="w-full text-xs text-secondary file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary cursor-pointer">
            <span class="text-[11px] text-outline mt-1 block">Leave empty to keep existing image. JPG, PNG, WebP up to 2MB.</span>
        </div>

        {{-- Sort Order & Active Status --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-outline-variant items-center">
            <div>
                <label for="sort_order" class="block text-xs font-semibold text-on-surface mb-1">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $project->sort_order) }}"
                       class="w-32 bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
            </div>

            <div class="flex items-center pt-5">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $project->is_active) ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary bg-surface cursor-pointer">
                <label for="is_active" class="ml-2 block text-xs font-semibold text-on-surface cursor-pointer">
                    Active (Visible on public portfolio)
                </label>
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex justify-end gap-3 pt-4 border-t border-outline-variant">
            <a href="{{ route('admin.projects.index') }}" class="px-4 py-2.5 rounded-lg border border-outline-variant text-secondary text-sm font-semibold hover:bg-surface-container-low transition-colors">
                Cancel
            </a>
            <button type="submit" class="bg-primary hover:bg-primary-container text-on-primary font-semibold px-6 py-2.5 rounded-lg text-sm transition-colors shadow-xs cursor-pointer">
                Update Project
            </button>
        </div>
    </form>
</div>
@endsection
