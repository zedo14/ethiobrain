document.querySelectorAll('[data-menu-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelector('[data-menu]')?.classList.toggle('open');
    });
});
