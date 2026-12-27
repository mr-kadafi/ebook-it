const adminBody = document.body;
const adminSidebarToggle = document.getElementById('sidebarToggle');
const adminSidebarOverlay = document.getElementById('sidebarOverlay');
const adminLogoutButton = document.getElementById('logoutButton');

adminSidebarToggle.setAttribute('aria-expanded', window.innerWidth > 767 ? 'true' : 'false');

adminSidebarToggle.addEventListener('click', function () {
    if (window.innerWidth <= 767) {
        adminBody.classList.toggle('sidebar-open');
        adminSidebarToggle.setAttribute(
            'aria-expanded',
            adminBody.classList.contains('sidebar-open') ? 'true' : 'false'
        );
    } else {
        adminBody.classList.toggle('sidebar-mini');
        adminSidebarToggle.setAttribute(
            'aria-expanded',
            adminBody.classList.contains('sidebar-mini') ? 'false' : 'true'
        );
    }
});

adminSidebarOverlay.addEventListener('click', function () {
    adminBody.classList.remove('sidebar-open');
    adminSidebarToggle.setAttribute('aria-expanded', 'false');
});

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        adminBody.classList.remove('sidebar-open');
        adminSidebarToggle.setAttribute('aria-expanded', 'false');
    }
});

window.addEventListener('resize', function () {
    if (window.innerWidth > 767) {
        adminBody.classList.remove('sidebar-open');
        adminSidebarToggle.setAttribute(
            'aria-expanded',
            adminBody.classList.contains('sidebar-mini') ? 'false' : 'true'
        );
    } else {
        adminSidebarToggle.setAttribute(
            'aria-expanded',
            adminBody.classList.contains('sidebar-open') ? 'true' : 'false'
        );
    }
});

adminLogoutButton.addEventListener('click', function (event) {
    event.preventDefault();

    const logoutUrl = this.href;

    Swal.fire({
        title: 'Konfirmasi Logout',
        text: 'Apakah Anda yakin ingin keluar dari EBook-IT?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#10233F',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = logoutUrl;
        }
    });
});
