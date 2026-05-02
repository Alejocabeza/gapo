import './bootstrap';

import Livewire from 'livewire';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

// Initialize Alpine plugins
Alpine.plugin(collapse);

// Initialize Livewire
Livewire.start();

// Make Alpine available globally
window.Alpine = Alpine;
