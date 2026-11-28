document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // 1. MENGAMBIL ELEMEN SIDEBAR
    // =====================================

    const sidebar = document.querySelector('.sidebar');

    const sidebarOpen = document.querySelector('#sidebarOpen');

    const sidebarClose = document.querySelector('.collapse_sidebar');

    const sidebarExpand = document.querySelector('.expand_sidebar');

    const submenuItems = document.querySelectorAll('.submenu_item');


    // Pastikan sidebar tersedia
    if (!sidebar) return;


    // =====================================
    // 2. TOMBOL MEMBUKA SIDEBAR
    // =====================================

    if (sidebarOpen) {
        sidebarOpen.addEventListener('click', function () {
            sidebar.classList.toggle('close');
        });
    }


    // =====================================
    // 3. TOMBOL COLLAPSE SIDEBAR
    // =====================================

    if (sidebarClose) {
        sidebarClose.addEventListener('click', function () {
            sidebar.classList.add('close', 'hoverable');
        });
    }


    // =====================================
    // 4. TOMBOL EXPAND SIDEBAR
    // =====================================

    if (sidebarExpand) {
        sidebarExpand.addEventListener('click', function () {
            sidebar.classList.remove('close', 'hoverable');
        });
    }


    // =====================================
    // 5. EFEK HOVER SIDEBAR
    // =====================================

    sidebar.addEventListener('mouseenter', function () {

        if (sidebar.classList.contains('hoverable')) {
            sidebar.classList.remove('close');
        }

    });

    sidebar.addEventListener('mouseleave', function () {

        if (sidebar.classList.contains('hoverable')) {
            sidebar.classList.add('close');
        }

    });


    // =====================================
    // 6. SUBMENU
    // =====================================

    // Buka otomatis submenu jika memiliki anak yang aktif
    submenuItems.forEach(function (item) {

        const parentItem = item.closest('.item');
        const submenu = parentItem?.querySelector('.submenu');

        if (submenu && submenu.querySelector('.nav_link.active')) {
            item.classList.add('show_submenu');
        }

        item.addEventListener('click', function () {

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


    // =====================================
    // 7. RESPONSIVE SIDEBAR
    // =====================================

    function checkScreenSize() {

        if (window.innerWidth < 768) {
            sidebar.classList.add('close');
            sidebar.classList.remove('hoverable');
        } else {
            sidebar.classList.remove('close', 'hoverable');
        }

    }

    checkScreenSize();

    window.addEventListener('resize', checkScreenSize);

});
