document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // ELEMEN
    // =====================================

    const sidebar  = document.getElementById('sidebar');
    const toggle   = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');
    const submenuItems = document.querySelectorAll('.submenu_item');

    if (!sidebar) return;

    // Layar kecil: menu berupa panel (class "open").
    // Layar besar: menu selalu tampil, tombol hanya melipatnya menjadi ikon (class "close").
    const mobileQuery = window.matchMedia('(max-width: 768px)');

    const isMobile = () => mobileQuery.matches;

    const isOpen = () => isMobile()
        ? sidebar.classList.contains('open')
        : !sidebar.classList.contains('close');


    // =====================================
    // BUKA / TUTUP (hanya lewat klik)
    // =====================================

    function render(open) {
        if (isMobile()) {
            sidebar.classList.toggle('open', open);
            document.body.classList.toggle('sidebar_open', open);
        } else {
            sidebar.classList.toggle('close', !open);
        }

        if (toggle) {
            toggle.setAttribute('aria-expanded', String(open));
        }
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            render(!isOpen());
        });
    }

    // Klik latar gelap atau tekan Esc menutup menu di layar kecil.
    if (backdrop) {
        backdrop.addEventListener('click', function () {
            render(false);
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && isMobile() && isOpen()) {
            render(false);
            toggle?.focus();
        }
    });

    // Hanya bereaksi saat melewati batas ukuran layar (bukan setiap resize,
    // sehingga perubahan tinggi layar/address bar HP tidak menutup menu).
    mobileQuery.addEventListener('change', function () {
        sidebar.classList.remove('open', 'close');
        document.body.classList.remove('sidebar_open');
        render(!isMobile());
    });

    render(!isMobile());


    // =====================================
    // SUBMENU
    // =====================================

    // Buka otomatis submenu jika memiliki anak yang aktif
    submenuItems.forEach(function (item) {

        const parentItem = item.closest('.item');
        const submenu = parentItem?.querySelector('.submenu');

        if (submenu && submenu.querySelector('.nav_link.active')) {
            item.classList.add('show_submenu');
        }

        item.addEventListener('click', function () {

            // Mode ikon: submenu tidak terlihat, jadi lebarkan menu dulu.
            if (!isMobile() && sidebar.classList.contains('close')) {
                render(true);
            }

            // Tutup submenu lainnya
            submenuItems.forEach(function (otherItem) {
                if (otherItem !== item) {
                    otherItem.classList.remove('show_submenu');
                }
            });

            // Buka atau tutup submenu yang diklik
            item.classList.toggle('show_submenu');

        });

    });

});
