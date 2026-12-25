<button type="button" data-theme-toggle
        aria-label="Ganti mode gelap/terang" title="Ganti mode gelap/terang"
        {{ $attributes->merge(['class' => 'inline-flex p-2 rounded-lg text-secondary hover:text-primary hover:bg-surface-container-low cursor-pointer']) }}>
    <span class="flex dark:hidden" aria-hidden="true"><span class="material-symbols-outlined">dark_mode</span></span>
    <span class="hidden dark:flex" aria-hidden="true"><span class="material-symbols-outlined">light_mode</span></span>
</button>
