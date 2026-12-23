<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Helpdesk IT Support</title>
    <style>
        :root {
            --green: #0d6b49;
            --green-dark: #075c3d;
            --mint: #c7ddcf;
            --ink: #172033;
            --muted: #667085;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; background: #fff; color: var(--ink); font-family: Arial, Helvetica, sans-serif; }
        a { color: inherit; }
        .site-header { height: 80px; display: flex; align-items: center; }
        .header-inner { width: min(1280px, calc(100% - 64px)); margin: 0 auto; display: flex; align-items: center; justify-content: space-between; }
        .brand { display: flex; align-items: center; gap: 11px; text-decoration: none; }
        .brand-logo { width: 98px; height: 44px; display: flex; align-items: center; justify-content: center; color: #18a83a; font-size: 26px; font-weight: 900; letter-spacing: -2px; font-style: italic; }
        .brand-logo small { display: block; font-size: 5px; letter-spacing: 0; color: #263238; font-style: normal; text-align: center; margin-top: -3px; }
        .brand-title { border-left: 1px solid #e6e8eb; padding-left: 12px; line-height: 1.05; }
        .brand-title strong { display: block; font-size: 20px; letter-spacing: -.5px; }
        .brand-title span { display: block; color: var(--green); font-size: 12px; margin-top: 4px; }
        .nav { display: flex; align-items: center; gap: 35px; font-size: 16px; color: #667085; }
        .nav a { text-decoration: none; }
        .nav a:hover { color: var(--green); }
        .nav-cta { color: #fff !important; background: var(--green); padding: 11px 20px; border-radius: 10px; font-size: 13px; font-weight: 800; letter-spacing: .7px; }
        .nav-login { color: var(--green); font-weight: 700; }
        .hero { width: min(1280px, calc(100% - 64px)); min-height: 625px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: 28px; padding: 34px 0 36px; }
        .hero-copy { padding-bottom: 20px; }
        .hero h1 { margin: 0; color: var(--green); font-size: clamp(52px, 5.1vw, 80px); line-height: .98; letter-spacing: -2px; font-weight: 800; }
        .hero h2 { margin: 28px 0 13px; color: var(--green); font-size: clamp(25px, 2.35vw, 34px); line-height: 1.2; letter-spacing: -.7px; }
        .hero p { max-width: 640px; margin: 0; font-size: 18px; line-height: 1.35; }
        .hero-button { display: inline-block; margin-top: 38px; padding: 16px 43px; border-radius: 10px; background: var(--green); color: #fff; text-decoration: none; font-weight: 800; font-size: 15px; letter-spacing: 1px; }
        .hero-button:hover, .submit:hover { background: var(--green-dark); }
        .hero-art { position: relative; width: 100%; min-height: 470px; display: grid; place-items: center; }
        .art-outer { position: absolute; width: min(515px, 88%); aspect-ratio: 1; border-radius: 50%; background: var(--mint); }
        .art-inner { position: absolute; width: 77%; aspect-ratio: 1; border-radius: 50%; background: var(--green); }
        .art-dot { position: absolute; width: 66px; height: 66px; right: 2%; top: 4%; border-radius: 50%; background: var(--mint); }
        .art-dot-small { position: absolute; width: 35px; height: 35px; left: 3%; bottom: 17%; border-radius: 50%; background: var(--mint); }
        .art-card { position: relative; z-index: 2; width: 210px; min-height: 267px; margin-top: -5px; padding: 30px 27px; background: #fff; box-shadow: 0 8px 24px rgba(16,24,40,.09); }
        .art-card h3 { margin: 0 0 18px; color: var(--green); font-size: 22px; }
        .art-pill { display: block; width: fit-content; min-width: 91px; margin: 0 0 13px; padding: 8px 14px; border-radius: 20px; background: var(--mint); color: var(--green); font-size: 14px; }
        .art-send { display: inline-block; margin-top: 1px; padding: 10px 19px; border-radius: 20px; background: var(--green); color: #fff; font-size: 13px; font-weight: 800; letter-spacing: .4px; }
        .categories { width: min(1280px, calc(100% - 64px)); margin: 11px auto 0; padding: 56px; border-radius: 10px; background: var(--green); }
        .categories h2 { margin: 0 0 32px; color: #fff; font-size: 30px; letter-spacing: -.6px; }
        .category-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .category { min-height: 179px; padding: 32px; border-radius: 4px; background: var(--mint); color: var(--green); }
        .category svg { width: 40px; height: 40px; margin-bottom: 12px; stroke: var(--green); stroke-width: 2.5; fill: none; }
        .category h3 { margin: 0 0 8px; font-size: 24px; }
        .category p { margin: 0; font-size: 15px; color: #237b5c; }
        footer { padding: 72px 20px 25px; text-align: center; color: var(--muted); font-size: 13px; }
        .mobile-toggle { display: none; }
        @media (max-width: 800px) {
            .header-inner, .hero, .categories { width: min(100% - 32px, 600px); }
            .site-header { height: 72px; }
            .brand-logo { width: 68px; font-size: 21px; }
            .brand-title strong { font-size: 15px; }
            .brand-title span { font-size: 9px; }
            .nav { display: none; }
            .mobile-toggle { display: block; border: 0; background: transparent; color: var(--green); font-size: 25px; }
            .hero { display: flex; flex-direction: column; align-items: stretch; min-height: auto; padding-top: 60px; }
            .hero h1 { font-size: 54px; }
            .hero h2 { font-size: 26px; margin-top: 20px; }
            .hero p { font-size: 16px; }
            .hero-art { min-height: 390px; margin-top: 15px; }
            .art-outer { width: 340px; }
            .categories { padding: 32px 24px; }
            .categories h2 { font-size: 25px; }
            .category-grid { grid-template-columns: 1fr; gap: 14px; }
            .category { min-height: 145px; padding: 25px; }
            footer { padding-top: 45px; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="{{ url('/') }}" class="brand" aria-label="Helpdesk IT Support">
                <div class="brand-logo">VOST<small>RS RUMAH SEHAT TERPADU</small></div>
                <div class="brand-title"><strong>HELPDESK IT</strong><span>Solusi cepat kendala IT Anda</span></div>
            </a>
            <nav class="nav">
                <a href="{{ url('/') }}">Beranda</a>
                <a href="#jenis-kendala">Jenis Kendala</a>
                <a class="nav-cta" href="{{ route('tickets.create') }}">LAPOR KENDALA</a>
            </nav>
            <button class="mobile-toggle" aria-label="Buka menu">☰</button>
        </div>
    </header>
    <main>
        <section class="hero">
            <div class="hero-copy">
                <h1>HELPDESK IT</h1>
                <h2>Layanan Pelaporan Kendala IT untuk Pegawai</h2>
                <p>Laporkan kendala hardware, software, jaringan, dan printer. Tim IT Support akan menindaklanjuti laporan Anda.</p>
                <a class="hero-button" href="{{ route('tickets.create') }}">LAPOR KENDALA</a>
            </div>
            <div class="hero-art" aria-hidden="true">
                <div class="art-outer"></div><div class="art-inner"></div><div class="art-dot"></div><div class="art-dot-small"></div>
                <div class="art-card"><h3>Lapor Kendala</h3><span class="art-pill">Hardware</span><span class="art-pill">Software</span><span class="art-pill">Jaringan</span><span class="art-send">KIRIM</span></div>
            </div>
        </section>
        <section id="jenis-kendala" class="categories">
            <h2>Jenis kendala yang dapat dilaporkan</h2>
            <div class="category-grid">
                <article class="category"><svg viewBox="0 0 24 24"><path d="m8 9-4 3 4 3M16 9l4 3-4 3M14 6l-4 12"/></svg><h3>Software</h3><p>Aplikasi dan sistem</p></article>
                <article class="category"><svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="12" rx="1"/><path d="M8 21h8M12 15v6"/></svg><h3>Hardware</h3><p>Laptop, PC, dan perangkat</p></article>
                <article class="category"><svg viewBox="0 0 24 24"><path d="M3 9a13 13 0 0 1 18 0M6 12a9 9 0 0 1 12 0M9 15a5 5 0 0 1 6 0M12 19h.01"/></svg><h3>Jaringan</h3><p>Wi-Fi dan koneksi</p></article>
            </div>
        </section>
    </main>
    <footer>© {{ date('Y') }} Helpdesk IT Support</footer>
</body>
</html>
