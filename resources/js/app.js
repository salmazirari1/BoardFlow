import './bootstrap';

import Alpine from 'alpinejs';
import authenticationApp from './authenticationApp';

window.Alpine = Alpine;
Alpine.data('authenticationApp', authenticationApp);

Alpine.start();
