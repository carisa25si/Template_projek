<script>
    // menu mobile (dipakai semua halaman guest)
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');
    menuToggle.addEventListener('click', () => navLinks.classList.toggle('open'));
    navLinks.querySelectorAll('a').forEach(link => link.addEventListener('click', () => navLinks.classList.remove('open')));

    // tahun pada footer
    document.getElementById('year').textContent = new Date().getFullYear();

    // dropdown profil header guest
    const guestProfileBtn = document.getElementById('guestProfileBtn');
    const guestProfileMenu = document.getElementById('guestProfileMenu');
    if (guestProfileBtn && guestProfileMenu) {
        guestProfileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = guestProfileMenu.classList.toggle('open');
            guestProfileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        document.addEventListener('click', (e) => {
            if (!guestProfileMenu.contains(e.target) && !guestProfileBtn.contains(e.target)) {
                guestProfileMenu.classList.remove('open');
                guestProfileBtn.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                guestProfileMenu.classList.remove('open');
                guestProfileBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }
</script>

{{-- JS khusus halaman (mis. keranjang, filter produk di Home) diisi dari tiap halaman dengan push dan stack bernama scripts --}}
@stack('scripts')
