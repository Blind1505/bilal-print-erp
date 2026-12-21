document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.erp-sidebar');
    const wrapper = document.querySelector('.erp-wrapper');

    function isMobile() {
        return window.innerWidth <= 767;
    }

    function closeMobileSidebar() {
        if (sidebar) sidebar.classList.remove('show');
    }

    if (sidebarToggle && sidebar && wrapper) {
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
            if (!isMobile()) closeMobileSidebar();
        });

        sidebar.querySelectorAll('.menu-item').forEach(function (item) {
            item.addEventListener('click', function () {
                if (isMobile()) closeMobileSidebar();
            });
        });
    }

    const themeToggle = document.getElementById('themeToggle');
    const root = document.documentElement;

    function applyTheme(theme, persist) {
        const selectedTheme = theme === 'light' ? 'light' : 'dark';
        root.setAttribute('data-theme', selectedTheme);

        if (themeToggle) {
            const isDark = selectedTheme === 'dark';
            themeToggle.innerHTML = isDark
                ? '<i data-lucide="sun" aria-hidden="true"></i><span class="theme-toggle-label">Terang</span>'
                : '<i data-lucide="moon" aria-hidden="true"></i><span class="theme-toggle-label">Gelap</span>';
            themeToggle.setAttribute('aria-label', isDark ? 'Aktifkan tema terang' : 'Aktifkan tema gelap');
            themeToggle.setAttribute('title', isDark ? 'Beralih ke Light Mode' : 'Beralih ke Dark Mode');
        }

        if (persist) {
            try {
                localStorage.setItem('bilal-erp-theme', selectedTheme);
            } catch (error) {
                // Tema tetap dapat dipakai selama halaman terbuka meski storage diblokir.
            }
        }

        if (window.lucide) window.lucide.createIcons();
    }

    let initialTheme = root.getAttribute('data-theme') || 'dark';
    try {
        const savedTheme = localStorage.getItem('bilal-erp-theme');
        if (savedTheme === 'light' || savedTheme === 'dark') initialTheme = savedTheme;
    } catch (error) {
        // Gunakan tema default dari elemen HTML.
    }
    applyTheme(initialTheme, false);

    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            const currentTheme = root.getAttribute('data-theme') || 'dark';
            applyTheme(currentTheme === 'dark' ? 'light' : 'dark', true);
        });
    }

    if (window.lucide) window.lucide.createIcons();
});
