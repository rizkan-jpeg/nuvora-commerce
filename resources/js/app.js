/*
 * Small progressive enhancements. Every feature works without JavaScript;
 * these only make it nicer.
 */

// Disclosure toggles: <button data-toggle="#id">. The target is shown/hidden with
// the `hidden` attribute, or with a class when it has data-toggle-class
// (used where the element must always be visible on large screens).
document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-toggle]');
    if (!toggle) return;
    const target = document.querySelector(toggle.dataset.toggle);
    if (!target) return;
    const cls = target.dataset.toggleClass;
    const open = cls ? target.classList.contains(cls) : target.hasAttribute('hidden');
    if (cls) target.classList.toggle(cls, !open);
    else target.toggleAttribute('hidden', !open);
    toggle.setAttribute('aria-expanded', String(open));
});

// Ask before destructive actions: <form data-confirm="Delete this?">
document.addEventListener('submit', (event) => {
    const message = event.target.dataset?.confirm;
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

// Submit quantity changes automatically: <select data-autosubmit>
document.addEventListener('change', (event) => {
    if (event.target.matches('[data-autosubmit]')) {
        event.target.form?.requestSubmit();
    }
});

// Flash messages can be dismissed and fade out after a while.
document.querySelectorAll('[data-flash]').forEach((flash) => {
    flash.querySelector('[data-dismiss]')?.addEventListener('click', () => flash.remove());
    setTimeout(() => flash.classList.add('opacity-0'), 6000);
    setTimeout(() => flash.remove(), 6600);
});

// Preview an image before uploading it in the admin product form.
document.querySelectorAll('[data-image-preview]').forEach((input) => {
    input.addEventListener('change', () => {
        const preview = document.querySelector(input.dataset.imagePreview);
        const file = input.files?.[0];
        if (!preview || !file) return;
        preview.src = URL.createObjectURL(file);
        preview.closest('[hidden]')?.removeAttribute('hidden');
    });
});
