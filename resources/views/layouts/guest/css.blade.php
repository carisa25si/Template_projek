{{-- Font, ikon, dan style template guest (Colo Shop) --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    :root{--ink:#20201f;--muted:#777873;--accent:#d94f43;--cream:#f7f4ef;--line:#e9e6e0;--white:#fff;--green:#526b55}
    *{box-sizing:border-box;margin:0;padding:0}
    html{scroll-behavior:smooth}
    body{font-family:"DM Sans",sans-serif;color:var(--ink);background:#fff;line-height:1.6}
    a{text-decoration:none;color:inherit}
    button,input{font:inherit}
    button{cursor:pointer}
    img{display:block;width:100%;object-fit:cover}
    .container{width:min(1180px,92%);margin:auto}
    .topbar{background:var(--ink);color:#fff;font-size:12px;letter-spacing:.4px;padding:8px 0}
    .topbar .container{display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap}
    .topbar span{opacity:.9}
    header{background:#fff;position:sticky;top:0;z-index:20;border-bottom:1px solid #f0eee9}
    .nav-wrap{min-height:78px;display:flex;align-items:center;justify-content:space-between;gap:24px}
    .logo{font-size:28px;font-weight:700;letter-spacing:-1.5px}
    .logo span{color:var(--accent)}
    .nav-links{display:flex;gap:30px;list-style:none;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:1px}
    .nav-links a{transition:color .2s}.nav-links a:hover{color:var(--accent)}
    .nav-actions{display:flex;align-items:center;gap:20px}
    .icon-btn{border:0;background:none;font-size:18px;position:relative;color:var(--ink)}
    .cart-count{position:absolute;top:-10px;right:-11px;background:var(--accent);color:#fff;border-radius:50%;width:18px;height:18px;font-size:10px;display:grid;place-items:center}
    .menu-toggle{display:none}
    .hero{background:var(--cream);overflow:hidden}
    .hero-inner{min-height:520px;display:grid;grid-template-columns:1fr 1fr;align-items:center;gap:30px}
    .hero-copy{padding:55px 0}
    .eyebrow{font-size:11px;text-transform:uppercase;letter-spacing:3px;color:var(--accent);font-weight:700;margin-bottom:18px}
    h1,h2,h3{line-height:1.15}
    h1{font-family:"Playfair Display",serif;font-size:clamp(42px,5vw,68px);letter-spacing:-1.8px;max-width:580px;margin-bottom:22px}
    .hero-copy p{color:var(--muted);max-width:430px;margin-bottom:30px;font-size:15px}
    .btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;border:0;background:var(--accent);color:#fff;padding:14px 23px;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;transition:transform .2s,background .2s}
    .btn:hover{background:#b93d33;transform:translateY(-2px)}
    .hero-photo{height:450px;align-self:end;position:relative}
    .hero-photo img{height:100%;object-position:center 35%;border-radius:180px 180px 0 0}
    .hero-sticker{position:absolute;bottom:35px;left:-25px;background:#fff;border-radius:50%;width:105px;height:105px;display:grid;place-content:center;text-align:center;box-shadow:0 10px 35px #00000012;font-weight:700;font-size:13px;line-height:1.25}
    .hero-sticker strong{color:var(--accent);font-size:25px}
    .categories{padding:70px 0 25px}
    .section-head{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:28px}
    .section-head h2{font-family:"Playfair Display",serif;font-size:34px}
    .section-head p{color:var(--muted);font-size:13px;margin-top:7px}
    .text-link{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;border-bottom:1px solid var(--ink);padding-bottom:4px}
    .category-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    .category-card{height:250px;position:relative;overflow:hidden;background:#eee}
    .category-card img{height:100%;transition:transform .5s}
    .category-card:hover img{transform:scale(1.06)}
    .category-card:after{content:"";position:absolute;inset:35% 0 0;background:linear-gradient(transparent,#0009)}
    .category-label{position:absolute;z-index:1;bottom:20px;left:22px;color:#fff}
    .category-label small{font-size:10px;text-transform:uppercase;letter-spacing:2px}
    .category-label h3{font-family:"Playfair Display",serif;font-size:27px}
    .products-section{padding:65px 0 80px}
    .filters{display:flex;gap:8px;flex-wrap:wrap}
    .filter-btn{background:#fff;border:1px solid var(--line);padding:9px 16px;font-size:11px;text-transform:uppercase;letter-spacing:.7px;font-weight:700;color:var(--muted)}
    .filter-btn.active,.filter-btn:hover{background:var(--ink);border-color:var(--ink);color:#fff}
    .product-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:28px 18px}
    .product-card{min-width:0;position:relative}
    .product-image{height:285px;background:#f5f3ef;position:relative;overflow:hidden}
    .product-image img{height:100%;transition:transform .4s}
    .product-card:hover .product-image img{transform:scale(1.04)}
    .gallery-slide{display:none;width:100%;height:100%;object-fit:cover}
    .gallery-slide.active{display:block}
    .gallery-nav{position:absolute;top:50%;transform:translateY(-50%);width:30px;height:30px;border-radius:50%;border:0;background:rgba(255,255,255,.88);color:var(--ink);display:grid;place-items:center;font-size:12px;z-index:2;opacity:.9;transition:background .15s}
    .gallery-nav:hover{background:#fff}
    .gallery-nav.prev{left:10px}
    .gallery-nav.next{right:10px}
    .gallery-count{position:absolute;bottom:10px;right:10px;background:rgba(32,32,31,.72);color:#fff;font-size:10px;font-weight:700;padding:3px 8px;border-radius:999px;z-index:2}
    .gallery-dots{position:absolute;bottom:12px;left:50%;transform:translateX(-50%);display:flex;gap:5px;z-index:2}
    .gallery-dot{width:7px;height:7px;border-radius:50%;border:0;padding:0;background:rgba(255,255,255,.6)}
    .gallery-dot.active{background:var(--accent);transform:scale(1.15)}
    .tag{position:absolute;top:12px;left:12px;background:var(--accent);color:#fff;padding:5px 9px;font-size:10px;text-transform:uppercase;letter-spacing:.6px;font-weight:700}
    .tag.new{background:var(--green)}
    .heart{position:absolute;right:12px;top:12px;width:34px;height:34px;border:0;border-radius:50%;background:#ffffffdf;color:#333}
    .heart.active{color:var(--accent)}
    .product-info{padding:14px 2px 0}
    .product-type{font-size:10px;text-transform:uppercase;letter-spacing:1.3px;color:var(--muted)}
    .product-name{font-size:14px;font-weight:600;margin:5px 0 7px;line-height:1.4}
    .price{font-size:14px;font-weight:700}
    .old-price{font-size:12px;color:#999;text-decoration:line-through;margin-left:8px;font-weight:400}
    .add-btn{width:100%;margin-top:13px;padding:11px;border:1px solid var(--ink);background:#fff;font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;transition:.2s}
    .add-btn:hover{background:var(--ink);color:#fff}
    .deal{background:#f1eee8;padding:58px 0}
    .deal-inner{display:grid;grid-template-columns:1fr 1fr;align-items:center;gap:45px}
    .deal-photo{height:340px}
    .deal-photo img{height:100%;object-position:center 40%}
    .deal-copy h2{font-family:"Playfair Display",serif;font-size:clamp(32px,4vw,46px);margin-bottom:15px}
    .deal-copy p{color:var(--muted);font-size:14px;margin-bottom:22px;max-width:430px}
    .countdown{display:flex;gap:10px;margin:0 0 27px}
    .time-box{background:#fff;min-width:68px;text-align:center;padding:11px 8px}
    .time-box strong{display:block;font-size:22px}
    .time-box span{font-size:9px;text-transform:uppercase;letter-spacing:1px;color:var(--muted)}
    .benefits{padding:35px 0;border-bottom:1px solid var(--line)}
    .benefit-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:22px}
    .benefit{display:flex;gap:14px;align-items:center}
    .benefit i{font-size:22px;color:var(--accent);width:28px;text-align:center}
    .benefit strong{display:block;font-size:12px;text-transform:uppercase;letter-spacing:.5px}
    .benefit span{display:block;color:var(--muted);font-size:11px;margin-top:3px}
    .newsletter{padding:55px 0;background:var(--ink);color:#fff}
    .newsletter-inner{display:flex;align-items:center;justify-content:space-between;gap:35px}
    .newsletter h2{font-family:"Playfair Display",serif;font-size:30px;margin-bottom:8px}
    .newsletter p{color:#c9c9c4;font-size:13px}
    .newsletter-form{display:flex;width:min(450px,100%);border-bottom:1px solid #8b8b85}
    .newsletter-form input{background:transparent;border:0;outline:0;color:#fff;padding:13px 4px;flex:1;min-width:0}
    .newsletter-form input::placeholder{color:#aaa}
    .newsletter-form button{background:transparent;color:#fff;border:0;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:1px;padding:0 4px}
    footer{padding:32px 0}
    .footer-inner{display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap}
    .footer-copy{color:var(--muted);font-size:11px}
    .socials{display:flex;gap:16px;color:#555}
    .socials a:hover{color:var(--accent)}
    .toast{position:fixed;bottom:22px;right:22px;background:var(--ink);color:#fff;padding:13px 18px;font-size:13px;z-index:50;opacity:0;transform:translateY(10px);transition:.25s;pointer-events:none}
    .toast.show{opacity:1;transform:translateY(0)}
    @media(max-width:900px){
      .nav-links{gap:15px}.hero-inner{min-height:450px}.hero-photo{height:390px}
      .product-grid{grid-template-columns:repeat(3,1fr)}.product-image{height:260px}
      .benefit-grid{grid-template-columns:repeat(2,1fr)}
    }
    @media(max-width:680px){
      .topbar .container{justify-content:center;text-align:center}
      .nav-wrap{min-height:68px}.menu-toggle{display:block}.nav-links{display:none;position:absolute;top:68px;left:0;right:0;background:#fff;padding:20px 5%;border-bottom:1px solid var(--line);flex-direction:column;gap:17px}
      .nav-links.open{display:flex}.nav-actions{gap:15px}.logo{font-size:25px}
      .hero-inner{grid-template-columns:1fr;gap:0;padding-top:35px}.hero-copy{padding:10px 0 30px}
      h1{font-size:43px}.hero-photo{height:330px;width:85%;margin-left:auto}
      .hero-sticker{width:85px;height:85px;left:-20px;bottom:20px}.hero-sticker strong{font-size:21px}
      .categories{padding-top:48px}.section-head{align-items:flex-start;flex-direction:column}.section-head h2{font-size:30px}
      .category-grid{grid-template-columns:1fr;gap:13px}.category-card{height:220px}
      .products-section{padding:45px 0 55px}.product-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:25px 12px}.product-image{height:clamp(170px,55vw,260px)}
      .product-name{font-size:12px}.price{font-size:13px}.add-btn{font-size:9px;padding:10px 5px}
      .deal-inner{grid-template-columns:1fr;gap:28px}.deal-photo{height:260px}.deal{padding:42px 0}
      .newsletter-inner{align-items:flex-start;flex-direction:column;gap:22px}.newsletter-form{width:100%}
      .benefit-grid{gap:20px 12px}.benefit{align-items:flex-start;gap:9px}.benefit i{font-size:18px;width:22px}.benefit strong{font-size:10px}.benefit span{font-size:10px}
      .footer-inner{justify-content:center;text-align:center;flex-direction:column}
    }

    /* ===== tambahan: halaman Login & Register, alert, tombol header ===== */
    .nav-auth{display:flex;align-items:center;gap:12px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px}
    .nav-auth a:hover{color:var(--accent)}
    .btn-sm{padding:9px 16px}
    .flash-wrap{padding-top:20px}
    .alert{padding:13px 16px;margin-bottom:18px;font-size:14px;border:1px solid;display:flex;gap:10px;align-items:flex-start}
    .alert-success{background:#edf5ee;border-color:#c5dcc8;color:#2f5d36}
    .alert-danger{background:#fdeceb;border-color:#f3c3be;color:#a63229}
    .auth-section{background:var(--cream);padding:60px 0 80px;min-height:520px}
    .auth-card{max-width:440px;margin:auto;background:#fff;border:1px solid var(--line);padding:38px 36px}
    .auth-card h1{font-size:34px;margin-bottom:6px}
    .auth-card .sub{color:var(--muted);font-size:14px;margin-bottom:26px}
    .form-group{margin-bottom:18px}
    .form-group label{display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;margin-bottom:7px}
    .form-control{width:100%;padding:12px 14px;border:1px solid var(--line);background:#fff;font-size:14px;outline:none}
    .form-control:focus{border-color:var(--ink)}
    .form-control.is-invalid{border-color:var(--accent)}
    .invalid-text{color:var(--accent);font-size:12px;margin-top:6px}
    .btn-block{width:100%}
    .auth-divider{display:flex;align-items:center;gap:12px;margin:18px 0;color:var(--muted);font-size:12px;text-transform:uppercase;letter-spacing:.8px}
    .auth-divider:before,.auth-divider:after{content:"";flex:1;height:1px;background:var(--line)}
    .btn-google{background:#fff;color:var(--ink);border:1px solid var(--line)}
    .btn-google:hover{background:#f5f4f0;color:var(--ink)}
    .auth-foot{text-align:center;font-size:13px;color:var(--muted);margin-top:22px}
    .auth-foot a{color:var(--accent);font-weight:700}

    /* ===== tambahan: dropdown profil & notifikasi di header guest ===== */
    .bell-btn{position:relative;display:inline-flex;align-items:center;justify-content:center;font-size:18px;color:#111827}
    .notif-dot{position:absolute;top:-2px;right:-3px;width:8px;height:8px;border-radius:50%;background:#dc2626;border:1.5px solid #fff}
    .profile-dropdown-wrap{position:relative}
    .profile-trigger-btn{display:inline-flex;align-items:center;gap:9px;background:transparent;border:0;padding:4px 6px;border-radius:999px;color:#111827;font-size:14px;font-weight:600}
    .profile-trigger-btn:hover{background:#f5f4f0}
    .profile-avatar-img{width:32px;height:32px;border-radius:50%;object-fit:cover;border:1px solid var(--line)}
    .profile-name{max-width:140px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .profile-menu{display:none;position:absolute;right:0;top:calc(100% + 10px);min-width:240px;background:#fff;border:1px solid #eef0f4;border-radius:12px;box-shadow:0 12px 30px rgba(15,23,42,.12);padding:8px 0;z-index:100}
    .profile-menu.open{display:block}
    .profile-menu-item{display:flex;align-items:center;gap:11px;width:100%;padding:10px 18px;background:transparent;border:0;text-align:left;font-size:14px;color:#374151;transition:background .15s}
    .profile-menu-item i{width:18px;text-align:center;color:#9ca3af;font-size:15px}
    a.profile-menu-item:hover,button.profile-menu-item:hover{background:#f8fafc}
    .profile-menu-meta{cursor:default;color:#4b5563;font-size:13px;word-break:break-all}
    .profile-menu-divider{height:1px;background:#eef0f4;margin:6px 0}
    .profile-logout-form{margin:0}
    .profile-menu-logout{color:#dc2626;font-weight:600}
    .profile-menu-logout i{color:#dc2626}
    .profile-card{max-width:680px;margin:auto;background:#fff;border:1px solid var(--line);padding:34px 36px}
    .profile-card-head{display:flex;align-items:center;gap:16px;padding-bottom:20px;margin-bottom:24px;border-bottom:1px solid var(--line)}
    .profile-role-badge{display:inline-block;margin-top:4px;padding:3px 10px;border-radius:999px;background:#f3f4f6;color:#374151;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px}
    @media(max-width:680px){.profile-name{display:none}}
  </style>
