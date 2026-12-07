<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Geospasial SDA — Sumber Daya Air Terpadu</title>
    
    <link rel="shortcut icon" href="{{ asset('logo.png') }}" type="image/x-icon" />

    {{-- Bootstrap 5 & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

    {{-- Google Maps API --}}
    @if(!empty($apiKey))
    <script src="https://maps.googleapis.com/maps/api/js?key={{ $apiKey }}&v=3.65"></script>
    @endif

    <style>
        :root {
            --pu-navy: #07213d;
            --pu-blue: #0b3a6b;
            --pu-gold: #f59e0b;
            --color-irigasi: #198754;
            --color-airbaku: #0284c7;
            --color-drainase: #ea580c;
            --color-banjir: #dc2626;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* ── Header Navbar ───────────────────────── */
        .portal-navbar {
            background-color: var(--pu-navy);
            border-bottom: 2px solid var(--pu-gold);
            padding: 0.5rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1050;
            box-shadow: 0 4px 15px rgba(0,0,0,0.25);
        }

        .portal-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
        }

        .portal-brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }

        .portal-brand .brand-title {
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            line-height: 1.2;
        }

        .portal-brand .brand-subtitle {
            font-size: 0.72rem;
            color: #94a3b8;
            font-weight: 400;
        }

        .nav-link-custom {
            color: #cbd5e1;
            font-size: 0.82rem;
            font-weight: 500;
            padding: 0.45rem 0.85rem !important;
            border-radius: 6px;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .nav-link-custom:hover {
            color: #fff;
            background-color: rgba(255,255,255,0.1);
        }

        .nav-link-custom.active {
            color: #fff;
            background-color: #0d6efd;
            font-weight: 600;
        }

        /* ── Hero Section ────────────────────────── */
        .hero-section {
            background: linear-gradient(135deg, rgba(7, 33, 61, 0.95) 0%, rgba(11, 58, 107, 0.88) 100%), 
                        url('{{ asset("images/sda/hero-dam-indonesia.svg") }}');
            background-size: cover;
            background-position: center;
            min-height: 380px;
            display: flex;
            align-items: center;
            position: relative;
            color: #fff;
            padding: 3rem 1.5rem;
        }

        .hero-title {
            font-size: 2.1rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.5);
            line-height: 1.2;
        }

        .hero-subtags {
            font-size: 1.05rem;
            font-weight: 600;
            color: #93c5fd;
            margin-bottom: 0.8rem;
            letter-spacing: 0.5px;
        }

        .hero-desc {
            font-size: 0.92rem;
            color: #e2e8f0;
            max-width: 620px;
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }

        /* ── 4 KPI Stat Cards ────────────────────── */
        .kpi-container {
            margin-top: -45px;
            position: relative;
            z-index: 20;
        }

        .kpi-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.15rem 1.25rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }

        .kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.12);
        }

        .kpi-icon {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .kpi-info .kpi-label {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 2px;
        }

        .kpi-info .kpi-number {
            font-size: 1.65rem;
            font-weight: 800;
            line-height: 1.1;
            color: #0f172a;
        }

        .kpi-info .kpi-unit {
            font-size: 0.82rem;
            font-weight: 500;
            color: #64748b;
            margin-left: 3px;
        }

        .kpi-link {
            font-size: 0.74rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 4px;
        }

        /* ── 4 Pilar Cards + Peta Grid ───────────── */
        .pilar-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            height: 100%;
            transition: all 0.2s;
        }

        .pilar-card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .pilar-header {
            padding: 8px 14px;
            color: #fff;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .pilar-img {
            width: 100%;
            height: 110px;
            object-fit: cover;
            border-bottom: 1px solid #e2e8f0;
        }

        .pilar-body {
            padding: 12px 14px;
            flex: 1;
        }

        .pilar-list {
            list-style: none;
            padding: 0;
            margin: 0;
            font-size: 0.75rem;
            color: #475569;
        }

        .pilar-list li {
            position: relative;
            padding-left: 14px;
            margin-bottom: 4px;
        }

        .pilar-list li::before {
            content: "•";
            position: absolute;
            left: 0;
            color: #94a3b8;
            font-weight: bold;
        }

        .pilar-footer {
            padding: 8px 14px 12px;
        }

        .btn-pilar {
            width: 100%;
            font-size: 0.78rem;
            font-weight: 600;
            border-radius: 6px;
            padding: 6px 10px;
            color: #fff;
            text-align: center;
            text-decoration: none;
            display: block;
            border: none;
            transition: opacity 0.2s;
        }

        .btn-pilar:hover {
            opacity: 0.9;
            color: #fff;
        }

        /* ── Peta Interaktif Card ────────────────── */
        .map-interactive-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .map-card-header {
            background: #0f2540;
            color: #fff;
            padding: 8px 14px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        #portalMiniMap {
            width: 100%;
            height: 100%;
            min-height: 250px;
            border-radius: 8px;
        }

        /* ── Charts & Feed Section ───────────────── */
        .chart-box {
            background: #fff;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            height: 100%;
        }

        .chart-title {
            font-size: 0.78rem;
            font-weight: 700;
            color: #334155;
            text-align: center;
            margin-bottom: 0.75rem;
        }

        .news-item {
            display: flex;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            align-items: flex-start;
        }

        .news-item:last-child {
            border-bottom: none;
        }

        .news-img {
            width: 70px;
            height: 50px;
            border-radius: 6px;
            object-fit: cover;
            flex-shrink: 0;
            border: 1px solid #e2e8f0;
        }

        .news-content h6 {
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 2px;
            line-height: 1.3;
            color: #1e293b;
        }

        .news-content p {
            font-size: 0.72rem;
            color: #64748b;
            margin-bottom: 2px;
            line-height: 1.2;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-content small {
            font-size: 0.68rem;
            color: #94a3b8;
        }

        /* ── Footer ──────────────────────────────── */
        .portal-footer {
            background-color: #071b30;
            color: #94a3b8;
            font-size: 0.75rem;
            padding: 1.2rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .portal-footer a {
            color: #cbd5e1;
            text-decoration: none;
            margin-left: 14px;
        }

        .portal-footer a:hover {
            color: #fff;
        }
    </style>
</head>
<body>

{{-- ── 1. NAVBAR / HEADER ──────────────────────────────── --}}
<header class="portal-navbar">
    <div class="container-fluid px-lg-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        {{-- Brand Logo --}}
        <a href="{{ route('portal') }}" class="portal-brand">
            <img src="{{ asset('logo.png') }}" alt="Logo GE" />
            <div>
                <div class="brand-title">Sistem Informasi Geospasial SDA</div>
                <div class="brand-subtitle">Sumber Daya Air Terpadu</div>
            </div>
        </a>

        {{-- Nav Menu Items --}}
        <nav class="d-flex align-items-center flex-wrap gap-1">
            <a href="{{ route('portal') }}" class="nav-link-custom active">
                <i class="bi bi-house-door"></i> Beranda
            </a>
            <a href="{{ route('projects.index') }}" class="nav-link-custom">
                <i class="bi bi-flower1"></i> Daerah Irigasi
            </a>
            <a href="#sektor-airbaku" class="nav-link-custom" onclick="alertPilar('Air Baku')">
                <i class="bi bi-droplet"></i> Air Baku
            </a>
            <a href="#sektor-drainase" class="nav-link-custom" onclick="alertPilar('Drainase')">
                <i class="bi bi-water"></i> Drainase
            </a>
            <a href="#sektor-banjir" class="nav-link-custom" onclick="alertPilar('Rawan Banjir')">
                <i class="bi bi-exclamation-triangle"></i> Rawan Banjir
            </a>
            <a href="{{ route('map.explorer') }}" class="nav-link-custom">
                <i class="bi bi-geo-alt"></i> Peta Interaktif
            </a>
            <a href="{{ route('dashboard') }}" class="nav-link-custom">
                <i class="bi bi-file-earmark-bar-graph"></i> Laporan
            </a>
            <a href="#tentangModal" data-bs-toggle="modal" class="nav-link-custom">
                <i class="bi bi-info-circle"></i> Tentang
            </a>
        </nav>

        {{-- User Action / Login Button --}}
        <div class="d-flex align-items-center gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm" style="font-size:0.75rem; border-radius:20px; padding:4px 12px">
                    <i class="bi bi-speedometer2 me-1"></i> Admin Panel
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-light btn-sm text-primary fw-bold" style="font-size:0.75rem; border-radius:20px; padding:4px 14px">
                    <i class="bi bi-person-circle me-1"></i> Login
                </a>
            @endauth
        </div>
    </div>
</header>

{{-- ── 2. HERO BANNER SECTION ──────────────────────────── --}}
<section class="hero-section">
    <div class="container-fluid px-lg-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-title">SISTEM INFORMASI GEOSPASIAL SDA</div>
                <div class="hero-subtags">Daerah Irigasi • Air Baku • Drainase • Rawan Banjir</div>
                <div class="hero-desc">
                    Menyajikan data spasial, informasi teknis, dan analisis infrastruktur sumber daya air secara terpadu untuk mendukung perencanaan, operasi, dan pemeliharaan aset SDA berkelanjutan.
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('map.explorer') }}" class="btn btn-primary px-3 py-2 fw-semibold" style="font-size:0.85rem; border-radius:8px">
                        <i class="bi bi-map me-1"></i> Lihat Peta
                    </a>
                    <a href="#section-grafik" class="btn btn-outline-light px-3 py-2 fw-semibold" style="font-size:0.85rem; border-radius:8px; background:rgba(255,255,255,0.1)">
                        <i class="bi bi-bar-chart-line me-1"></i> Dashboard Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── 3. RINGKASAN KPI 4 PILAR SDA ────────────────────── --}}
<div class="container-fluid px-lg-4 kpi-container">
    <div class="row g-3">
        {{-- 1. DAERAH IRIGASI --}}
        <div class="col-6 col-lg-3">
            <div class="kpi-card">
                <div class="kpi-icon" style="background: var(--color-irigasi)">
                    <i class="bi bi-flower1"></i>
                </div>
                <div class="kpi-info">
                    <div class="kpi-label">DAERAH IRIGASI</div>
                    <div>
                        <span class="kpi-number">{{ $pilarStats['irigasi']['count'] }}</span>
                        <span class="kpi-unit">{{ $pilarStats['irigasi']['unit'] }}</span>
                    </div>
                    <a href="{{ route('projects.index') }}" class="kpi-link text-success">
                        Lihat Detail <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- 2. AIR BAKU --}}
        <div class="col-6 col-lg-3">
            <div class="kpi-card">
                <div class="kpi-icon" style="background: var(--color-airbaku)">
                    <i class="bi bi-droplet-fill"></i>
                </div>
                <div class="kpi-info">
                    <div class="kpi-label">AIR BAKU</div>
                    <div>
                        <span class="kpi-number">{{ $pilarStats['air_baku']['count'] }}</span>
                        <span class="kpi-unit">{{ $pilarStats['air_baku']['unit'] }}</span>
                    </div>
                    <a href="#sektor-airbaku" onclick="alertPilar('Air Baku')" class="kpi-link text-info">
                        Lihat Detail <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- 3. DRAINASE --}}
        <div class="col-6 col-lg-3">
            <div class="kpi-card">
                <div class="kpi-icon" style="background: var(--color-drainase)">
                    <i class="bi bi-water"></i>
                </div>
                <div class="kpi-info">
                    <div class="kpi-label">DRAINASE</div>
                    <div>
                        <span class="kpi-number">{{ $pilarStats['drainase']['count'] }}</span>
                        <span class="kpi-unit">{{ $pilarStats['drainase']['unit'] }}</span>
                    </div>
                    <a href="#sektor-drainase" onclick="alertPilar('Drainase')" class="kpi-link text-warning">
                        Lihat Detail <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- 4. RAWAN BANJIR --}}
        <div class="col-6 col-lg-3">
            <div class="kpi-card">
                <div class="kpi-icon" style="background: var(--color-banjir)">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div class="kpi-info">
                    <div class="kpi-label">RAWAN BANJIR</div>
                    <div>
                        <span class="kpi-number">{{ $pilarStats['rawan_banjir']['count'] }}</span>
                        <span class="kpi-unit">{{ $pilarStats['rawan_banjir']['unit'] }}</span>
                    </div>
                    <a href="#sektor-banjir" onclick="alertPilar('Rawan Banjir')" class="kpi-link text-danger">
                        Lihat Detail <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── 4. SEKTOR BIDANG + PETA INTERAKTIF ─────────────────── --}}
<div class="container-fluid px-lg-4 mt-4">
    <div class="row g-3">
        
        {{-- Card 1: DAERAH IRIGASI --}}
        <div class="col-6 col-md-3 col-xl">
            <div class="pilar-card">
                <div class="pilar-header" style="background: var(--color-irigasi)">
                    <i class="bi bi-flower1 me-1"></i> Daerah Irigasi
                </div>
                <img src="{{ asset('images/sda/irigasi.svg') }}" alt="Daerah Irigasi" class="pilar-img" />
                <div class="pilar-body">
                    <ul class="pilar-list">
                        <li>Peta Jaringan</li>
                        <li>Luas Layanan</li>
                        <li>Bendung</li>
                        <li>Saluran Primer</li>
                        <li>Saluran Sekunder</li>
                        <li>Kondisi Jaringan</li>
                    </ul>
                </div>
                <div class="pilar-footer">
                    <a href="{{ route('projects.index') }}" class="btn-pilar" style="background: var(--color-irigasi)">
                        Masuk <i class="bi bi-chevron-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Card 2: AIR BAKU --}}
        <div class="col-6 col-md-3 col-xl">
            <div class="pilar-card">
                <div class="pilar-header" style="background: var(--color-airbaku)">
                    <i class="bi bi-droplet-fill me-1"></i> Air Baku
                </div>
                <img src="{{ asset('images/sda/air-baku.svg') }}" alt="Air Baku" class="pilar-img" />
                <div class="pilar-body">
                    <ul class="pilar-list">
                        <li>Intake</li>
                        <li>Embung</li>
                        <li>Waduk</li>
                        <li>Sungai</li>
                        <li>IPA (Pengolahan)</li>
                        <li>Kapasitas (L/dtk)</li>
                    </ul>
                </div>
                <div class="pilar-footer">
                    <button onclick="alertPilar('Air Baku')" class="btn-pilar" style="background: var(--color-airbaku)">
                        Masuk <i class="bi bi-chevron-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Card 3: DRAINASE --}}
        <div class="col-6 col-md-3 col-xl">
            <div class="pilar-card">
                <div class="pilar-header" style="background: var(--color-drainase)">
                    <i class="bi bi-water me-1"></i> Drainase
                </div>
                <img src="{{ asset('images/sda/drainase.svg') }}" alt="Drainase" class="pilar-img" />
                <div class="pilar-body">
                    <ul class="pilar-list">
                        <li>Drainase Primer</li>
                        <li>Drainase Sekunder</li>
                        <li>Box Culvert</li>
                        <li>Gorong-gorong</li>
                        <li>Kondisi Saluran</li>
                        <li>Titik Sumbatan</li>
                    </ul>
                </div>
                <div class="pilar-footer">
                    <button onclick="alertPilar('Drainase')" class="btn-pilar" style="background: var(--color-drainase)">
                        Masuk <i class="bi bi-chevron-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Card 4: RAWAN BANJIR --}}
        <div class="col-6 col-md-3 col-xl">
            <div class="pilar-card">
                <div class="pilar-header" style="background: var(--color-banjir)">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Rawan Banjir
                </div>
                <img src="{{ asset('images/sda/rawan-banjir.svg') }}" alt="Rawan Banjir" class="pilar-img" />
                <div class="pilar-body">
                    <ul class="pilar-list">
                        <li>Zona Rawan Banjir</li>
                        <li>Kedalaman Genangan</li>
                        <li>Lama Genangan</li>
                        <li>Penyebab Banjir</li>
                        <li>Riwayat Kejadian</li>
                        <li>Pos Evakuasi</li>
                    </ul>
                </div>
                <div class="pilar-footer">
                    <button onclick="alertPilar('Rawan Banjir')" class="btn-pilar" style="background: var(--color-banjir)">
                        Masuk <i class="bi bi-chevron-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Panel 5: PETA INTERAKTIF --}}
        <div class="col-12 col-xl-4">
            <div class="map-interactive-card">
                <div class="map-card-header d-flex justify-content-between align-items-center">
                    <div><i class="bi bi-geo-alt-fill me-1"></i> Peta Interaktif</div>
                    <a href="{{ route('map.explorer') }}" class="text-white small text-decoration-none" style="font-size:0.7rem">
                        Full Map <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                </div>
                
                <div class="p-2" style="background:#f8fafc; border-bottom:1px solid #e2e8f0">
                    <div class="row g-1 align-items-center">
                        <div class="col-6 col-md-4">
                            <select class="form-select form-select-sm" id="filterKabupaten" style="font-size:0.7rem">
                                <option value="">Semua Wilayah</option>
                                @foreach($districts as $d)
                                <option value="{{ $d }}">{{ $d }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-4">
                            <select class="form-select form-select-sm" id="filterTahun" style="font-size:0.7rem">
                                <option value="2026">Tahun 2026</option>
                                <option value="2025">Tahun 2025</option>
                                <option value="2024">Tahun 2024</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <button onclick="applyMapFilter()" class="btn btn-primary btn-sm w-100" style="font-size:0.7rem; padding:3px 6px">
                                <i class="bi bi-funnel"></i> Terapkan Filter
                            </button>
                        </div>
                    </div>

                    {{-- Layer Toggles --}}
                    <div class="d-flex gap-2 flex-wrap mt-2 pt-1 border-top" style="font-size:0.7rem">
                        <span class="text-muted fw-bold">Layer:</span>
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="checkbox" id="layerIrigasi" checked onchange="togglePortalLayer('irigasi', this.checked)">
                            <label class="form-check-label text-success fw-semibold" for="layerIrigasi">Irigasi</label>
                        </div>
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="checkbox" id="layerAirBaku" checked onchange="togglePortalLayer('airbaku', this.checked)">
                            <label class="form-check-label text-info fw-semibold" for="layerAirBaku">Air Baku</label>
                        </div>
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="checkbox" id="layerDrainase" checked onchange="togglePortalLayer('drainase', this.checked)">
                            <label class="form-check-label text-warning fw-semibold" for="layerDrainase">Drainase</label>
                        </div>
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="checkbox" id="layerBanjir" checked onchange="togglePortalLayer('banjir', this.checked)">
                            <label class="form-check-label text-danger fw-semibold" for="layerBanjir">Banjir</label>
                        </div>
                    </div>
                </div>

                <div class="flex-grow-1 p-2">
                    <div id="portalMiniMap"></div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ── 5. GRAFIK DASHBOARD & INFORMASI TERBARU ────────────── --}}
<div class="container-fluid px-lg-4 mt-4 mb-4" id="section-grafik">
    <div class="row g-3">

        {{-- Grafik Dashboard (3 Kolom Chart) --}}
        <div class="col-lg-8">
            <div class="p-3 bg-white rounded-3 shadow-sm border h-100">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div class="fw-bold text-uppercase" style="font-size:0.85rem; color:#1a3c5e; letter-spacing:0.5px">
                        <i class="bi bi-graph-up-arrow me-1 text-primary"></i> Grafik Dashboard Terpadu
                    </div>
                    <span class="badge bg-light text-dark border" style="font-size:0.7rem">
                        Pembaruan: {{ date('M Y') }}
                    </span>
                </div>

                <div class="row g-3">
                    {{-- Chart 1: Bar Chart per Kabupaten --}}
                    <div class="col-md-5">
                        <div class="chart-box p-2">
                            <div class="chart-title">Jumlah Infrastruktur per Kabupaten</div>
                            <div style="height: 190px;">
                                <canvas id="chartInfrastruktur"></canvas>
                            </div>
                        </div>
                    </div>

                    {{-- Chart 2: Donut Chart Kondisi --}}
                    <div class="col-md-3">
                        <div class="chart-box p-2">
                            <div class="chart-title">Persentase Kondisi</div>
                            <div style="height: 190px;">
                                <canvas id="chartKondisi"></canvas>
                            </div>
                        </div>
                    </div>

                    {{-- Chart 3: Line Chart Genangan --}}
                    <div class="col-md-4">
                        <div class="chart-box p-2">
                            <div class="chart-title">Perubahan Luas Genangan Tahunan (Ha)</div>
                            <div style="height: 190px;">
                                <canvas id="chartGenangan"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Informasi Terbaru (1 Kolom Feed) --}}
        <div class="col-lg-4">
            <div class="p-3 bg-white rounded-3 shadow-sm border h-100">
                <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                    <div class="fw-bold text-uppercase" style="font-size:0.85rem; color:#1a3c5e; letter-spacing:0.5px">
                        <i class="bi bi-newspaper me-1 text-primary"></i> Informasi Terbaru SDA
                    </div>
                    <a href="#" class="text-primary small text-decoration-none" style="font-size:0.72rem">Semua</a>
                </div>

                <div class="news-list">
                    @foreach($beritaTerbaru as $news)
                    <div class="news-item">
                        <img src="{{ $news['image'] }}" alt="{{ $news['judul'] }}" class="news-img" />
                        <div class="news-content">
                            <h6>{{ $news['judul'] }}</h6>
                            <p>{{ $news['deskripsi'] }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-light text-secondary border" style="font-size:0.65rem">{{ $news['kategori'] }}</span>
                                <small>{{ $news['tanggal'] }}</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ── 6. FOOTER ────────────────────────────────────────── --}}
<footer class="portal-footer">
    <div class="container-fluid px-lg-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            © {{ date('Y') }} Sistem Informasi Geospasial SDA — CV. GEOPORTAL ENGINEERING. All Rights Reserved.
        </div>
        <div class="d-flex gap-3">
            <a href="https://api.whatsapp.com/send?phone=6285352527352&text=Halo CV. Geoportal Engineering" target="_blank"><i class="bi bi-envelope me-1"></i> Kontak Kami</a>
            <a href="#tentangModal" data-bs-toggle="modal"><i class="bi bi-book me-1"></i> Panduan</a>
            <a href="#"><i class="bi bi-shield-check me-1"></i> Kebijakan Privasi</a>
        </div>
    </div>
</footer>

{{-- ── Modal Tentang Portal SDA ────────────────────────── --}}
<div class="modal fade" id="tentangModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title"><i class="bi bi-info-circle me-1"></i> Tentang Geoportal SDA Terpadu</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body small">
                <p><strong>Sistem Informasi Geospasial SDA</strong> adalah platform terintegrasi untuk pengelolaan, visualisasi, dan pemantauan data spasial infrastruktur sumber daya air.</p>
                <p class="mb-2"><strong>Cakupan Bidang:</strong></p>
                <ul>
                    <li><strong>Daerah Irigasi:</strong> Pengelolaan aset, penilaian kinerja (EPAKSI), dan peta jaringan saluran irigasi.</li>
                    <li><strong>Air Baku:</strong> Pemantauan sumber air baku, intake, embung, dan kapasitas pasokan air bersih.</li>
                    <li><strong>Drainase:</strong> Pemetaan saluran pembuang, box culvert, gorong-gorong, dan mitigasi genangan lokal.</li>
                    <li><strong>Rawan Banjir:</strong> Zonasi risiko banjir, tinggi genangan, dan analisis daerah tangkapan air.</li>
                </ul>
                <div class="text-muted" style="font-size:0.75rem">
                    Dikembangkan oleh CV. Geoportal Engineering untuk mendukung tata kelola infrastruktur sumber daya air terpadu berbasis sistem informasi geografis.
                </div>
            </div>
            <div class="modal-footer p-2">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ── Inisialisasi Chart.js Dashboard ───────────────────────────
document.addEventListener('DOMContentLoaded', function () {

    // 1. Chart Infrastruktur per Kabupaten (Grouped Bar Chart)
    const ctxBar = document.getElementById('chartInfrastruktur');
    if (ctxBar) {
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: @json($chartKabupaten['labels']),
                datasets: [
                    { label: 'Irigasi',  data: @json($chartKabupaten['irigasi']),  backgroundColor: '#198754', borderRadius: 3 },
                    { label: 'Air Baku', data: @json($chartKabupaten['air_baku']), backgroundColor: '#0284c7', borderRadius: 3 },
                    { label: 'Drainase', data: @json($chartKabupaten['drainase']), backgroundColor: '#ea580c', borderRadius: 3 },
                    { label: 'Banjir',   data: @json($chartKabupaten['banjir']),   backgroundColor: '#dc2626', borderRadius: 3 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, font: { size: 9 } }
                    }
                },
                scales: {
                    x: { ticks: { font: { size: 9 } }, grid: { display: false } },
                    y: { beginAtZero: true, ticks: { font: { size: 9 } }, grid: { color: '#f1f5f9' } }
                }
            }
        });
    }

    // 2. Chart Kondisi (Donut / Pie)
    const ctxPie = document.getElementById('chartKondisi');
    if (ctxPie) {
        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: @json($chartKondisi['labels']),
                datasets: [{
                    data: @json($chartKondisi['data']),
                    backgroundColor: @json($chartKondisi['colors']),
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, font: { size: 9 } }
                    }
                },
                cutout: '55%'
            }
        });
    }

    // 3. Chart Luas Genangan Tahunan (Line Chart)
    const ctxLine = document.getElementById('chartGenangan');
    if (ctxLine) {
        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: @json($chartGenangan['labels']),
                datasets: [{
                    label: 'Luas Genangan (Ha)',
                    data: @json($chartGenangan['data']),
                    borderColor: '#0284c7',
                    backgroundColor: 'rgba(2, 132, 199, 0.1)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#0284c7',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { ticks: { font: { size: 9 } }, grid: { display: false } },
                    y: { beginAtZero: true, ticks: { font: { size: 9 } }, grid: { color: '#f1f5f9' } }
                }
            }
        });
    }

    // 4. Inisialisasi Peta Mini Interaktif
    initPortalMiniMap();
});

// ── Inisialisasi Google Maps Mini Preview ──────────────────────
let portalMap;
let portalMarkers = { irigasi: [], airbaku: [], drainase: [], banjir: [] };

function initPortalMiniMap() {
    const mapElement = document.getElementById('portalMiniMap');
    if (!mapElement || typeof google === 'undefined' || !google.maps) {
        if (mapElement) {
            mapElement.innerHTML = `
                <div class="h-100 d-flex flex-column align-items-center justify-content-center text-muted" style="background:#e2e8f0; border-radius:8px">
                    <i class="bi bi-map fs-1 opacity-50 mb-1"></i>
                    <span class="small">Peta Preview Wilayah SDA</span>
                </div>`;
        }
        return;
    }

    // Koordinat pusat peta (Jawa Barat / Indonesia)
    portalMap = new google.maps.Map(mapElement, {
        center: {  lat: -0.02, lng: 111  },
        zoom: 8,
        mapTypeId: 'roadmap',
        mapTypeControl: false,
        streetViewControl: false,
        fullscreenControl: false,
        zoomControl: true,
        zoomControlOptions: { position: google.maps.ControlPosition.RIGHT_BOTTOM },
    });

    // Buat data marker sampel representatif per 4 pilar
    createSamplePins();
}

function createSamplePins() {
    const sampleData = [
        { type: 'irigasi', lat: -0.02, lng: 111.22, title: 'D.I Rentang Majalengka', color: '#198754' },
        { type: 'irigasi', lat: -0.02, lng: 111.13, title: 'D.I Jatitujuh', color: '#198754' },
        { type: 'airbaku', lat: -0.02, lng: 111, title: 'Intake Waduk Jatigede', color: '#0284c7' },
        { type: 'airbaku', lat: -0.02, lng: 111.223, title: 'Mata Air Cikareo', color: '#0284c7' },
        { type: 'drainase', lat: -0.02, lng: 110.9, title: 'Saluran Drainase Primer Kota', color: '#ea580c' },
        { type: 'drainase', lat: -0.02, lng: 110.95, title: 'Box Culvert Pembuang Utara', color: '#ea580c' },
        { type: 'banjir', lat: -0.0205, lng: 110.8, title: 'Zona Genangan Citarum Dayeuhkolot', color: '#dc2626' },
        { type: 'banjir', lat: -0.02, lng: 111.35, title: 'Rawan Banjir Rob Pesisir Cirebon', color: '#dc2626' },
    ];

    sampleData.forEach(item => {
        const marker = new google.maps.Marker({
            position: { lat: item.lat, lng: item.lng },
            map: portalMap,
            title: item.title,
            icon: {
                path: google.maps.SymbolPath.CIRCLE,
                scale: 6,
                fillColor: item.color,
                fillOpacity: 1,
                strokeColor: '#ffffff',
                strokeWeight: 2,
            }
        });

        const info = new google.maps.InfoWindow({
            content: `<div class="p-1 small"><strong>${item.title}</strong><br><span class="badge" style="background:${item.color}">${item.type.toUpperCase()}</span></div>`
        });

        marker.addListener('click', () => info.open(portalMap, marker));

        portalMarkers[item.type].push(marker);
    });
}

function togglePortalLayer(type, isVisible) {
    if (!portalMarkers[type]) return;
    portalMarkers[type].forEach(m => m.setMap(isVisible ? portalMap : null));
}

function applyMapFilter() {
    const kab = document.getElementById('filterKabupaten').value;
    alert('Filter wilayah ' + (kab || 'Semua Wilayah') + ' diterapkan.');
}

function alertPilar(namaPilar) {
    const info = {
        'Air Baku': 'Modul Database Spasial Air Baku (Intake, Embung, Waduk, & Kapasitas L/dtk) disiapkan dalam skema integrasi SDA.',
        'Drainase': 'Modul Database Spasial Drainase (Saluran Primer/Sekunder, Box Culvert, & Gorong-gorong) disiapkan dalam skema integrasi SDA.',
        'Rawan Banjir': 'Modul Database Spasial Rawan Banjir (Zona Genangan, Kedalaman, Lama, & Riwayat Banjir) disiapkan dalam skema integrasi SDA.'
    };
    alert(info[namaPilar] || 'Modul sedang dipersiapkan.');
}
</script>

</body>
</html>
