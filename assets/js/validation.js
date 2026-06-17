document.querySelectorAll('form[data-validate]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        const required = form.querySelectorAll('[required]');
        for (const field of required) {
            if (!field.value.trim()) {
                event.preventDefault();
                field.focus();
                alert('Please complete all required fields.');
                break;
            }
        }
    });
});
