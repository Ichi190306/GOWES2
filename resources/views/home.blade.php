@extends('layouts.gowes')

@section('title', 'GOWES - Sewa Sepeda & Petualangan Kota')

@push('scripts')
<style>
    /* ═══════════════════════════════════════════════
       JOYTREE-INSPIRED MODERN LANDING EXPERIENCE
       ═══════════════════════════════════════════════ */
    :root {
        --sky-1: #cce7fc;
        --sky-2: #e4f2fe;
        --sky-3: #f3f9ff;
        --card-radius: 20px;
    }

    .home-wrapper {
        min-height: 100vh;
        background: #fbfbfc;
    }

    /* ── HERO SECTION ── */
    .jt-hero {
        position: relative;
        padding: 56px 5vw 80px;
        background: linear-gradient(180deg, #d3ebfd 0%, #e8f4fc 42%, #f3f9fd 78%, #fbfbfc 100%);
        overflow: hidden;
    }
    .jt-hero-decor {
        position: absolute;
        top: -120px;
        right: -80px;
        width: 520px;
        height: 520px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(183, 255, 24, 0.22) 0%, rgba(200, 235, 255, 0) 70%);
        filter: blur(40px);
        pointer-events: none;
    }
    .jt-hero-inner {
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    /* Top Tagline Badge */
    .jt-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(0, 0, 0, 0.06);
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        color: #1a1a1a;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        margin-bottom: 22px;
    }
    .jt-badge-pill .dot-pulse {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    /* Headline & Subtitle */
    .jt-hero-title {
        font-size: clamp(34px, 4.8vw, 62px);
        font-weight: 900;
        letter-spacing: -1.6px;
        line-height: 1.08;
        color: #0f172a;
        margin-bottom: 16px;
        max-width: 760px;
    }
    .jt-hero-title span {
        background: linear-gradient(135deg, #0f172a 30%, #3b82f6 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .jt-hero-subtitle {
        font-size: clamp(16px, 1.8vw, 19px);
        color: #475569;
        line-height: 1.6;
        margin-bottom: 40px;
        max-width: 620px;
    }

    /* ── FLOATING SEARCH WIDGET (JOYTREE STYLE) ── */
    .jt-search-box {
        position: relative;
        max-width: 820px;
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 28px;
        padding: 10px 12px 10px 24px;
        box-shadow: 0 20px 48px -12px rgba(15, 23, 42, 0.12), 0 1px 3px rgba(0, 0, 0, 0.04);
        display: flex;
        align-items: center;
        gap: 16px;
        z-index: 50;
    }
    .jt-search-col {
        flex: 1;
        min-width: 0;
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 18px;
        transition: background 160ms ease;
    }
    .jt-search-col:hover {
        background: #f8fafc;
    }
    .jt-search-col label {
        display: block;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #0f172a;
        margin-bottom: 4px;
        pointer-events: none;
    }
    .jt-search-col .jt-input-val {
        font-size: 15px;
        font-weight: 500;
        color: #334155;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .jt-search-divider {
        width: 1px;
        height: 38px;
        background: #e2e8f0;
    }
    .jt-search-btn {
        background: #0f172a;
        color: #ffffff;
        border: none;
        border-radius: 20px;
        padding: 14px 28px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: transform 160ms ease, background 160ms ease, box-shadow 160ms ease;
        white-space: nowrap;
    }
    .jt-search-btn:hover {
        background: #1e293b;
        transform: translateY(-2px);
        box-shadow: 0 10px 24px -6px rgba(15, 23, 42, 0.35);
    }
    .jt-search-btn svg {
        transition: transform 160ms ease;
    }
    .jt-search-btn:hover svg {
        transform: translateX(3px);
    }

    /* ── POP-UP CALENDAR / DURATION SELECTOR (MODAL/POPOVER) ── */
    .jt-popover {
        position: absolute;
        top: calc(100% + 14px);
        left: 0;
        right: 0;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 24px 60px -15px rgba(15, 23, 42, 0.22);
        display: none;
        z-index: 100;
        animation: jtSlideDown 200ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .jt-popover.active {
        display: block;
    }
    @keyframes jtSlideDown {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .jt-popover-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .jt-popover-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
    }
    .jt-popover-close {
        background: transparent;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: #94a3b8;
        padding: 4px;
    }
    .jt-duration-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    .jt-duration-opt {
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px;
        cursor: pointer;
        text-align: center;
        transition: all 160ms ease;
    }
    .jt-duration-opt:hover {
        border-color: #94a3b8;
        background: #f8fafc;
    }
    .jt-duration-opt.selected {
        border-color: #0f172a;
        background: #f1f5f9;
    }
    .jt-duration-opt strong {
        display: block;
        font-size: 14px;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .jt-duration-opt span {
        font-size: 12px;
        color: #64748b;
    }

    /* Mini Calendar Mock */
    .jt-calendar-mock {
        background: #f8fafc;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 18px;
    }
    .jt-calendar-month {
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
    }
    .jt-calendar-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 6px;
        text-align: center;
    }
    .jt-calendar-day-label {
        font-size: 11px;
        font-weight: 600;
        color: #94a3b8;
        padding-bottom: 4px;
    }
    .jt-calendar-day {
        font-size: 12px;
        font-weight: 600;
        padding: 8px 0;
        border-radius: 8px;
        color: #334155;
        cursor: pointer;
        transition: all 120ms ease;
    }
    .jt-calendar-day:hover {
        background: #e2e8f0;
    }
    .jt-calendar-day.active-range {
        background: #0f172a;
        color: #ffffff;
    }
    .jt-calendar-day.disabled {
        opacity: 0.35;
        pointer-events: none;
    }

    .jt-popover-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
    .jt-btn-ghost {
        background: transparent;
        border: none;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        padding: 10px 18px;
        cursor: pointer;
    }
    .jt-btn-confirm {
        background: #0f172a;
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        padding: 10px 22px;
        cursor: pointer;
    }

    /* ── QUICK CATEGORIES PILLS ── */
    .jt-categories-strip {
        max-width: 1200px;
        margin: 36px auto 0;
        padding: 0 5vw;
        display: flex;
        align-items: center;
        gap: 10px;
        overflow-x: auto;
        scrollbar-width: none;
    }
    .jt-categories-strip::-webkit-scrollbar {
        display: none;
    }
    .jt-cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 9px 18px;
        border-radius: 999px;
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        text-decoration: none;
        white-space: nowrap;
        transition: all 160ms ease;
    }
    .jt-cat-pill:hover, .jt-cat-pill.active {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
    }

    /* ── FEATURED BIKES SECTION (JOYTREE CARD STYLE) ── */
    .jt-section {
        max-width: 1200px;
        margin: 54px auto 0;
        padding: 0 5vw;
    }
    .jt-section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 24px;
        gap: 16px;
    }
    .jt-section-title {
        font-size: 24px;
        font-weight: 900;
        letter-spacing: -0.6px;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .jt-section-desc {
        font-size: 14.5px;
        color: #64748b;
    }
    .jt-see-all {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: color 140ms ease;
        white-space: nowrap;
    }
    .jt-see-all:hover {
        color: #2563eb;
    }

    /* Joytree Bike Cards Grid */
    .jt-bike-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 22px;
    }
    .jt-bike-card {
        background: #ffffff;
        border-radius: 22px;
        border: 1px solid rgba(226, 232, 240, 0.85);
        overflow: hidden;
        transition: transform 200ms cubic-bezier(0.16, 1, 0.3, 1), box-shadow 200ms ease, border-color 200ms ease;
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: inherit;
    }
    .jt-bike-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 36px -12px rgba(15, 23, 42, 0.12);
        border-color: #cbd5e1;
    }
    .jt-bike-photo-wrap {
        position: relative;
        background: #f8fafc;
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 16px;
    }
    .jt-bike-photo-wrap img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 280ms ease;
    }
    .jt-bike-card:hover .jt-bike-photo-wrap img {
        transform: scale(1.05);
    }
    .jt-bike-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(4px);
        font-size: 11px;
        font-weight: 700;
        color: #0f172a;
        padding: 4px 10px;
        border-radius: 999px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }
    .jt-bike-body {
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .jt-bike-title {
        font-size: 16.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
        line-height: 1.3;
    }
    .jt-bike-meta {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 14px;
    }
    .jt-bike-footer {
        margin-top: auto;
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .jt-bike-rating {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 12.5px;
        font-weight: 700;
        color: #0f172a;
    }
    .jt-bike-rating svg {
        color: #f59e0b;
        fill: #f59e0b;
    }
    .jt-bike-price {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        text-align: right;
    }
    .jt-bike-price small {
        font-weight: 500;
        color: #64748b;
        font-size: 11px;
        display: block;
    }

    /* ── PRICING MATRIX ── */
    .jt-pricing-banner {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 36px 40px;
        margin-top: 60px;
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.04);
    }
    .jt-pricing-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 24px;
    }
    .jt-price-card {
        background: #f8fafc;
        border-radius: 18px;
        padding: 24px;
        border: 1px solid #e2e8f0;
        position: relative;
        transition: transform 160ms ease, border-color 160ms ease;
    }
    .jt-price-card:hover {
        transform: translateY(-3px);
        border-color: #cbd5e1;
    }
    .jt-price-card.featured {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .jt-price-badge {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #64748b;
        margin-bottom: 8px;
    }
    .jt-price-card.featured .jt-price-badge {
        color: #b7ff18;
    }
    .jt-price-num {
        font-size: 32px;
        font-weight: 900;
        letter-spacing: -1px;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .jt-price-card.featured .jt-price-num {
        color: #ffffff;
    }
    .jt-price-desc {
        font-size: 13px;
        color: #64748b;
        line-height: 1.5;
    }
    .jt-price-card.featured .jt-price-desc {
        color: #94a3b8;
    }

    /* ── VALUE PROPOSITIONS ── */
    .jt-values-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin: 64px 0 32px;
    }
    .jt-val-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 28px;
        border: 1px solid #e2e8f0;
    }
    .jt-val-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 16px;
    }
    .jt-val-card h3 {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }
    .jt-val-card p {
        font-size: 14px;
        color: #64748b;
        line-height: 1.6;
    }

    /* ── FOOTER CALLOUT ── */
    .jt-callout {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff;
        border-radius: 28px;
        padding: 56px 48px;
        margin: 60px 0 80px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 32px;
        flex-wrap: wrap;
    }
    .jt-callout-title {
        font-size: clamp(26px, 3.2vw, 38px);
        font-weight: 900;
        letter-spacing: -1px;
        margin-bottom: 8px;
    }
    .jt-callout-title span {
        color: #b7ff18;
    }
    .jt-callout-desc {
        font-size: 16px;
        color: #94a3b8;
        max-width: 560px;
    }
    .jt-callout-btn {
        background: #b7ff18;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
        padding: 16px 36px;
        border-radius: 16px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: transform 160ms ease, background 160ms ease, box-shadow 160ms ease;
    }
    .jt-callout-btn:hover {
        background: #a3e800;
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(183, 255, 24, 0.4);
    }

    /* Responsive */
    @media (max-width: 860px) {
        .jt-search-box {
            flex-direction: column;
            align-items: stretch;
            padding: 14px;
            border-radius: 20px;
        }
        .jt-search-divider {
            display: none;
        }
        .jt-search-btn {
            justify-content: center;
            width: 100%;
        }
        .jt-pricing-grid, .jt-values-grid {
            grid-template-columns: 1fr;
        }
        .jt-duration-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="home-wrapper">
    {{-- HERO SECTION --}}
    <section class="jt-hero">
        <div class="jt-hero-decor"></div>
        <div class="jt-hero-inner">
            <div class="jt-badge-pill">
                <span class="dot-pulse"></span>
                <span>Tersedia untuk rute kota & lintasan outdoor</span>
            </div>

            <h1 class="jt-hero-title">
                Petualangan kotamu<br>
                <span>dimulai bersama GOWES.</span>
            </h1>

            <p class="jt-hero-subtitle">
                Sewa sepeda modern harian dengan harga transparan. Pilih kategori favoritmu, tentukan durasi, dan nikmati sensasi kayuhan tanpa batas.
            </p>

            {{-- JOYTREE FLOATING SEARCH BAR --}}
            <form id="heroSearchForm" method="GET" action="{{ route('bikes.index') }}">
                <div class="jt-search-box">
                    {{-- Where / Category --}}
                    <div class="jt-search-col" id="toggleCategoryDropdown">
                        <label>Tipe / Kategori Sepeda</label>
                        <select id="heroCategorySelect" name="category" style="width: 100%; border: none; background: transparent; font-size: 15px; font-weight: 600; color: #0f172a; outline: none; cursor: pointer; padding: 2px 0;">
                            <option value="">Semua Kategori (Semua Unit)</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="jt-search-divider"></div>

                    {{-- When / Duration Picker Trigger --}}
                    <div class="jt-search-col" id="toggleSchedulePopover">
                        <label>Jadwal & Durasi Sewa</label>
                        <div class="jt-input-val" id="selectedScheduleText">4 Jam Pertama (Mulai Rp 35rb)</div>
                    </div>

                    {{-- Search CTA --}}
                    <button type="submit" class="jt-search-btn">
                        <span>Cari Sepeda</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>

                    {{-- INTERACTIVE JOYTREE CALENDAR & DURATION POPOVER --}}
                    <div class="jt-popover" id="schedulePopover">
                        <div class="jt-popover-header">
                            <div class="jt-popover-title">Pilih Durasi & Tanggal Penggunaan</div>
                            <button type="button" class="jt-popover-close" id="closeSchedulePopover">&times;</button>
                        </div>

                        {{-- Quick Duration Selector --}}
                        <div class="jt-duration-grid">
                            <div class="jt-duration-opt selected" data-duration="4" data-label="4 Jam Pertama (Mulai Rp 35rb)">
                                <strong>4 Jam</strong>
                                <span>Rp 35.000 (Flat)</span>
                            </div>
                            <div class="jt-duration-opt" data-duration="8" data-label="8 Jam (Rp 60rb)">
                                <strong>8 Jam</strong>
                                <span>Rp 60.000</span>
                            </div>
                            <div class="jt-duration-opt" data-duration="24" data-label="Seharian 24 Jam (Rp 60rb)">
                                <strong>24 Jam (Maks)</strong>
                                <span>Rp 60.000 (Hemat)</span>
                            </div>
                        </div>

                        {{-- Interactive Mini Calendar Preview --}}
                        <div class="jt-calendar-mock">
                            <div class="jt-calendar-month">
                                <span>Bulan Berjalan</span>
                                <span style="color: #64748b;">Hari Ini & Mendatang</span>
                            </div>
                            <div class="jt-calendar-days">
                                <span class="jt-calendar-day-label">Min</span>
                                <span class="jt-calendar-day-label">Sen</span>
                                <span class="jt-calendar-day-label">Sel</span>
                                <span class="jt-calendar-day-label">Rab</span>
                                <span class="jt-calendar-day-label">Kam</span>
                                <span class="jt-calendar-day-label">Jum</span>
                                <span class="jt-calendar-day-label">Sab</span>

                                <span class="jt-calendar-day disabled">26</span>
                                <span class="jt-calendar-day disabled">27</span>
                                <span class="jt-calendar-day active-range" id="calToday">Hari Ini</span>
                                <span class="jt-calendar-day">29</span>
                                <span class="jt-calendar-day">30</span>
                                <span class="jt-calendar-day">1</span>
                                <span class="jt-calendar-day">2</span>
                            </div>
                        </div>

                        <div class="jt-popover-actions">
                            <button type="button" class="jt-btn-ghost" id="resetScheduleBtn">Reset</button>
                            <button type="button" class="jt-btn-confirm" id="confirmScheduleBtn">Terapkan Jadwal</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- QUICK CATEGORIES PILL ROW --}}
    <div class="jt-categories-strip">
        <a href="{{ route('bikes.index') }}" class="jt-cat-pill active">
            <span>✨ Semua Armada</span>
        </a>
        @foreach ($categories as $cat)
            <a href="{{ route('bikes.index', ['category' => $cat->slug]) }}" class="jt-cat-pill">
                <span>{{ $cat->name }}</span>
            </a>
        @endforeach
    </div>

    {{-- FEATURED BIKES SECTION --}}
    <section class="jt-section">
        <div class="jt-section-header">
            <div>
                <h2 class="jt-section-title">Sepeda Siap Gowes</h2>
                <p class="jt-section-desc">Unit terawat prima, siap dipinjam kapan pun Anda butuhkan.</p>
            </div>
            <a href="{{ route('bikes.index') }}" class="jt-see-all">
                <span>Lihat Semua Sepeda</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </a>
        </div>

        <div class="jt-bike-grid">
            @forelse ($featuredBikes as $bike)
                <a href="{{ route('bikes.show', $bike->slug) }}" class="jt-bike-card">
                    <div class="jt-bike-photo-wrap">
                        @if ($bike->image_path)
                            <img src="{{ asset('storage/'.$bike->image_path) }}" alt="{{ $bike->brand }} {{ $bike->name }}">
                        @else
                            {{-- Stylish Joytree-like clean bike silhouette fallback --}}
                            <div style="text-align: center; color: #94a3b8;">
                                <svg width="96" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 6px; display: block; opacity: 0.85;">
                                    <circle cx="5.5" cy="17.5" r="3.5"/>
                                    <circle cx="18.5" cy="17.5" r="3.5"/>
                                    <path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3 11.5L9 9l4-3 3 5 4-1"/>
                                    <path d="M5.5 17.5 9 9"/>
                                </svg>
                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">
                                    {{ $bike->category->name }}
                                </span>
                            </div>
                        @endif
                        <span class="jt-bike-badge">{{ $bike->category->name }}</span>
                    </div>

                    <div class="jt-bike-body">
                        <div class="jt-bike-title">{{ $bike->brand }} {{ $bike->name }}</div>
                        <div class="jt-bike-meta">
                            {{ $bike->brand }} · {{ $bike->available_units_count ?? 1 }} unit tersedia
                        </div>

                        <div class="jt-bike-footer">
                            <div class="jt-bike-rating">
                                <svg width="14" height="14" viewBox="0 0 24 24">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                </svg>
                                <span>4.9</span>
                                <span style="color: #94a3b8; font-weight: normal; font-size: 11.5px;">(Teruji)</span>
                            </div>
                            <div class="jt-bike-price">
                                Rp 35.000
                                <small>mulai 4 jam</small>
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div style="grid-column: 1 / -1; background: #fff; padding: 48px; text-align: center; border-radius: 20px; border: 1px solid #e2e8f0;">
                    <p style="color: #64748b; font-size: 15px;">Belum ada sepeda aktif di katalog saat ini.</p>
                </div>
            @endforelse
        </div>

        {{-- PRICING STRIP --}}
        <div class="jt-pricing-banner">
            <div>
                <span style="font-size: 11.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #3b82f6;">Biaya Fleksibel</span>
                <h3 style="font-size: 22px; font-weight: 900; color: #0f172a; margin-top: 4px;">Tarif Sewa Terjangkau & Transparan</h3>
                <p style="font-size: 14px; color: #64748b; margin-top: 4px;">Tanpa biaya tersembunyi. Dihitung otomatis oleh sistem sesuai lama penggunaan Anda.</p>
            </div>

            <div class="jt-pricing-grid">
                <div class="jt-price-card">
                    <div class="jt-price-badge">4 Jam Pertama</div>
                    <div class="jt-price-num">Rp 35.000</div>
                    <div class="jt-price-desc">Paket hemat terbaik untuk keliling kota santai atau bersepeda sore.</div>
                </div>

                <div class="jt-price-card">
                    <div class="jt-price-badge">Jam Tambahan</div>
                    <div class="jt-price-num">+Rp 10.000</div>
                    <div class="jt-price-desc">Tarif per jam setelah pemakaian melebihi 4 jam pertama.</div>
                </div>

                <div class="jt-price-card featured">
                    <div class="jt-price-badge">Maksimal 24 Jam</div>
                    <div class="jt-price-num">Rp 60.000</div>
                    <div class="jt-price-desc">Kapasitas maksimal tarif sewa harian (durasi 7 hingga 24 jam).</div>
                </div>
            </div>
        </div>

        {{-- WHY GOWES / VALUE PROPOSITIONS --}}
        <div class="jt-values-grid">
            <div class="jt-val-card">
                <div class="jt-val-icon">⚡</div>
                <h3>Pemesanan Cepat & Instan</h3>
                <p>Pilih sepeda, tentukan durasi, dan konfirmasi booking dalam hitungan detik langsung dari gawai Anda.</p>
            </div>

            <div class="jt-val-card">
                <div class="jt-val-icon">💳</div>
                <h3>QRIS Otomatis & Aman</h3>
                <p>Bayar langsung menggunakan aplikasi perbankan atau e-wallet apa pun melalui scan QRIS resmi GOWES.</p>
            </div>

            <div class="jt-val-card">
                <div class="jt-val-icon">🔧</div>
                <h3>Kondisi Unit Selalu Prima</h3>
                <p>Armada rutin diservis, diperiksa rem dan transmisi giginya demi keselamatan dan kenyamanan perjalanan Anda.</p>
            </div>
        </div>

        {{-- CALLOUT BANNER --}}
        <div class="jt-callout">
            <div>
                <h2 class="jt-callout-title">Siap memulai perjalananmu bersama <span>GOWES?</span></h2>
                <p class="jt-callout-desc">Daftar sekarang dan nikmati pengalaman menjelajah kota yang lebih sehat, ramah lingkungan, dan menyenangkan.</p>
            </div>
            <div>
                <a href="{{ route('bikes.index') }}" class="jt-callout-btn">
                    <span>Mulai Sewa Sekarang</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const togglePopover = document.getElementById('toggleSchedulePopover');
        const popover = document.getElementById('schedulePopover');
        const closePopover = document.getElementById('closeSchedulePopover');
        const confirmBtn = document.getElementById('confirmScheduleBtn');
        const resetBtn = document.getElementById('resetScheduleBtn');
        const scheduleText = document.getElementById('selectedScheduleText');
        const durationOptions = document.querySelectorAll('.jt-duration-opt');

        let currentLabel = '4 Jam Pertama (Mulai Rp 35rb)';

        if (togglePopover && popover) {
            togglePopover.addEventListener('click', function (e) {
                e.stopPropagation();
                popover.classList.toggle('active');
            });

            closePopover.addEventListener('click', function (e) {
                e.stopPropagation();
                popover.classList.remove('active');
            });

            document.addEventListener('click', function (e) {
                if (!popover.contains(e.target) && !togglePopover.contains(e.target)) {
                    popover.classList.remove('active');
                }
            });

            durationOptions.forEach(opt => {
                opt.addEventListener('click', function () {
                    durationOptions.forEach(o => o.classList.remove('selected'));
                    this.classList.add('selected');
                    currentLabel = this.getAttribute('data-label');
                });
            });

            confirmBtn.addEventListener('click', function () {
                scheduleText.textContent = currentLabel;
                popover.classList.remove('active');
            });

            resetBtn.addEventListener('click', function () {
                durationOptions.forEach(o => o.classList.remove('selected'));
                durationOptions[0].classList.add('selected');
                currentLabel = durationOptions[0].getAttribute('data-label');
                scheduleText.textContent = currentLabel;
            });
        }
    });
</script>
@endsection