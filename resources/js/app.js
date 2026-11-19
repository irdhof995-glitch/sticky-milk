import Alpine from 'alpinejs';
import kasir from './kasir';

window.Alpine = Alpine;

Alpine.data('kasir', kasir);
Alpine.start();