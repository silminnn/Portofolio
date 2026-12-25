@props(['skill', 'variant' => 'default'])

<div class="tech-card inline-flex flex-col items-center justify-center bg-surface-container-lowest border border-outline-variant rounded-xl p-stack-md min-w-[140px] h-[120px] shrink-0 mx-2 transition-all duration-300 hover:-translate-y-1 hover:border-primary hover:shadow-md">
    @if($skill->icon && (str_starts_with($skill->icon, 'skills/') || str_starts_with($skill->icon, 'http') || str_contains($skill->icon, '.')))
        <img src="{{ str_starts_with($skill->icon, 'http') ? $skill->icon : asset('storage/' . $skill->icon) }}" 
             alt="{{ $skill->name }}" 
             class="w-10 h-10 object-contain mb-stack-sm">
    @else
        <span class="material-symbols-outlined text-[44px] {{ $variant === 'tertiary' ? 'text-tertiary' : 'text-primary' }} mb-stack-sm">
            {{ $skill->icon ?: 'code' }}
        </span>
    @endif
    <span class="text-label-md font-label-md text-on-surface-variant font-medium text-center">
        {{ $skill->name }}
    </span>
</div>
