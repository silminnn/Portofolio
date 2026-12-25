@extends('layouts.admin')

@section('title', 'Manage Skills')

@section('content')
<div class="space-y-6 max-w-6xl">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-on-surface">Manage Skills</h2>
            <p class="text-sm text-secondary">Add, edit, reorder, or toggle the visibility of technical skills on the portfolio.</p>
        </div>
        <a href="{{ route('admin.skills.create') }}" 
           class="bg-primary hover:bg-primary-container text-on-primary rounded-lg px-4 py-2.5 text-sm font-semibold flex items-center gap-2 transition-colors shadow-xs">
            <span class="material-symbols-outlined text-[20px]">add</span>
            <span>Add Skill</span>
        </a>
    </div>

    {{-- Skills Grid Bento Style matching Stitch design --}}
    @if($skills->isEmpty())
        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant p-12 text-center text-secondary shadow-2xs">
            <span class="material-symbols-outlined text-4xl text-outline mb-2">code_off</span>
            <p class="text-sm font-semibold">No skills added yet.</p>
            <p class="text-xs text-outline mt-0.5">Click "Add Skill" to add languages, frameworks, and tools.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($skills as $skill)
                <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-5 flex flex-col gap-4 hover:border-primary transition-colors shadow-2xs group">
                    <div class="flex justify-between items-start">
                        <div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary group-hover:bg-primary/10 transition-colors">
                            @if($skill->icon && (str_starts_with($skill->icon, 'skills/') || str_starts_with($skill->icon, 'http') || str_contains($skill->icon, '.')))
                                <img src="{{ str_starts_with($skill->icon, 'http') ? $skill->icon : asset('storage/' . $skill->icon) }}" alt="{{ $skill->name }}" class="w-7 h-7 object-contain">
                            @else
                                <span class="material-symbols-outlined text-3xl">{{ $skill->icon ?: 'code' }}</span>
                            @endif
                        </div>

                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $skill->is_active ? 'bg-[#dcfce7] text-[#166534]' : 'bg-surface-container-high text-secondary' }}">
                            {{ $skill->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </div>

                    <div>
                        <h4 class="text-base font-bold text-on-surface mb-0.5">{{ $skill->name }}</h4>
                        <span class="text-xs text-secondary font-mono">Order: #{{ $skill->sort_order }}</span>
                    </div>

                    <div class="mt-auto pt-3 border-t border-outline-variant flex justify-between items-center text-xs">
                        <a href="{{ route('admin.skills.edit', $skill) }}" class="text-secondary hover:text-primary font-medium flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">edit</span>
                            <span>Edit</span>
                        </a>

                        <form action="{{ route('admin.skills.destroy', $skill) }}" 
                              method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this skill?');" 
                              class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-secondary hover:text-error font-medium flex items-center gap-1 cursor-pointer">
                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                <span>Remove</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
