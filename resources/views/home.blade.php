@extends('layouts.gowes')

@section('title', 'GOWES - Sewa Sepeda')

@push('scripts')
<style>
    /* ── HOME PAGE SPECIFIC ── */
    .hero {
        background: #111; color: #fff;
        padding: 80px 5vw 90px;
        min-height: 480px;
        display: flex; align-items: center;
        position: relative; overflow: hidden;
    }
    .hero::before {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(ellipse 60% 80% at 70% 50%, rgba(183,255,24,.08) 0%, transparent 70%);
        pointer-events: none;
    }
    .hero-inner { max-width: 640px; position: relative; z-index: 1; }
    .hero-eyebrow {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(183,255,24,.12); border: 1px solid rgba(183,255,24,.25);
        color: #b7ff18; font-size: 12px; font-weight: 700; letter-spacing: .08em;
        text-transform: uppercase; padding: 5px 12px; border-radius: 999px; margin-bottom: 24px;
    }
    .hero-title {
        font-size: clamp(32px, 5vw, 52px); font-weight: 900; letter-spacing: -1.5px;
        line-height: 1.1; margin-bottom: 20px; color: #fff;
    }
    .hero-title em { color: #b7ff18; font-style: normal; }
    .hero-desc { font-size: 17px; color: rgba(255,255,255,.65); line-height: 1.65; margin-bottom: 36px; max-width: 500px; }
    .hero-actions { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
    .hero-cta {
        display: inline-flex; align-items: center; gap: 8px;
        background: #b7ff18; color: #111; font-weight: 800; font-size: 16px;
        padding: 13px 24px; border-radius: 10px; text-decoration: none;
        transition: background 160ms, transform 160ms, box-shadow 160ms;
    }
    .hero-cta:hover { background: #a3e800; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(183,255,24,.4); }
    .hero-cta-ghost {
        color: rgba(255,255,255,.75); font-weight: 600; font-size: 15px;
        text-decoration: none; border-bottom: 1px solid rgba(255,255,255,.25);
        transition: color 160ms, border-color 160ms; padding-bottom: 2px;
    }
    .hero-cta-ghost:hover { color: #fff; border-color: #fff; }
    .hero-stats { display: flex; gap: 40px; margin-top: 48px; padding-top: 36px; border-top: 1px solid rgba(255,255,255,.1); }
    .hero-stat-num { font-size: 28px; font-weight: 900; color: #b7ff18; display: block; }
    .hero-stat-label { font-size: 13px; color: rgba(255,255,255,.5); font-weight: 500; }

    .home-pricing {
        margin: 32px auto; padding: 32px 36px;
    }
    .pricing-grid {
        display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin: 20px 0 0;
    }
    .pricing-card {
        border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px;
        background: #fafafa; transition: border-color 160ms, box-shadow 160ms;
    }
    .pricing-card:hover { border-color: #b7ff18; box-shadow: 0 0 0 3px rgba(183,255,24,.15); }
    .pricing-card-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #6b7280; margin-bottom: 10px; }
    .pricing-card-amount { font-size: 28px; font-weight: 900; letter-spacing: -1px; color: #111; }
    .pricing-card-desc { font-size: 13px; color: #6b7280; margin-top: 6px; }
    .pricing-card--featured { background: #111; border-color: #111; }
    .pricing-card--featured .pricing-card-label { color: rgba(255,255,255,.5); }
    .pricing-card--featured .pricing-card-amount { color: #b7ff18; }
    .pricing-card--featured .pricing-card-desc { color: rgba(255,255,255,.5); }

    @media (max-width: 680px) {
        .hero { padding: 60px 5vw 70px; min-height: auto; }
        .hero-stats { gap: 24px; }
        .pricing-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
{{-- Hero --}}
<section class="hero">
    <div class="hero-inner">
        <div class="hero-eyebrow">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="18.5" cy="17.5" r="3.5"/><path d="M5.5 14V7h9l3 7"/><path d="M5.5 14H15"/></svg>
            GOWES · Sewa Sepeda
        </div>
        <h1 class="hero-title">Jelajahi kota dengan<br>cara yang lebih <em>bebas</em>.</h1>
        <p class="hero-desc">Temukan sepeda yang sesuai, pilih jadwal penggunaan, dan nikmati setiap momen perjalanan bersama GOWES.</p>
        <div class="hero-actions">
            <a class="hero-cta" href="{{ route('bikes.index') }}">
                Jelajahi Sepeda
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
            </a>
            @guest
            <a class="hero-cta-ghost" href="{{ route('register') }}">Daftar Gratis →</a>
            @endguest
        </div>
        <div class="hero-stats">
            <div>
                <span class="hero-stat-num">Rp35rb</span>
                <span class="hero-stat-label">Mulai dari</span>
            </div>
            <div>
                <span class="hero-stat-num">24 Jam</span>
                <span class="hero-stat-label">Durasi maks</span>
            </div>
            <div>
                <span class="hero-stat-num">Cepat</span>
                <span class="hero-stat-label">Pemesanan online</span>
            </div>
        </div>
    </div>
</section>

{{-- Pricing --}}
<section class="wide-card home-pricing">
    <h2 style="font-size:20px;margin-bottom:4px">Tarif Sewa</h2>
    <p class="subtitle">Harga transparan, tanpa biaya tersembunyi.</p>
    <div class="pricing-grid">
        <div class="pricing-card">
            <div class="pricing-card-label">4 Jam Pertama</div>
            <div class="pricing-card-amount">Rp 35.000</div>
            <div class="pricing-card-desc">Nikmati 4 jam pertama dengan harga flat</div>
        </div>
        <div class="pricing-card">
            <div class="pricing-card-label">Setiap Jam Tambahan</div>
            <div class="pricing-card-amount">Rp 10.000</div>
            <div class="pricing-card-desc">Per jam setelah 4 jam pertama</div>
        </div>
        <div class="pricing-card pricing-card--featured">
            <div class="pricing-card-label">Tarif Maksimal</div>
            <div class="pricing-card-amount">Rp 60.000</div>
            <div class="pricing-card-desc">Untuk durasi 7–24 jam</div>
        </div>
    </div>
    <p class="muted-text" style="margin-top:16px">Harga akhir dihitung oleh server berdasarkan durasi dan tarif yang berlaku saat pemesanan.</p>
</section>
@endsection
