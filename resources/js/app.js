import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// The browser shows its form messages in its own language. Replace them with the
// language chosen on the site (texts come from the layout).
const texts = window.formMessages ?? {};

document.addEventListener('invalid', (event) => {
    const field = event.target;
    const state = field.validity;
    field.setCustomValidity('');

    if (state.valueMissing) field.setCustomValidity(field.type === 'file' ? texts.file : field.tagName === 'SELECT' || field.type === 'radio' ? texts.select : texts.required);
    else if (state.typeMismatch && field.type === 'email') field.setCustomValidity(texts.email);
    else if (field.type === 'number' && !field.validity.valid) field.setCustomValidity(texts.number);
    else if (!field.validity.valid) field.setCustomValidity(texts.invalid);
}, true);

for (const type of ['input', 'change']) {
    document.addEventListener(type, (event) => event.target.setCustomValidity?.(''), true);
}

// Forms with data-confirm ask first, in our own dialog (the browser's one is not translated).
document.addEventListener('submit', (event) => {
    const form = event.target;
    const dialog = document.getElementById('confirm-dialog');

    if (!form.dataset.confirm || !dialog) return;

    event.preventDefault();
    dialog.querySelector('[data-text]').textContent = form.dataset.confirm;
    dialog.querySelector('[data-yes]').onclick = () => form.submit();
    dialog.showModal();
});
