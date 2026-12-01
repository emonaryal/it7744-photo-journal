import Alpine from 'alpinejs';
import { authState } from './auth';
import { clientForm } from './forms';
import { gallery } from './gallery';
import { publisher } from './publisher';
import { navigation } from './navigation';

const initialUser = JSON.parse(
    document.getElementById('initial-user')?.textContent || 'null'
);

Alpine.store('auth', authState(initialUser));
Alpine.data('clientForm', clientForm);

Alpine.data('gallery', (endpoint, privateGallery = false) =>
    gallery(endpoint, privateGallery)
);

Alpine.data('publisher', () => publisher());
Alpine.data('navigation', navigation);

window.Alpine = Alpine;
Alpine.start();

window.addEventListener('pageshow', event => {
    if (event.persisted) window.location.reload();
});

document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'visible') {
        Alpine.store('auth').refresh();
    }
});