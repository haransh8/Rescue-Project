import './bootstrap';
import '../images/hero.png';

// NOTE: Do NOT import or start Alpine manually here.
// Livewire v4 bundles and manages Alpine.js internally.
// Importing it twice breaks all wire:click and Alpine directives.

if (import.meta.env.VITE_REVERB_APP_KEY) {
    import('./echo');
}
