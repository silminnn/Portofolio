@extends('layouts.admin')

@section('title', 'Manage About Profile')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-on-surface">About Me Profile</h2>
            <p class="text-sm text-secondary">Manage your personal information, role, bio, and educational background.</p>
        </div>
    </div>

    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data" class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 md:p-8 space-y-6 shadow-2xs">
        @csrf
        @method('PUT')

        {{-- Top Section: Photo & Basic Info --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
            {{-- Photo Preview & Upload --}}
            <div class="flex flex-col items-center p-4 border border-outline-variant rounded-xl bg-surface-container-low">
                <div class="w-36 h-36 rounded-xl overflow-hidden mb-3 border border-outline-variant bg-surface flex items-center justify-center relative">
                    @if($about->photo)
                        <img src="{{ asset('storage/' . $about->photo) }}" alt="Profile Photo" class="w-full h-full object-cover">
                    @else
                        <span class="material-symbols-outlined text-5xl text-outline">person</span>
                    @endif
                </div>
                <label for="photo" class="text-xs font-semibold text-primary cursor-pointer hover:underline mb-1">
                    Change Photo
                </label>
                <input type="file" id="photo" name="photo" accept="image/*" class="text-xs text-secondary file:mr-2 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:bg-primary file:text-on-primary">
                <span class="text-[11px] text-outline mt-1 text-center">JPG, PNG, WebP up to 2MB</span>
            </div>

            {{-- Name & Role --}}
            <div class="md:col-span-2 space-y-4">
                <div>
                    <label for="name" class="block text-xs font-semibold text-on-surface mb-1">Full Name <span class="text-error">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $about->name) }}" required
                           class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
                </div>

                <div>
                    <label for="role" class="block text-xs font-semibold text-on-surface mb-1">Professional Role / Title <span class="text-error">*</span></label>
                    <input type="text" id="role" name="role" value="{{ old('role', $about->role) }}" required
                           placeholder="e.g. Frontend Developer"
                           class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="education" class="block text-xs font-semibold text-on-surface mb-1">Education</label>
                        <input type="text" id="education" name="education" value="{{ old('education', $about->education) }}"
                               placeholder="e.g. Universitas Ahmad Dahlan"
                               class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
                    </div>

                    <div>
                        <label for="focus" class="block text-xs font-semibold text-on-surface mb-1">Focus / Specialization</label>
                        <input type="text" id="focus" name="focus" value="{{ old('focus', $about->focus) }}"
                               placeholder="e.g. Frontend Development"
                               class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
                    </div>
                </div>
            </div>
        </div>

        {{-- Short Description (Hero banner) --}}
        <div>
            <label for="short_description" class="block text-xs font-semibold text-on-surface mb-1">
                Short Introduction (Hero Tagline)
            </label>
            <textarea id="short_description" name="short_description" rows="2"
                      placeholder="A short punchy intro shown on the homepage..."
                      class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">{{ old('short_description', $about->short_description) }}</textarea>
        </div>

        {{-- Full Bio / Narrative --}}
        <div>
            <label for="description" class="block text-xs font-semibold text-on-surface mb-1">
                Full Biography / About Overview <span class="text-error">*</span>
            </label>
            <textarea id="description" name="description" rows="6" required
                      placeholder="Detailed background and philosophy shown on the About page..."
                      class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none leading-relaxed">{{ old('description', $about->description) }}</textarea>
        </div>

        {{-- Submit --}}
        <div class="flex justify-end gap-3 pt-4 border-t border-outline-variant">
            <button type="submit" 
                    class="bg-primary hover:bg-primary-container text-on-primary font-semibold px-6 py-2.5 rounded-lg text-sm transition-colors shadow-xs cursor-pointer">
                Save Profile Changes
            </button>
        </div>
    </form>
</div>
@endsection
