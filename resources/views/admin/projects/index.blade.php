@extends('layouts.admin')

@section('title', 'Manage Projects')

@section('content')
<div class="space-y-6 max-w-6xl">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-on-surface">Projects Management</h2>
            <p class="text-sm text-secondary">Create, update, reorder, and activate portfolio showcase projects.</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" 
           class="bg-primary hover:bg-primary-container text-on-primary rounded-lg px-4 py-2.5 text-sm font-semibold flex items-center gap-2 transition-colors shadow-xs">
            <span class="material-symbols-outlined text-[20px]">add</span>
            <span>Add New Project</span>
        </a>
    </div>

    {{-- Projects Table Card --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant overflow-hidden shadow-2xs">
        @if($projects->isEmpty())
            <div class="p-12 text-center text-secondary">
                <span class="material-symbols-outlined text-4xl text-outline mb-2">folder_off</span>
                <p class="text-sm font-semibold">No projects added yet.</p>
                <p class="text-xs text-outline mt-0.5">Click "Add New Project" to get started.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant">
                            <th class="px-4 py-3 text-xs font-semibold text-secondary uppercase tracking-wider w-16">Order</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary uppercase tracking-wider">Project Title</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary uppercase tracking-wider">Technologies</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary uppercase tracking-wider text-center w-20">Year</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary uppercase tracking-wider text-center w-24">Status</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary uppercase tracking-wider text-right w-28">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant text-sm text-on-surface">
                        @foreach($projects as $project)
                            <tr class="hover:bg-surface transition-colors">
                                <td class="px-4 py-3.5 text-xs text-secondary font-mono">
                                    #{{ $project->sort_order }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-surface-container-high overflow-hidden shrink-0 border border-outline-variant flex items-center justify-center">
                                            @if($project->image)
                                                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="material-symbols-outlined text-[20px] text-secondary">terminal</span>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-semibold text-on-surface truncate">{{ $project->title }}</div>
                                            <div class="text-xs text-secondary truncate max-w-[280px]">{{ $project->description }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex flex-wrap gap-1.5 max-w-[240px]">
                                        @foreach($project->technologies_list as $tech)
                                            <span class="px-2 py-0.5 rounded text-[11px] bg-surface-container border border-outline-variant text-secondary">
                                                {{ $tech }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-center text-xs text-secondary">
                                    {{ $project->year ?? '—' }}
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $project->is_active ? 'bg-[#dcfce7] text-[#166534]' : 'bg-surface-container-high text-secondary' }}">
                                        {{ $project->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="flex justify-end items-center gap-1">
                                        <a href="{{ route('admin.projects.edit', $project) }}" 
                                           class="w-8 h-8 rounded-lg flex items-center justify-center text-secondary hover:text-primary hover:bg-surface-container-low transition-colors"
                                           title="Edit Project">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </a>

                                        <form action="{{ route('admin.projects.destroy', $project) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Are you sure you want to delete this project?');" 
                                              class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="w-8 h-8 rounded-lg flex items-center justify-center text-secondary hover:text-error hover:bg-error-container transition-colors cursor-pointer"
                                                    title="Delete Project">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
