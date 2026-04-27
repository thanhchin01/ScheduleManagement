export function initAdminLayout() {
    const sidebar = document.getElementById('adminSidebar');
    const toggle = document.getElementById('sidebarToggle');
    const close = document.getElementById('sidebarClose');

    if (!sidebar) {
        return;
    }

    toggle?.addEventListener('click', () => {
        sidebar.classList.toggle('d-none');
    });

    close?.addEventListener('click', () => {
        sidebar.classList.add('d-none');
    });
}
