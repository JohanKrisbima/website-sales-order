document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.classList.contains('confirm-delete-form')) {
        return;
    }

    const message = form.dataset.confirm || 'Yakin ingin menghapus data ini?';
    if (!window.confirm(message)) {
        event.preventDefault();
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const shell = document.getElementById('app-shell');
    const collapseBtn = document.getElementById('sidebar-collapse-toggle');
    const mobileBtn = document.getElementById('mobile-sidebar-toggle');
    const backdrop = document.getElementById('sidebar-backdrop');
    const searchInput = document.getElementById('sidebar-menu-search');
    const liveClock = document.getElementById('topbar-live-clock');

    if (collapseBtn && shell) {
        collapseBtn.addEventListener('click', () => {
            shell.classList.toggle('is-sidebar-collapsed');
        });
    }

    if (mobileBtn && shell) {
        mobileBtn.addEventListener('click', () => {
            shell.classList.toggle('is-mobile-sidebar-open');
        });
    }

    if (backdrop && shell) {
        backdrop.addEventListener('click', () => {
            shell.classList.remove('is-mobile-sidebar-open');
        });
    }

    if (searchInput) {
        const links = Array.from(document.querySelectorAll('.sidebar-link'));

        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim().toLowerCase();
            links.forEach((link) => {
                const text = (link.textContent || '').toLowerCase();
                link.classList.toggle('is-hidden-by-search', query !== '' && !text.includes(query));
            });
        });

        document.addEventListener('keydown', (event) => {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                searchInput.focus();
            }
        });
    }

    if (liveClock) {
        const updateClock = () => {
            const now = new Date();
            const parts = new Intl.DateTimeFormat('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            }).format(now);
            liveClock.textContent = `${parts.replace(/\./g, ':')} WIB`;
        };

        updateClock();
        window.setInterval(updateClock, 1000);
    }

    const togglePasswordBtn = document.getElementById('toggle-password-btn');
    const passwordInput = document.getElementById('password');

    if (togglePasswordBtn && passwordInput) {
        togglePasswordBtn.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            togglePasswordBtn.classList.toggle('is-visible', isHidden);
            togglePasswordBtn.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    }
});
