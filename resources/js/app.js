import './bootstrap';
import 'bootstrap';

// Alpine.js cho User/Partner portal
import Alpine from 'alpinejs';
import { initAdminLayout } from './common/admin-layout';
import { initUserLayout } from './common/user-layout';
import { initChatPage } from './client/chat';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    initAdminLayout();
    initUserLayout();
    initChatPage();
});
