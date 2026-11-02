<script>
    // menu mobile (dipakai semua halaman guest)
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');
    menuToggle.addEventListener('click', () => navLinks.classList.toggle('open'));
    navLinks.querySelectorAll('a').forEach(link => link.addEventListener('click', () => navLinks.classList.remove('open')));

    // tahun pada footer
    document.getElementById('year').textContent = new Date().getFullYear();
</script>

{{-- JS khusus halaman (mis. keranjang, filter produk di Home) diisi dari tiap halaman dengan push dan stack bernama scripts --}}
@stack('scripts')
