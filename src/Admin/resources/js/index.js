import '../css/tools-page.scss';

document.querySelectorAll('.ppcp-support__error').forEach(( error ) => {
    const details = error.closest('details');
    setTimeout(() => {
        error.remove();
        if ( details ) {
            details.removeAttribute('open');
        }
    }, 60_000);
});

document.querySelectorAll('.ppcp-card--action form').forEach(( form ) => {
    form.addEventListener('submit', () => {
        form.querySelectorAll('button[type="submit"]').forEach(( btn ) => {
            btn.disabled = true;
        });
    });
});

document.querySelectorAll('.ppcp-support__consent input[type="checkbox"]').forEach(( checkbox ) => {
    const form = checkbox.closest('form');
    const button = form && form.querySelector('button[type="submit"]');
    if ( !button ) {
        return;
    }
    button.disabled = !checkbox.checked;
    checkbox.addEventListener('change', () => {
        button.disabled = !checkbox.checked;
    });
});
