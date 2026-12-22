<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7f2">
    <title>Dashboard — LaporPakKades</title>
    <link rel="stylesheet" href="{{ asset('dashboard.css') }}">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar" aria-label="Navigasi utama">
            <a class="brand" href="{{ route('dashboard') }}" aria-label="LaporPakKades, beranda">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40" fill="none">
                        <path d="M20 3.5 34 9v10.2c0 8.5-5.7 14.2-14 17.3C11.7 33.4 6 27.7 6 19.2V9l14-5.5Z" fill="currentColor"/>
                        <path d="m13.2 20.1 4.4 4.4 9.3-9.3" stroke="#fff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="brand-copy"><strong>Lapor<span>Pak</span>Kades</strong><small>Ruang aspirasi warga</small></span>
            </a>

            <p class="nav-heading">MENU UTAMA</p>
            <nav class="side-nav">
                <a class="nav-link is-active" href="#dashboard" aria-current="page">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
                    <span>Dashboard</span>
                </a>
                <a class="nav-link" href="#laporan">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3.75h7l4.25 4.5v11A1.75 1.75 0 0 1 16.5 21h-9A1.75 1.75 0 0 1 5.75 19.25v-13.75A1.75 1.75 0 0 1 7.5 3.75Z"/><path d="M14 4v4.5h4.25M9 13h6M9 16.5h6"/></svg>
                    <span>Laporan saya</span>
                    <span class="nav-count">—</span>
                </a>
                <a class="nav-link" href="#panduan">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8.75"/><path d="M9.7 9.25a2.4 2.4 0 1 1 4.17 1.62c-.87.94-1.87 1.3-1.87 2.63M12 16.9h.01"/></svg>
                    <span>Pusat bantuan</span>
                </a>
            </nav>

            <div class="sidebar-spacer"></div>

            <div class="help-card">
                <span class="help-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 12a8 8 0 0 1 16 0v4a2 2 0 0 1-2 2h-2v-6h4M4 12v4a2 2 0 0 0 2 2h2v-6H4Zm8 7h2"/></svg>
                </span>
                <strong>Perlu bantuan?</strong>
                <p>Pelajari cara menyampaikan aspirasi kepada desa.</p>
                <a href="#panduan">Lihat panduan <span aria-hidden="true">→</span></a>
            </div>

            <div class="sidebar-user">
                <span class="user-avatar" aria-hidden="true">
                    @auth
                        {{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->name ?? 'W', 0, 1)) }}
                    @else
                        W
                    @endauth
                </span>
                <span class="user-copy">
                    <strong>
                        @auth
                            {{ auth()->user()->nama ?? auth()->user()->name ?? 'Warga Desa' }}
                        @else
                            Warga Desa
                        @endauth
                    </strong>
                    <small>Akun warga</small>
                </span>
                <svg class="user-menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="5" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/></svg>
            </div>
        </aside>

        <main class="main-content" id="dashboard">
            <header class="topbar">
                <div class="mobile-brand">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 40 40" fill="none"><path d="M20 3.5 34 9v10.2c0 8.5-5.7 14.2-14 17.3C11.7 33.4 6 27.7 6 19.2V9l14-5.5Z" fill="currentColor"/><path d="m13.2 20.1 4.4 4.4 9.3-9.3" stroke="#fff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <strong>Lapor<span>Pak</span>Kades</strong>
                </div>
                <div class="breadcrumb"><span>Ruang warga</span><span class="breadcrumb-separator">/</span><strong>Dashboard</strong></div>
                <div class="topbar-actions">
                    <span class="service-status"><span></span>Layanan warga</span>
                    <span class="topbar-divider" aria-hidden="true"></span>
                    <span class="topbar-date">Portal aspirasi desa</span>
                </div>
            </header>

            <div class="page-content">
                <section class="welcome-panel" aria-labelledby="welcome-title">
                    <div class="welcome-content">
                        <div class="eyebrow"><span class="eyebrow-line"></span> SUARA ANDA BERARTI</div>
                        <h1 id="welcome-title">Halo, Warga Desa <span class="wave" aria-hidden="true">✳</span></h1>
                        <p>Sampaikan aspirasi dan pantau perkembangan layanan desa dalam satu tempat.</p>
                        <a class="primary-button" href="#laporan">
                            <span>Lihat laporan saya</span>
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </a>
                    </div>
                    <div class="welcome-art" aria-hidden="true">
                        <div class="art-sun"></div>
                        <div class="art-hill art-hill-back"></div>
                        <div class="art-hill art-hill-front"></div>
                        <div class="art-home">
                            <div class="home-roof"></div>
                            <div class="home-body"><span></span><span></span><i></i></div>
                        </div>
                        <div class="art-star star-one">✳</div>
                        <div class="art-star star-two">✦</div>
                    </div>
                    <span class="welcome-orb orb-one" aria-hidden="true"></span>
                    <span class="welcome-orb orb-two" aria-hidden="true"></span>
                </section>

                <section class="summary-section" aria-labelledby="summary-title">
                    <div class="section-heading">
                        <div>
                            <p class="section-kicker">RINGKASAN</p>
                            <h2 id="summary-title">Aktivitas laporan</h2>
                        </div>
                        <span class="summary-note">Data akan tampil setelah fitur laporan tersedia</span>
                    </div>
                    <div class="summary-grid">
                        <article class="summary-card">
                            <span class="summary-icon icon-green" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M7 3.75h7l4.25 4.5v11A1.75 1.75 0 0 1 16.5 21h-9A1.75 1.75 0 0 1 5.75 19.25v-13.75A1.75 1.75 0 0 1 7.5 3.75Z"/><path d="M14 4v4.5h4.25M9 13h6M9 16.5h4"/></svg></span>
                            <span class="summary-label">Total laporan</span>
                            <strong class="summary-value">—</strong>
                            <span class="summary-caption">Menunggu fitur laporan</span>
                        </article>
                        <article class="summary-card">
                            <span class="summary-icon icon-amber" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5v5l3.25 2"/></svg></span>
                            <span class="summary-label">Dalam proses</span>
                            <strong class="summary-value">—</strong>
                            <span class="summary-caption">Status laporan akan muncul di sini</span>
                        </article>
                        <article class="summary-card">
                            <span class="summary-icon icon-blue" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m5 12.5 4.25 4.25L19.5 6.75"/><circle cx="12" cy="12" r="9"/></svg></span>
                            <span class="summary-label">Selesai ditangani</span>
                            <strong class="summary-value">—</strong>
                            <span class="summary-caption">Pantau penyelesaian secara berkala</span>
                        </article>
                    </div>
                </section>

                <div class="dashboard-grid">
                    <section class="content-card reports-card" id="laporan" aria-labelledby="reports-title">
                        <div class="card-heading">
                            <div>
                                <p class="section-kicker">RIWAYAT ANDA</p>
                                <h2 id="reports-title">Laporan terbaru</h2>
                            </div>
                            <span class="reports-note">Modul menyusul</span>
                        </div>
                        <div class="empty-state">
                            <div class="empty-illustration" aria-hidden="true">
                                <span class="empty-sun"></span>
                                <span class="empty-paper"><i></i><i></i><i></i></span>
                                <span class="empty-leaf leaf-left"></span>
                                <span class="empty-leaf leaf-right"></span>
                            </div>
                            <h3>Belum ada laporan</h3>
                            <p>Riwayat aspirasi yang Anda sampaikan akan tampil di sini.</p>
                            <span class="coming-soon"><span></span> Fitur laporan sedang disiapkan</span>
                        </div>
                    </section>

                    <section class="content-card guide-card" id="panduan" aria-labelledby="guide-title">
                        <div class="card-heading">
                            <div>
                                <p class="section-kicker">MULAI DARI SINI</p>
                                <h2 id="guide-title">Aspirasi yang jelas</h2>
                            </div>
                            <span class="guide-mark" aria-hidden="true">✳</span>
                        </div>
                        <p class="guide-intro">Informasi yang lengkap membantu perangkat desa memahami kebutuhan Anda.</p>
                        <ol class="guide-steps">
                            <li><span class="step-number">01</span><span><strong>Ceritakan masalahnya</strong><small>Jelaskan lokasi dan hal yang perlu ditangani.</small></span></li>
                            <li><span class="step-number">02</span><span><strong>Sertakan informasi pendukung</strong><small>Foto atau detail tambahan dapat memperjelas laporan.</small></span></li>
                            <li><span class="step-number">03</span><span><strong>Pantau perkembangannya</strong><small>Lihat pembaruan status melalui dashboard ini.</small></span></li>
                        </ol>
                    </section>
                </div>

                <footer class="page-footer">
                    <span>© {{ date('Y') }} LaporPakKades</span>
                    <span>Dibuat untuk mendengar suara warga.</span>
                </footer>
            </div>
        </main>
    </div>
</body>
</html>
