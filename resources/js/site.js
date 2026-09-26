// Public website bundle: small vanilla UI modules. Livewire (with Alpine) is injected by
// Livewire itself, and only on pages that contain a Livewire component.
import { initHeader, initFloatingWhatsApp } from './site/header.js';
import { initMenu } from './site/menu.js';
import { initReveal, initCounters } from './site/motion.js';
import { initCarousels } from './site/carousel.js';

initHeader();
initMenu();
initReveal();
initCounters();
initCarousels();
initFloatingWhatsApp();

// Buttons tagged data-service-pick="slug" preselect that service in the contact form.
document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-service-pick]');
    if (trigger) window.Livewire?.dispatch('pick-service', { service: trigger.dataset.servicePick });
});
