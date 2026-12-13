import './motion';
import Alpine from 'alpinejs';
import { renderIcons } from './icons';
import access from './access';

renderIcons();
Alpine.data('access', access);
Alpine.start();

// Retain the current section when switching language on the landing page or a document.
function syncLanguageLinks() {
    for (const link of document.querySelectorAll('.languages a')) {
        link.hash = location.hash;
    }
}

syncLanguageLinks();
window.addEventListener('hashchange', syncLanguageLinks);
