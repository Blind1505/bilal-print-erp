
document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar = document.querySelector('.erp-sidebar');

const wrapper = document.querySelector('.erp-wrapper');

if (!sidebarToggle || !sidebar || !wrapper) {
    return;
}


   

    function isMobile() {
        return window.innerWidth <= 767;
    }

    function closeMobileSidebar() {
        sidebar.classList.remove('show');
    }

    sidebarToggle.addEventListener('click', function () {
        if (isMobile()) {
            sidebar.classList.toggle('show');
        } else if (window.innerWidth <= 1200) {
            wrapper.classList.toggle('sidebar-expanded');
        } else {
            wrapper.classList.toggle('sidebar-collapsed');
        }
    });

    window.addEventListener('resize', function () {
        if (!isMobile()) {
            closeMobileSidebar();
        }
    });

    // Tutup sidebar setelah memilih menu di HP
    sidebar.querySelectorAll('.menu-item').forEach(function (item) {
        item.addEventListener('click', function () {
            if (isMobile()) {
                closeMobileSidebar();
            }
        });
    });
});
