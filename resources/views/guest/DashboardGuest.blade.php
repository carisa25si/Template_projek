@extends('layouts.guest.app')

@section('title', 'Home')

@section('content')
  <main>
    <section class="hero" id="home">
      <div class="container hero-inner">
        <div class="hero-copy">
          <div class="eyebrow">Koleksi pilihan · 2026</div>
          <h1>Temukan gaya yang bercerita tentangmu.</h1>
          <p>Pilihan fashion dan lifestyle yang dirancang untuk menemani setiap momen. Simpel, nyaman, dan selalu percaya diri.</p>
          <a href="#products" class="btn">Belanja sekarang <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="hero-photo">
          <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=900&q=85" alt="Koleksi fashion modern">
          <div class="hero-sticker">NEW<br><strong>30%</strong><br>OFF</div>
        </div>
      </div>
    </section>

    <section class="categories container" id="categories">
      <div class="section-head"><div><h2>Belanja berdasarkan kategori</h2><p>Pilih koleksi yang paling cocok dengan gayamu.</p></div><a href="#products" class="text-link">Lihat semua <i class="fa-solid fa-arrow-right"></i></a></div>
      <div class="category-grid">
        {{-- Partial: tiap kategori dari Query Builder (GuestController) --}}
        @forelse ($kategoris as $kategori)
          @include('guest.partials._kategori-card', ['kategori' => $kategori])
        @empty
          <p>Belum ada kategori. Tambahkan lewat menu Kategori di halaman admin.</p>
        @endforelse
      </div>
    </section>

    <section class="products-section container" id="products">
      <div class="section-head"><div><h2>Produk pilihan</h2><p>Favorit pelanggan, siap melengkapi penampilanmu.</p></div>
        @include('guest.partials._produk-filter')
      </div>
      @include('guest.partials._produk-cari')
      <div class="product-grid" id="productGrid">
        {{-- Partial: tiap produk dari Eloquent (GuestController) --}}
        @forelse ($produks as $item)
          @include('guest.partials._produk-card', ['item' => $item])
        @empty
          <p>Produk tidak ditemukan.</p>
        @endforelse
      </div>
      @include('guest.partials._pagination', ['paginator' => $produks])
    </section>

    <section class="deal" id="deal"><div class="container deal-inner">
      <div class="deal-photo"><img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=900&q=85" alt="Promo koleksi fashion"></div>
      <div class="deal-copy"><div class="eyebrow">Penawaran spesial</div><h2>Deal of the week</h2><p>Waktunya memperbarui koleksi favoritmu. Nikmati penawaran pilihan sebelum waktunya berakhir.</p>
        <div class="countdown"><div class="time-box"><strong id="days">03</strong><span>Hari</span></div><div class="time-box"><strong id="hours">12</strong><span>Jam</span></div><div class="time-box"><strong id="minutes">45</strong><span>Menit</span></div><div class="time-box"><strong id="seconds">00</strong><span>Detik</span></div></div>
        <a href="#products" class="btn">Lihat promo <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div></section>

    <section class="benefits"><div class="container benefit-grid">
      <div class="benefit"><i class="fa-solid fa-truck-fast"></i><div><strong>Pengiriman cepat</strong><span>Pesanan sampai dengan aman</span></div></div>
      <div class="benefit"><i class="fa-solid fa-wallet"></i><div><strong>Pembayaran mudah</strong><span>Metode pembayaran praktis</span></div></div>
      <div class="benefit"><i class="fa-solid fa-rotate-left"></i><div><strong>Retur mudah</strong><span>Bantuan untuk produk bermasalah</span></div></div>
      <div class="benefit"><i class="fa-solid fa-headset"></i><div><strong>Layanan pelanggan</strong><span>Kami siap membantu kamu</span></div></div>
    </div></section>

    <section class="newsletter" id="contact"><div class="container newsletter-inner">
      <div><h2>Jangan lewatkan kabar terbaru.</h2><p>Daftar newsletter untuk info koleksi baru dan promo spesial.</p></div>
      <form class="newsletter-form" id="newsletterForm"><input type="email" id="email" placeholder="Masukkan email kamu" aria-label="Alamat email" required><button type="submit">Berlangganan <i class="fa-solid fa-arrow-right"></i></button></form>
    </div></section>
  </main>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
<script>

    let cart = 0;
    const cartCount = document.getElementById('cartCount');
    const toast = document.getElementById('toast');
    let toastTimer;
    function showToast(message) {
      toast.textContent = message;
      toast.classList.add('show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => toast.classList.remove('show'), 2300);
    }
    document.querySelectorAll('.add-btn').forEach(button => {
      button.addEventListener('click', () => {
        cart++;
        cartCount.textContent = cart;
        showToast('Produk berhasil ditambahkan ke keranjang!');
      });
    });
    document.querySelectorAll('.heart').forEach(button => {
      button.addEventListener('click', () => {
        button.classList.toggle('active');
        const icon = button.querySelector('i');
        icon.classList.toggle('fa-regular');
        icon.classList.toggle('fa-solid');
      });
    });

    // Slider multi-gambar pada kartu produk guest
    document.querySelectorAll('[data-gallery]').forEach(gallery => {
      const slides = gallery.querySelectorAll('.gallery-slide');
      if (slides.length <= 1) return;
      const dots = gallery.querySelectorAll('[data-gallery-dot]');
      const counter = gallery.querySelector('[data-gallery-count]');
      let current = 0;

      function showSlide(nextIdx) {
        current = (nextIdx + slides.length) % slides.length;
        slides.forEach((s, i) => s.classList.toggle('active', i === current));
        dots.forEach((d, i) => d.classList.toggle('active', i === current));
        if (counter) counter.textContent = `${current + 1}/${slides.length}`;
      }

      gallery.querySelector('[data-gallery-prev]')?.addEventListener('click', () => showSlide(current - 1));
      gallery.querySelector('[data-gallery-next]')?.addEventListener('click', () => showSlide(current + 1));
      dots.forEach(dot => dot.addEventListener('click', () => showSlide(Number(dot.dataset.galleryDot))));
    });
    document.getElementById('newsletterForm').addEventListener('submit', event => {
      event.preventDefault();
      showToast('Terima kasih! Email kamu sudah tercatat untuk demo ini.');
      event.target.reset();
    });

    // Countdown demo: menghitung mundur selama 3 hari dari saat halaman dibuka.
    let endTime = Date.now() + 3 * 24 * 60 * 60 * 1000;
    function updateCountdown() {
      let remaining = Math.max(0, endTime - Date.now());
      const days = Math.floor(remaining / 86400000);
      const hours = Math.floor((remaining % 86400000) / 3600000);
      const minutes = Math.floor((remaining % 3600000) / 60000);
      const seconds = Math.floor((remaining % 60000) / 1000);
      document.getElementById('days').textContent = String(days).padStart(2, '0');
      document.getElementById('hours').textContent = String(hours).padStart(2, '0');
      document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
      document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);
</script>
@endpush
