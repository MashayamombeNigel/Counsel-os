import './bootstrap';

import Alpine from 'alpinejs';
import registerWorkspace from './workspace';

window.Alpine = Alpine;

registerWorkspace(Alpine);

Alpine.start();
