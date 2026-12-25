// Shows "Selengkapnya" only when a project description is cut off, and opens the full text.
document.querySelectorAll('[data-clamp]').forEach((text) => {
    const card = text.closest('article');
    const button = card.querySelector('[data-dialog-open]');
    const dialog = card.querySelector('dialog');

    // Re-checked whenever the text box changes size (screen width, web font loading).
    new ResizeObserver(() => {
        button.hidden = text.scrollHeight <= text.clientHeight + 1;
    }).observe(text);

    button.addEventListener('click', () => dialog.showModal());
    // A click on the backdrop targets the dialog itself.
    dialog.addEventListener('click', (event) => {
        const box = dialog.getBoundingClientRect();
        const outside = event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom;
        if (event.target === dialog && outside) dialog.close();
    });
});
