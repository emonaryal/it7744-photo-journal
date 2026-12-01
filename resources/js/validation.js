export const FILTERS = ['none', 'grayscale', 'sepia'];

export const IMAGE_TYPES = [
    'image/jpeg',
    'image/png',
    'image/webp',
];

export const MAX_IMAGE_BYTES = 2 * 1024 * 1024;

export function cleanText(value, multiline = false) {
    const text = String(value ?? '')
        .replace(/<[^>]*>/g, '')
        .replace(/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/g, '');

    return (
        multiline
            ? text.replace(/\r\n/g, '\n')
            : text.replace(/\s+/g, ' ')
    ).trim();
}

export function prepareForm(form) {
    for (const field of ['username', 'email', 'title', 'body']) {
        const input = form.elements.namedItem(field);

        if (!input) continue;

        input.value = ['username', 'email'].includes(field)
            ? input.value.trim().toLowerCase()
            : cleanText(input.value, field === 'body');
    }

    return new FormData(form);
}

export function validateForm(form, data) {
    const errors = {};

    for (const input of form.querySelectorAll('input, textarea, select')) {
        if (
            !input.name
            || input.disabled
            || ['hidden', 'checkbox', 'submit', 'file'].includes(input.type)
        ) continue;

        const value = data.get(input.name) ?? '';
        const label = input.dataset.label || input.name.replaceAll('_', ' ');

        if (input.required && !value) {
            errors[input.name] = `${label} is required.`;
        } else if (
            value
            && input.minLength > 0
            && [...value].length < input.minLength
        ) {
            errors[input.name] = `${label} is too short.`;
        } else if (
            value
            && input.maxLength > 0
            && [...value].length > input.maxLength
        ) {
            errors[input.name] = `${label} is too long.`;
        }
    }

    const username = data.get('username');

    if (username && !/^[a-z0-9_]{3,50}$/.test(username)) {
        errors.username = 'Use 3-50 lowercase letters, numbers or underscores.';
    }

    const email = data.get('email');

    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        errors.email = 'Enter a valid email address.';
    }

    const password = data.get('password');

    if (password && new TextEncoder().encode(password).length > 72) {
        errors.password = 'The password must not exceed 72 bytes.';
    }

    if (
        data.has('password_confirmation')
        && password !== data.get('password_confirmation')
    ) {
        errors.password_confirmation = 'The passwords do not match.';
    }

    if (
        form.dataset.kind === 'profile'
        && password
        && !data.get('current_password')
    ) {
        errors.current_password = 'Enter your current password to change it.';
    }

    if (data.has('filter') && !FILTERS.includes(data.get('filter'))) {
        errors.filter = 'Choose a listed filter.';
    }

    if (
        data.has('is_admin')
        && !['0', '1'].includes(data.get('is_admin'))
    ) {
        errors.is_admin = 'Choose Member or Administrator.';
    }

    const fileInput = form.elements.namedItem('image');
    const file = data.get('image');

    if (fileInput?.required && (!file || !file.name)) {
        errors.image = 'Choose a photo.';
    }

    if (
        file?.name
        && (!IMAGE_TYPES.includes(file.type) || file.size === 0)
    ) {
        errors.image = 'Choose a JPEG, PNG or WebP photo.';
    } else if (file?.name && file.size > MAX_IMAGE_BYTES) {
        errors.image = 'The photo must be no larger than 2 MB.';
    }

    return errors;
}

export function focusError(form, errors) {
    form.elements.namedItem(Object.keys(errors)[0])?.focus?.();
}

export function filterClass(filter) {
    return {
        none: 'photo-original',
        grayscale: 'photo-grayscale',
        sepia: 'photo-sepia',
    }[filter] || 'photo-original';
}

export function safeLocalUrl(value) {
    try {
        const url = new URL(value, window.location.origin);

        return (
            url.origin === window.location.origin
            && ['http:', 'https:'].includes(url.protocol)
        ) ? url.href : '#';
    } catch {
        return '#';
    }
}