@extends('layouts.admin')

@section('title', 'CV & Contact Settings')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    {{-- Page Header --}}
    <div>
        <h2 class="text-xl font-bold text-on-surface">CV & Contact Settings</h2>
        <p class="text-sm text-secondary">Manage your downloadable resume, contact channels, and social media links displayed across the portfolio.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left Column: CV Management (8 cols) --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- CV Upload Card --}}
            <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 shadow-2xs">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[24px]">upload_file</span>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-on-surface">Resume Document (PDF)</h3>
                        <p class="text-xs text-secondary">Upload a new PDF to update the downloadable CV.</p>
                    </div>
                </div>

                <form action="{{ route('admin.settings.cv.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="border-2 border-dashed border-outline-variant rounded-xl p-6 flex flex-col items-center justify-center text-center hover:border-primary hover:bg-primary/5 transition-colors">
                        <span class="material-symbols-outlined text-secondary text-4xl mb-2">cloud_upload</span>
                        <p class="text-sm font-semibold text-on-surface mb-1">Select new CV PDF file</p>
                        <p class="text-xs text-secondary mb-4">PDF only (Max 10MB)</p>
                        
                        <input type="file" name="cv_file" accept=".pdf,application/pdf" required
                               class="text-xs text-secondary file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary cursor-pointer">
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-primary hover:bg-primary-container text-on-primary font-semibold px-5 py-2.5 rounded-lg text-sm transition-colors shadow-xs cursor-pointer">
                            Upload & Activate CV
                        </button>
                    </div>
                </form>

                {{-- Current Uploaded CV List --}}
                @if($cvs->isNotEmpty())
                    <div class="mt-6 pt-6 border-t border-outline-variant space-y-3">
                        <h4 class="text-xs font-semibold text-secondary uppercase tracking-wider">Uploaded CV Versions</h4>
                        
                        <div class="space-y-2">
                            @foreach($cvs as $cv)
                                <div class="flex items-center justify-between p-3.5 bg-surface-container rounded-xl border border-outline-variant text-sm">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="material-symbols-outlined text-red-500 text-2xl">picture_as_pdf</span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-on-surface truncate">{{ $cv->file_name }}</p>
                                            <p class="text-xs text-secondary">
                                                {{ $cv->file_size ? round($cv->file_size / 1024, 1) . ' KB' : 'PDF' }} • 
                                                {{ $cv->created_at->format('M d, Y') }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        @if($cv->is_active)
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#dcfce7] text-[#166534]">
                                                Active
                                            </span>
                                        @else
                                            <form action="{{ route('admin.settings.cv.toggle', $cv) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-xs text-primary hover:underline cursor-pointer">
                                                    Set Active
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('cv.view') }}" target="_blank" class="w-8 h-8 rounded-lg flex items-center justify-center text-secondary hover:text-primary hover:bg-surface-container-high transition-colors" title="View PDF">
                                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                                        </a>

                                        <form action="{{ route('admin.settings.cv.delete', $cv) }}" method="POST" onsubmit="return confirm('Delete this CV file?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center text-secondary hover:text-error hover:bg-error-container transition-colors cursor-pointer" title="Delete CV">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Contact Information Form --}}
            <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 shadow-2xs">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg bg-secondary-container text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[24px]">contact_mail</span>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-on-surface">Primary Contact Information</h3>
                        <p class="text-xs text-secondary">Email and WhatsApp numbers used on the public Contact page.</p>
                    </div>
                </div>

                <form action="{{ route('admin.settings.contact.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="email" class="block text-xs font-semibold text-on-surface mb-1">Public Contact Email <span class="text-error">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', $contact->email) }}" required
                               class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
                    </div>

                    <div>
                        <label for="whatsapp" class="block text-xs font-semibold text-on-surface mb-1">WhatsApp Number (Optional)</label>
                        <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $contact->whatsapp) }}"
                               placeholder="e.g. +6281234567890"
                               class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 text-sm text-on-surface focus:border-primary focus:outline-none">
                        <span class="text-[11px] text-outline mt-1 block">Include country code for direct WhatsApp click-to-chat.</span>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="bg-primary hover:bg-primary-container text-on-primary font-semibold px-5 py-2.5 rounded-lg text-sm transition-colors shadow-xs cursor-pointer">
                            Save Contact Details
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Right Column: Social Media Links Management (5 cols) --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 shadow-2xs space-y-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-surface-container-high text-on-surface flex items-center justify-center">
                        <span class="material-symbols-outlined text-[24px]">share</span>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-on-surface">Social Media Links</h3>
                        <p class="text-xs text-secondary">Manage social profiles shown in navbar, hero, and footer.</p>
                    </div>
                </div>

                {{-- Add Social Link Form --}}
                <form action="{{ route('admin.social-links.store') }}" method="POST" class="p-4 bg-surface-container-low rounded-xl border border-outline-variant space-y-3">
                    @csrf
                    <h4 class="text-xs font-bold text-on-surface uppercase tracking-wider">Add New Social Account</h4>

                    <div>
                        <label for="platform" class="block text-xs font-semibold text-on-surface mb-1">Platform Name <span class="text-error">*</span></label>
                        <input type="text" id="platform" name="platform" placeholder="e.g. GitHub, LinkedIn, Twitter" required
                               class="w-full bg-surface border border-outline-variant rounded-lg p-2 text-xs text-on-surface focus:border-primary focus:outline-none">
                        <p class="text-xs text-secondary mt-1">Logo otomatis: GitHub, LinkedIn, Instagram, YouTube, TikTok, X, Facebook, Telegram, WhatsApp.</p>
                    </div>

                    <div>
                        <label for="url" class="block text-xs font-semibold text-on-surface mb-1">Account URL <span class="text-error">*</span></label>
                        <input type="url" id="url" name="url" placeholder="https://..." required
                               class="w-full bg-surface border border-outline-variant rounded-lg p-2 text-xs text-on-surface focus:border-primary focus:outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label for="icon" class="block text-xs font-semibold text-on-surface mb-1">Icon Name</label>
                            <input type="text" id="icon" name="icon" placeholder="code, work, etc."
                                   class="w-full bg-surface border border-outline-variant rounded-lg p-2 text-xs text-on-surface focus:border-primary focus:outline-none">
                        </div>
                        <div>
                            <label for="sort_order" class="block text-xs font-semibold text-on-surface mb-1">Order</label>
                            <input type="number" id="sort_order" name="sort_order" value="0"
                                   class="w-full bg-surface border border-outline-variant rounded-lg p-2 text-xs text-on-surface focus:border-primary focus:outline-none">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-primary hover:bg-primary-container text-on-primary font-semibold py-2 rounded-lg text-xs transition-colors shadow-xs cursor-pointer">
                        Add Social Link
                    </button>
                </form>

                {{-- List of Current Social Links --}}
                @if($socialLinks->isEmpty())
                    <p class="text-xs text-secondary text-center py-4">No social media links added yet.</p>
                @else
                    <div class="divide-y divide-outline-variant">
                        @foreach($socialLinks as $link)
                            <div class="py-3 flex justify-between items-center gap-2 text-xs">
                                <div class="min-w-0">
                                    <div class="font-semibold text-on-surface">{{ $link->platform }}</div>
                                    <a href="{{ $link->url }}" target="_blank" class="text-secondary hover:text-primary truncate block max-w-[200px]">{{ $link->url }}</a>
                                </div>

                                <form action="{{ route('admin.social-links.destroy', $link) }}" method="POST" onsubmit="return confirm('Delete this social link?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded text-secondary hover:text-error hover:bg-error-container transition-colors cursor-pointer" title="Delete">
                                        <span class="material-symbols-outlined text-[16px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
