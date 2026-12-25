@extends('layouts.admin')

@section('title', 'Edit Skill: ' . $skill->name)

@section('content')
<div class="max-w-2xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-on-surface">Edit Skill</h2>
            <p class="text-sm text-secondary">Update technology name, icon identifier, or visibility.</p>
        </div>
        <a href="{{ route('admin.skills.index') }}" class="text-xs font-semibold text-secondary hover:text-primary transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            Back to List
        </a>
    </div>

    <form action="{{ route('admin.skills.update', $skill) }}" method="POST" enctype="multipart/form-data" 
          class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 md:p-8 space-y-5 shadow-2xs">
        @csrf
        @method('PUT')

        {{-- Skill Name --}}
        <div>
            <label for="name" class="block text-xs font-semibold text-on-surface mb-1">Skill / Technology Name <span class="text-error">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $skill->name) }}" required
                   class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
        </div>

        {{-- Icon --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="icon" class="block text-xs font-semibold text-on-surface mb-1">Material Symbol Name</label>
                <input type="text" id="icon" name="icon" value="{{ old('icon', $skill->icon) }}"
                       class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
                <span class="text-[11px] text-outline mt-1 block">e.g. code, data_object, layers</span>
            </div>

            <div>
                <label for="icon_file" class="block text-xs font-semibold text-on-surface mb-1">Replace Custom Icon File</label>
                <input type="file" id="icon_file" name="icon_file" accept="image/*,.svg"
                       class="w-full text-xs text-secondary file:mr-2 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-surface-container-high file:text-on-surface cursor-pointer">
                <span class="text-[11px] text-outline mt-1 block">Leave empty to keep existing</span>
            </div>
        </div>

        {{-- Sort Order & Active Status --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-outline-variant items-center">
            <div>
                <label for="sort_order" class="block text-xs font-semibold text-on-surface mb-1">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $skill->sort_order) }}"
                       class="w-32 bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
            </div>

            <div class="flex items-center pt-5">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $skill->is_active) ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary bg-surface cursor-pointer">
                <label for="is_active" class="ml-2 block text-xs font-semibold text-on-surface cursor-pointer">
                    Active (Visible in skills marquee)
                </label>
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex justify-end gap-3 pt-4 border-t border-outline-variant">
            <a href="{{ route('admin.skills.index') }}" class="px-4 py-2.5 rounded-lg border border-outline-variant text-secondary text-sm font-semibold hover:bg-surface-container-low transition-colors">
                Cancel
            </a>
            <button type="submit" class="bg-primary hover:bg-primary-container text-on-primary font-semibold px-6 py-2.5 rounded-lg text-sm transition-colors shadow-xs cursor-pointer">
                Update Skill
            </button>
        </div>
    </form>
</div>
@endsection
