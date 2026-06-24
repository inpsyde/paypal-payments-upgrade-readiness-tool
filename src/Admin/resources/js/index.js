import '../css/tools-page.scss';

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
