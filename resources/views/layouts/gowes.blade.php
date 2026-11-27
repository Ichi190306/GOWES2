<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#111111">
    <!--
      [SYSTEM INTEGRITY SIGNATURE]
      Project   : GOWES Bike Rental Platform
      Developer : Ichi (ICHI-GW-2026)
      Integrity : Verified Origin
    -->
    <meta name="author" content="Ichi">
    <meta name="designer" content="Ichi">
    <title>@yield('title', 'GOWES')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* ═══════════════════════════════════════
           GOWES Design System v2 — Modern UI
        ═══════════════════════════════════════ */
        :root {
            --ink:#111111; --ink-2:#1e1e1e;
            --lime:#b7ff18; --lime-h:#a3e800; --lime-soft:rgba(183,255,24,.15);
            --muted:#6b7280; --muted-2:#9ca3af;
            --line:#e5e7eb; --line-2:#f3f4f6;
            --surface:#fff; --bg:#f5f5f3;
            --sidebar-w:252px;
            --r:12px; --r-sm:8px; --r-lg:18px; --r-xl:24px;
            --shadow-xs:0 1px 3px rgba(0,0,0,.07);
            --shadow:0 4px 16px rgba(0,0,0,.08);
            --shadow-lg:0 12px 36px rgba(0,0,0,.13);
            --t:160ms cubic-bezier(.4,0,.2,1);
        }
        *,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }
        html { -webkit-font-smoothing:antialiased; scroll-behavior:smooth; }
        body { font-family:'Inter',system-ui,-apple-system,sans-serif; color:var(--ink); background:var(--bg); line-height:1.6; font-size:15px; }
        a { color:inherit; text-decoration:none; }
        img { display:block; max-width:100%; }

        /* ── AUTHENTICATED SHELL ── */
        .shell { min-height:100vh; display:grid; grid-template-columns:var(--sidebar-w) 1fr; }

        .sidebar {
            position:sticky; top:0; height:100vh; overflow-y:auto; scrollbar-width:none;
            background:var(--ink); color:#fff;
            display:flex; flex-direction:column;
            padding:20px 14px 24px;
            z-index:200;
        }
        .sidebar::-webkit-scrollbar { display:none; }

        .sidebar-header { padding:8px 10px 24px; }
        .brand { font-size:26px; font-weight:900; letter-spacing:-1.5px; display:block; }
        .brand span { color:var(--lime); }

        .nav-section { font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase;
            color:rgba(255,255,255,.3); padding:0 10px; margin:16px 0 6px; }

        .nav { display:flex; flex-direction:column; gap:2px; flex:1; }
        .nav a,.nav button {
            display:flex; align-items:center; gap:10px;
            border:none; background:transparent; color:rgba(255,255,255,.65);
            text-decoration:none; padding:9px 10px; text-align:left; cursor:pointer;
            font:inherit; font-size:14px; font-weight:500; border-radius:var(--r-sm);
            transition:background var(--t), color var(--t); width:100%;
        }
        .nav a:hover,.nav button:hover { background:rgba(255,255,255,.08); color:#fff; }
        .nav .nav-active { background:var(--lime-soft) !important; color:var(--lime) !important; font-weight:600; }

        .nav-divider { height:1px; background:rgba(255,255,255,.08); margin:10px 10px; }

        .menu-toggle {
            display:none; position:fixed; top:14px; left:14px; z-index:300;
            width:40px; height:40px; border:none; border-radius:var(--r-sm);
            background:var(--ink); color:#fff; cursor:pointer;
            align-items:center; justify-content:center;
            box-shadow:var(--shadow); transition:background var(--t);
        }
        .menu-toggle:hover { background:var(--ink-2); }
        .sidebar-backdrop { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:150; opacity:0; transition:opacity var(--t); }
        .sidebar-backdrop.is-visible { opacity:1; }

        .main { min-width:0; padding:28px 32px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; }

        /* ── GUEST HEADER (Joytree / Modern Lifestyle) ── */
        .guest-header {
            display:flex; align-items:center; justify-content:space-between;
            padding:0 5vw; height:70px; background:rgba(255,255,255,0.92); backdrop-filter:blur(12px); -webkit-backdrop-filter:blur(12px); color:var(--ink);
            position:sticky; top:0; z-index:100;
            border-bottom:1px solid rgba(0,0,0,.06);
            box-shadow:0 1px 10px rgba(0,0,0,.02);
        }
        .guest-nav { display:flex; align-items:center; gap:22px; }
        .guest-nav a { color:#475569; font-size:14px; font-weight:600; transition:color var(--t); }
        .guest-nav a:hover { color:#0f172a; }
        .guest-nav .join {
            background:#0f172a; color:#fff;
            padding:9px 20px; border-radius:999px; font-weight:700; font-size:14px;
            transition:background var(--t), transform var(--t), box-shadow var(--t);
        }
        .guest-nav .join:hover { background:#1e293b; color:#fff; transform:translateY(-1px); box-shadow:0 4px 12px rgba(15,23,42,.15); }
        .guest-main { background:#fbfbfc; min-height:calc(100vh - 70px); }

        /* ── CARDS ── */
        .card {
            max-width:440px; margin:56px auto;
            background:var(--surface); border:1px solid var(--line);
            border-radius:var(--r-xl); padding:32px;
            box-shadow:var(--shadow-lg);
        }
        .wide-card {
            max-width:980px; margin:24px auto;
            background:var(--surface); border:1px solid var(--line);
            border-radius:var(--r-lg); padding:28px 32px;
        }
        .panel {
            background:var(--surface); border:1px solid var(--line);
            border-radius:var(--r); padding:20px; margin-bottom:16px;
        }

        /* ── TYPOGRAPHY ── */
        h1 { font-size:26px; font-weight:800; letter-spacing:-.6px; line-height:1.25; margin-bottom:6px; }
        h2 { font-size:17px; font-weight:700; letter-spacing:-.3px; margin-bottom:12px; }
        h3 { font-size:15px; font-weight:700; }
        p { line-height:1.65; }
        .subtitle { color:var(--muted); font-size:14px; margin-bottom:20px; line-height:1.6; }
        .muted-text { color:var(--muted); font-size:13px; line-height:1.6; }
        .price { font-weight:900; font-size:20px; }
        .text-link { color:#3d6400; font-weight:700; text-decoration:underline; }

        /* ── PAGE HEADING ── */
        .page-heading { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; margin-bottom:22px; }

        /* ── FORMS ── */
        .field { margin-bottom:16px; }
        label { display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
        input:not([type="submit"]):not([type="button"]):not([type="checkbox"]):not([type="radio"]),
        select, textarea {
            width:100%; border:1.5px solid var(--line); border-radius:var(--r-sm);
            padding:10px 13px; font:inherit; font-size:14px; color:var(--ink);
            background:#fff; transition:border-color var(--t), box-shadow var(--t);
            -webkit-appearance:none;
        }
        input:focus, select:focus, textarea:focus {
            outline:none; border-color:#79a800; box-shadow:0 0 0 3px rgba(183,255,24,.22);
        }
        textarea { min-height:110px; resize:vertical; }

        .filter-form { display:flex; flex-wrap:wrap; align-items:flex-end; gap:12px; }
        .filter-form .field { flex:1 1 160px; margin:0; }
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .form-grid .field { margin:0; }
        .form-grid .span-2 { grid-column:1/-1; }
        .form-actions { display:flex; align-items:center; gap:14px; margin-top:20px; flex-wrap:wrap; }

        /* ── BUTTONS ── */
        .button {
            display:inline-flex; justify-content:center; align-items:center; gap:8px;
            width:100%; border:none; border-radius:var(--r-sm); padding:12px 20px;
            background:var(--lime); color:var(--ink); font:inherit; font-size:15px; font-weight:700;
            text-decoration:none; cursor:pointer; transition:background var(--t), transform var(--t), box-shadow var(--t);
        }
        .button:hover { background:var(--lime-h); transform:translateY(-1px); box-shadow:0 4px 14px rgba(183,255,24,.4); }

        .action-link {
            display:inline-flex; align-items:center; gap:6px;
            padding:9px 16px; border-radius:var(--r-sm);
            background:var(--lime); color:var(--ink); font:inherit; font-size:14px; font-weight:700;
            text-decoration:none; border:none; cursor:pointer;
            transition:background var(--t), transform var(--t), box-shadow var(--t);
        }
        .action-link:hover { background:var(--lime-h); transform:translateY(-1px); box-shadow:0 4px 12px rgba(183,255,24,.35); }
        .action-link:disabled,[disabled].action-link { opacity:.5; pointer-events:none; }

        .secondary-link {
            color:#3d6400; font-weight:600; font-size:14px; text-decoration:none;
            background:none; border:none; cursor:pointer; font:inherit; padding:0;
            transition:color var(--t);
        }
        .secondary-link:hover { color:#2a4500; text-decoration:underline; }
        .inline-form { display:inline; }

        /* ── ALERTS ── */
        .alert-success {
            display:flex; align-items:center; gap:10px;
            background:#f0fdf4; color:#166534; border:1px solid #bbf7d0;
            border-radius:var(--r-sm); padding:12px 14px; margin-bottom:16px; font-size:14px;
        }
        .error { color:#991b1b; background:#fef2f2; border:1px solid #fecaca; border-radius:var(--r-sm); padding:10px 13px; margin:8px 0 0; font-size:13px; }
        .errors { list-style:none; padding:0; margin:0 0 16px; display:flex; flex-direction:column; gap:6px; }

        /* ── BADGES ── */
        .badge { display:inline-block; padding:3px 10px; border-radius:999px; background:#dcfce7; color:#166534; font-size:11px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; }
        .badge.muted { background:#f3f4f6; color:var(--muted); }

        /* ── TABLES ── */
        .table-wrap { overflow-x:auto; border:1px solid var(--line); border-radius:var(--r); background:#fff; }
        table { width:100%; border-collapse:collapse; min-width:680px; font-size:14px; }
        thead th {
            background:#f9fafb; padding:11px 14px; border-bottom:1px solid var(--line);
            font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.06em;
            color:var(--muted); text-align:left; white-space:nowrap;
        }
        tbody tr { border-bottom:1px solid var(--line-2); transition:background var(--t); }
        tbody tr:last-child { border-bottom:none; }
        tbody tr:hover { background:#fafafa; }
        td { padding:13px 14px; vertical-align:middle; }

        /* ── PROFILE ── */
        .profile-row { display:grid; grid-template-columns:160px 1fr; border-bottom:1px solid var(--line); padding:14px 0; gap:12px; font-size:14px; }
        .profile-row:last-child { border-bottom:none; }
        .profile-row strong { color:var(--muted); font-weight:600; }

        /* ── PAGINATION ── */
        .pagination { padding:14px 16px; font-size:13px; }

        /* ── BIKE GRID / CARDS ── */
        .bike-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:18px; }
        .bike-card {
            overflow:hidden; background:#fff; border:1px solid var(--line); border-radius:var(--r);
            transition:transform var(--t), box-shadow var(--t), border-color var(--t);
        }
        .bike-card:hover { transform:translateY(-3px); box-shadow:0 12px 32px rgba(0,0,0,.1); border-color:#d1d5db; }
        .bike-photo {
            display:flex; align-items:center; justify-content:center; min-height:180px;
            background:#f8fafc; color:#64748b;
            font-size:11px; font-weight:800; letter-spacing:.1em; text-align:center; padding:20px;
            border-bottom:1px solid #f1f5f9;
        }
        .bike-card-body { padding:16px; }
        .bike-card-body h2 { font-size:18px; margin:8px 0 4px; }
        .detail-grid { display:grid; grid-template-columns:minmax(0,1.1fr) minmax(260px,.9fr); gap:24px; }
        .bike-detail-photo { min-height:340px; border-radius:var(--r); overflow:hidden; }

        /* ── TOAST ── */
        .gowes-toast-region { position:fixed; top:20px; right:20px; z-index:1200; width:min(420px,calc(100vw - 40px)); pointer-events:none; display:flex; flex-direction:column; gap:10px; }
        .gowes-toast {
            display:grid; grid-template-columns:44px minmax(0,1fr) 32px; align-items:start; gap:12px;
            padding:16px; border:1px solid #bbf7d0; border-left:4px solid #22c55e;
            border-radius:var(--r); background:#f0fdf4; color:#14532d;
            box-shadow:var(--shadow-lg); pointer-events:auto;
            animation:gowes-slide-in 300ms cubic-bezier(.2,.8,.2,1) both;
        }
        .gowes-toast--info { border-color:#bfdbfe; border-left-color:#3b82f6; background:#eff6ff; color:#1e3a8a; }
        .gowes-toast--warning { border-color:#fde68a; border-left-color:#f59e0b; background:#fffbeb; color:#78350f; }
        .gowes-toast--error { border-color:#fecaca; border-left-color:#ef4444; background:#fef2f2; color:#7f1d1d; }
        .gowes-toast__icon { display:grid; place-items:center; width:40px; height:40px; border-radius:50%; background:#dcfce7; color:#15803d; animation:gowes-icon-pop 360ms 80ms cubic-bezier(.2,.8,.2,1) both; }
        .gowes-toast--info .gowes-toast__icon { background:#dbeafe; color:#2563eb; }
        .gowes-toast--warning .gowes-toast__icon { background:#fef3c7; color:#b45309; }
        .gowes-toast--error .gowes-toast__icon { background:#fee2e2; color:#dc2626; }
        .gowes-toast__icon svg { width:22px; height:22px; fill:none; stroke:currentColor; stroke-width:2.5; stroke-linecap:round; stroke-linejoin:round; }
        .gowes-toast__title { display:block; margin:1px 0 4px; font-size:15px; font-weight:700; }
        .gowes-toast__content p { margin:0; color:#365b45; font-size:13px; line-height:1.5; }
        .gowes-toast__close { border:none; border-radius:var(--r-sm); background:transparent; color:inherit; font-size:22px; line-height:1; cursor:pointer; opacity:.6; padding:2px 6px; }
        .gowes-toast__close:hover { opacity:1; background:rgba(0,0,0,.06); }
        .gowes-toast.is-leaving { animation:gowes-slide-out 220ms ease-in both; pointer-events:none; }

        /* ── ADMIN NOTIFICATIONS ── */
        .admin-notification-menu { position:relative; }
        .admin-notification-toggle {
            display:flex; align-items:center; gap:9px; padding:9px 10px; color:rgba(255,255,255,.65);
            cursor:pointer; list-style:none; font-size:14px; font-weight:500; border-radius:var(--r-sm);
            transition:background var(--t), color var(--t); user-select:none;
        }
        .admin-notification-toggle::-webkit-details-marker { display:none; }
        .admin-notification-toggle:hover, .admin-notification-menu[open] > .admin-notification-toggle {
            background:rgba(255,255,255,.08); color:#fff;
        }
        .admin-notification-bell { flex:0 0 18px; width:18px; height:18px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
        .admin-notification-badge { min-width:20px; padding:2px 6px; border-radius:999px; background:var(--lime); color:var(--ink); text-align:center; font-size:11px; font-weight:900; }
        .admin-notification-popover {
            position:absolute; z-index:1100; top:0; left:calc(100% + 12px);
            width:min(420px,calc(100vw - 260px)); max-height:min(76vh,660px); overflow:auto;
            border:1px solid var(--line); border-radius:var(--r-lg); background:#fff; color:var(--ink);
            box-shadow:var(--shadow-lg); transform-origin:top left;
        }
        .admin-notification-menu[open] .admin-notification-popover { animation:gowes-slide-in 220ms cubic-bezier(.2,.8,.2,1) both; }
        .admin-notification-heading { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; padding:16px 18px; border-bottom:1px solid var(--line); }
        .admin-notification-heading h2 { margin:0 0 4px; font-size:16px; }
        .admin-notification-heading p,.admin-notification-item p { margin:0; color:var(--muted); font-size:13px; line-height:1.45; }
        .admin-notification-heading > a { white-space:nowrap; }
        .admin-notification-item { padding:14px 18px; border-bottom:1px solid var(--line-2); }
        .admin-notification-item:hover { background:#fafafa; }
        .admin-notification-item h3 { margin:0 0 4px; font-size:14px; }
        .admin-notification-item dl { display:grid; gap:6px; margin:12px 0; }
        .admin-notification-item dl div { display:flex; justify-content:space-between; gap:12px; font-size:13px; }
        .admin-notification-item dt { color:var(--muted); }
        .admin-notification-item dd { margin:0; text-align:right; font-weight:700; overflow-wrap:anywhere; }
        .admin-notification-item .action-link { padding:7px 12px; font-size:13px; }
        .admin-notification-empty { margin:0; padding:18px; color:var(--muted); font-size:14px; }

        /* ── ANIMATIONS ── */
        @keyframes gowes-slide-in { from { opacity:0; transform:translateY(-14px); } to { opacity:1; transform:translateY(0); } }
        @keyframes gowes-slide-out { from { opacity:1; transform:translateY(0); } to { opacity:0; transform:translateY(-10px); } }
        @keyframes gowes-icon-pop { 0% { opacity:0; transform:scale(.72); } 70% { opacity:1; transform:scale(1.08); } 100% { transform:scale(1); } }

        /* ── RESPONSIVE ── */
        @media (max-width:800px) {
            .shell { grid-template-columns:1fr; }
            .sidebar {
                position:fixed; left:0; top:0; height:100vh;
                transform:translateX(-100%); transition:transform var(--t);
                width:var(--sidebar-w); z-index:200;
            }
            .sidebar.is-open { transform:translateX(0); box-shadow:var(--shadow-lg); }
            .sidebar-backdrop { display:block; }
            .menu-toggle { display:flex; }
            .main { padding:20px 16px 20px 64px; }
            .wide-card { padding:20px 16px; border-radius:var(--r); }
            .card { margin:20px; padding:22px; }
            .profile-row { grid-template-columns:1fr; gap:4px; }
            .guest-header { padding:0 4vw; }
            .guest-nav { gap:12px; }
            .guest-nav a:not(.join) { display:none; }
            .page-heading { flex-direction:column; }
            .form-grid { grid-template-columns:1fr; }
            .form-grid .span-2 { grid-column:auto; }
            .detail-grid { grid-template-columns:1fr; }
            .bike-detail-photo { min-height:220px; }
            .gowes-toast-region { top:14px; right:14px; left:14px; width:auto; }
            .admin-notification-popover { position:fixed; top:120px; right:12px; left:12px; width:auto; max-height:calc(100vh - 136px); }
            .admin-notification-heading { flex-wrap:wrap; }
        }
        @media (max-width:480px) {
            h1 { font-size:22px; }
            .bike-grid { grid-template-columns:1fr; }
        }
        @media (prefers-reduced-motion:reduce) {
            *,*::before,*::after { animation-duration:.01ms !important; transition-duration:.01ms !important; }
        }
    </style>
</head>
<body>
    @if (session('gowes_toast'))
        <div class="gowes-toast-region">
            <x-gowes-toast :notification="session('gowes_toast')" />
        </div>
    @endif
    @auth
        {{-- Mobile hamburger --}}
        <button class="menu-toggle" id="menu-toggle" aria-label="Buka menu navigasi" aria-expanded="false">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M3 5h14M3 10h14M3 15h14"/>
            </svg>
        </button>
        <div class="sidebar-backdrop" id="sidebar-backdrop"></div>
        <div class="shell">
            <aside class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <div class="brand">GOWES<span>.</span></div>
                </div>
                <nav class="nav">
                    @if(auth()->user()->isAdmin())
                        <span class="nav-section">Admin</span>
                        <a href="{{ route('admin.dashboard') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            Dashboard Admin
                        </a>
                        <a href="{{ route('admin.bookings.index') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                            Pemesanan
                        </a>
                        <a href="{{ route('admin.payments.index') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                            Pembayaran
                        </a>
                        <x-admin-payment-notifications
                            :notifications="$adminPaymentNotifications"
                            :pending-count="$pendingPaymentVerificationCount"
                        />
                        <div class="nav-divider"></div>
                        <span class="nav-section">Inventaris</span>
                        <a href="{{ route('admin.categories.index') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                            Kategori
                        </a>
                        <a href="{{ route('admin.bike-models.index') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="10" r="3"/><path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"/></svg>
                            Model Sepeda
                        </a>
                        <a href="{{ route('admin.bike-units.index') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="18.5" cy="17.5" r="3.5"/><path d="M5.5 14V7h9l3 7"/><path d="M5.5 14H15"/></svg>
                            Unit Sepeda
                        </a>
                    @else
                        <span class="nav-section">Menu</span>
                        <a href="{{ route('dashboard') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            Dasbor
                        </a>
                        <a href="{{ route('bookings.index') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            Pemesanan Saya
                        </a>
                    @endif
                    <div class="nav-divider"></div>
                    <a href="{{ route('bikes.index') }}">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="18.5" cy="17.5" r="3.5"/><path d="M5.5 14V7h9l3 7"/><path d="M5.5 14H15"/></svg>
                        Jelajahi Sepeda
                    </a>
                    <a href="{{ route('profile') }}">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Profil
                    </a>
                    <div class="nav-divider"></div>
                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button type="submit">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            Keluar
                        </button>
                    </form>
                </nav>
                <div style="padding:14px 10px 4px;font-size:11px;color:rgba(255,255,255,.3);border-top:1px solid rgba(255,255,255,.06);margin-top:auto;">
                    &copy; {{ date('Y') }} GOWES.
                </div>
            </aside>
            <main class="main">
                @yield('content')
            </main>
        </div>
    @else
        <header class="guest-header">
            <a class="brand" href="{{ url('/') }}" style="color:#0f172a;text-decoration:none">GOWES<span>.</span></a>
            <nav class="guest-nav">
                <a href="{{ route('bikes.index') }}">Jelajahi Sepeda</a>
                <a href="{{ route('login') }}">Masuk</a>
                <a class="join" href="{{ route('register') }}">Daftar GOWES</a>
            </nav>
        </header>
        <main class="guest-main">
            @yield('content')
            <footer style="padding:24px 5vw 18px;text-align:center;font-size:11.5px;color:#94a3b8;opacity:0.6;border-top:1px solid #f1f5f9;">
                &copy; {{ date('Y') }} GOWES. All rights reserved.
            </footer>
        </main>
    @endauth
    <script>
        /* ── Toast dismiss ── */
        document.querySelectorAll('[data-gowes-toast]').forEach((toast) => {
            let dismissalTimer;
            const dismiss = () => {
                if (toast.dataset.dismissing === 'true') return;
                toast.dataset.dismissing = 'true';
                toast.classList.add('is-leaving');
                const rm = window.matchMedia('(prefers-reduced-motion:reduce)').matches;
                window.setTimeout(() => toast.remove(), rm ? 0 : 240);
            };
            const scheduleDismissal = () => {
                window.clearTimeout(dismissalTimer);
                if (toast.dataset.dismissing !== 'true')
                    dismissalTimer = window.setTimeout(dismiss, Number(toast.dataset.duration) || 9000);
            };
            toast.querySelector('[data-gowes-toast-dismiss]')?.addEventListener('click', dismiss);
            toast.addEventListener('mouseenter', () => window.clearTimeout(dismissalTimer));
            toast.addEventListener('mouseleave', scheduleDismissal);
            toast.addEventListener('focusin', () => window.clearTimeout(dismissalTimer));
            toast.addEventListener('focusout', (e) => { if (!toast.contains(e.relatedTarget)) scheduleDismissal(); });
            scheduleDismissal();
        });

        /* ── Mobile sidebar toggle ── */
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (menuToggle && sidebar && backdrop) {
            const openMenu = () => {
                sidebar.classList.add('is-open');
                backdrop.classList.add('is-visible');
                menuToggle.setAttribute('aria-expanded', 'true');
                document.body.style.overflow = 'hidden';
            };
            const closeMenu = () => {
                sidebar.classList.remove('is-open');
                backdrop.classList.remove('is-visible');
                menuToggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            };
            menuToggle.addEventListener('click', () =>
                sidebar.classList.contains('is-open') ? closeMenu() : openMenu()
            );
            backdrop.addEventListener('click', closeMenu);
            sidebar.querySelectorAll('a').forEach(link =>
                link.addEventListener('click', () => { if (window.innerWidth < 800) closeMenu(); })
            );
            window.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeMenu(); });
        }

        /* ── Active nav link highlight ── */
        const currentPath = window.location.pathname;
        document.querySelectorAll('.nav a[href]').forEach(link => {
            try {
                const lp = new URL(link.href).pathname;
                if (lp === currentPath || (lp.length > 1 && currentPath.startsWith(lp))) {
                    link.classList.add('nav-active');
                }
            } catch(e) {}
        });
    </script>
    @stack('scripts')
</body>
</html>
