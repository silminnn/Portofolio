@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-8 max-w-6xl">
    {{-- Metric Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Projects Card --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-secondary uppercase tracking-wider">Projects</span>
                <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">folder</span>
                </div>
            </div>
            <div class="text-3xl font-bold text-on-surface">{{ $stats['projects_count'] }}</div>
            <div class="text-xs text-secondary mt-1">
                <span class="text-primary font-semibold">{{ $stats['active_projects'] }}</span> active on portfolio
            </div>
        </div>

        {{-- Experience Card --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-secondary uppercase tracking-wider">Experience</span>
                <div class="w-8 h-8 rounded-lg bg-secondary-container text-secondary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">work</span>
                </div>
            </div>
            <div class="text-3xl font-bold text-on-surface">{{ $stats['experiences_count'] }}</div>
            <div class="text-xs text-secondary mt-1">Positions & roles recorded</div>
        </div>

        {{-- Skills Card --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-secondary uppercase tracking-wider">Tech Skills</span>
                <div class="w-8 h-8 rounded-lg bg-surface-container-high text-on-surface flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">star</span>
                </div>
            </div>
            <div class="text-3xl font-bold text-on-surface">{{ $stats['skills_count'] }}</div>
            <div class="text-xs text-secondary mt-1">Skills shown in marquee</div>
        </div>

        {{-- CV Status Card --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-secondary uppercase tracking-wider">CV File</span>
                <div class="w-8 h-8 rounded-lg bg-[#dcfce7] text-[#166534] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">description</span>
                </div>
            </div>
            <div class="text-base font-bold text-on-surface truncate">
                {{ $activeCv ? $activeCv->file_name : 'No Active CV' }}
            </div>
            <div class="text-xs text-secondary mt-1">
                @if($activeCv)
                    <span class="text-[#166534] font-semibold">Active & available</span>
                @else
                    <span class="text-error font-semibold">Upload in settings</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Quick Shortcuts --}}
    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 shadow-2xs">
        <h2 class="text-base font-bold text-on-surface mb-4">Quick Management Actions</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
            <a href="{{ route('admin.projects.create') }}" 
               class="flex flex-col items-center justify-center p-3 rounded-xl border border-outline-variant bg-surface hover:bg-surface-container-low hover:border-primary transition-all text-center group">
                <span class="material-symbols-outlined text-primary text-2xl mb-1.5 group-hover:scale-110 transition-transform">add_circle</span>
                <span class="text-xs font-semibold text-on-surface">New Project</span>
            </a>

            <a href="{{ route('admin.experiences.create') }}" 
               class="flex flex-col items-center justify-center p-3 rounded-xl border border-outline-variant bg-surface hover:bg-surface-container-low hover:border-primary transition-all text-center group">
                <span class="material-symbols-outlined text-primary text-2xl mb-1.5 group-hover:scale-110 transition-transform">post_add</span>
                <span class="text-xs font-semibold text-on-surface">New Experience</span>
            </a>

            <a href="{{ route('admin.skills.create') }}" 
               class="flex flex-col items-center justify-center p-3 rounded-xl border border-outline-variant bg-surface hover:bg-surface-container-low hover:border-primary transition-all text-center group">
                <span class="material-symbols-outlined text-primary text-2xl mb-1.5 group-hover:scale-110 transition-transform">add_task</span>
                <span class="text-xs font-semibold text-on-surface">New Skill</span>
            </a>

            <a href="{{ route('admin.about.edit') }}" 
               class="flex flex-col items-center justify-center p-3 rounded-xl border border-outline-variant bg-surface hover:bg-surface-container-low hover:border-primary transition-all text-center group">
                <span class="material-symbols-outlined text-primary text-2xl mb-1.5 group-hover:scale-110 transition-transform">manage_accounts</span>
                <span class="text-xs font-semibold text-on-surface">Edit Profile</span>
            </a>

            <a href="{{ route('admin.settings.index') }}" 
               class="flex flex-col items-center justify-center p-3 rounded-xl border border-outline-variant bg-surface hover:bg-surface-container-low hover:border-primary transition-all text-center group">
                <span class="material-symbols-outlined text-primary text-2xl mb-1.5 group-hover:scale-110 transition-transform">settings</span>
                <span class="text-xs font-semibold text-on-surface">CV & Settings</span>
            </a>
        </div>
    </div>

    {{-- Recent Items Overview --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Projects --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 shadow-2xs">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-bold text-on-surface">Recent Projects</h3>
                <a href="{{ route('admin.projects.index') }}" class="text-xs text-primary font-semibold hover:underline">View All</a>
            </div>

            @if($recentProjects->isEmpty())
                <p class="text-xs text-secondary py-4 text-center">No projects added yet.</p>
            @else
                <div class="divide-y divide-outline-variant">
                    @foreach($recentProjects as $project)
                        <div class="py-3 flex justify-between items-center gap-4">
                            <div>
                                <h4 class="text-sm font-semibold text-on-surface">{{ $project->title }}</h4>
                                <span class="text-xs text-secondary">{{ $project->year ?? 'No Year' }} • {{ $project->technologies }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs px-2 py-0.5 rounded-full {{ $project->is_active ? 'bg-[#dcfce7] text-[#166534]' : 'bg-surface-container-high text-secondary' }}">
                                    {{ $project->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <a href="{{ route('admin.projects.edit', $project) }}" class="text-secondary hover:text-primary p-1">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Recent Experiences --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 shadow-2xs">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-bold text-on-surface">Recent Experiences</h3>
                <a href="{{ route('admin.experiences.index') }}" class="text-xs text-primary font-semibold hover:underline">View All</a>
            </div>

            @if($recentExperiences->isEmpty())
                <p class="text-xs text-secondary py-4 text-center">No experience entries added yet.</p>
            @else
                <div class="divide-y divide-outline-variant">
                    @foreach($recentExperiences as $exp)
                        <div class="py-3 flex justify-between items-center gap-4">
                            <div>
                                <h4 class="text-sm font-semibold text-on-surface">{{ $exp->position }}</h4>
                                <span class="text-xs text-secondary">{{ $exp->organization }} ({{ $exp->period }})</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs px-2 py-0.5 rounded-full {{ $exp->is_active ? 'bg-[#dcfce7] text-[#166534]' : 'bg-surface-container-high text-secondary' }}">
                                    {{ $exp->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <a href="{{ route('admin.experiences.edit', $exp) }}" class="text-secondary hover:text-primary p-1">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
