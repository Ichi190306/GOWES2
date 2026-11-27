<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GOWES')</title>
    <style>
        :root { --ink:#171717; --lime:#b7ff18; --muted:#6b7280; --line:#e5e7eb; --surface:#fff; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Inter, Arial, sans-serif; color:var(--ink); background:#f5f5f3; }
        a { color:inherit; }
        .shell { min-height:100vh; display:grid; grid-template-columns:220px 1fr; }
        .sidebar { background:var(--ink); color:white; padding:28px 20px; }
        .brand { font-size:28px; font-weight:900; letter-spacing:-1px; }
        .brand span { color:var(--lime); }
        .nav { display:flex; flex-direction:column; gap:8px; margin-top:36px; }
        .nav a,.nav button { border:0; background:transparent; color:white; text-decoration:none; padding:12px; text-align:left; cursor:pointer; font-size:15px; }
        .nav a:hover,.nav button:hover { background:#292929; border-radius:10px; }
        .main { padding:32px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; }
        .card { max-width:480px; margin:60px auto; background:var(--surface); border:1px solid var(--line); border-radius:18px; padding:28px; box-shadow:0 12px 30px rgba(0,0,0,.06); }
        .wide-card { max-width:960px; margin:24px auto; background:var(--surface); border:1px solid var(--line); border-radius:18px; padding:28px; }
        h1 { margin:0 0 8px; letter-spacing:-1px; }
        .subtitle { color:var(--muted); margin:0 0 24px; }
        .field { margin-bottom:16px; }
        label { display:block; font-weight:700; margin-bottom:7px; }
        input { width:100%; border:1px solid #d1d5db; border-radius:10px; padding:12px 14px; font-size:16px; }
        input:focus { outline:3px solid rgba(183,255,24,.55); border-color:#79a800; }
        .button { display:inline-flex; justify-content:center; width:100%; border:0; border-radius:10px; padding:13px 16px; background:var(--lime); color:#171717; font-weight:800; text-decoration:none; cursor:pointer; }
        .text-link { color:#4d6800; font-weight:700; }
        .error { color:#b91c1c; background:#fee2e2; border-radius:8px; padding:10px 12px; margin:8px 0 0; font-size:14px; }
        .errors { list-style:none; padding:0; margin:12px 0 18px; }
        .profile-row { display:grid; grid-template-columns:180px 1fr; border-bottom:1px solid var(--line); padding:14px 0; }
        .profile-row strong { color:var(--muted); }
        .guest-header { display:flex; align-items:center; justify-content:space-between; padding:16px 5vw; background:var(--ink); color:#fff; }
        .guest-nav { display:flex; align-items:center; gap:18px; }
        .guest-nav a { text-decoration:none; font-weight:700; }
        .guest-nav .join { background:var(--lime); color:var(--ink); padding:10px 14px; border-radius:9px; }
        .page-heading { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:22px; }
        .action-link { display:inline-block; padding:10px 14px; border-radius:9px; background:var(--lime); color:var(--ink); font-weight:800; text-decoration:none; }
        .secondary-link { color:#405800; font-weight:700; }
        .panel { background:#fff; border:1px solid var(--line); border-radius:14px; padding:18px; margin-bottom:18px; }
        .filter-form { display:flex; flex-wrap:wrap; align-items:end; gap:12px; }
        .filter-form .field { flex:1 1 180px; margin:0; }
        select, textarea { width:100%; border:1px solid #d1d5db; border-radius:10px; padding:11px 12px; font:inherit; background:#fff; }
        textarea { min-height:110px; resize:vertical; }
        .table-wrap { overflow-x:auto; background:#fff; border:1px solid var(--line); border-radius:14px; }
        table { width:100%; border-collapse:collapse; min-width:720px; }
        th,td { padding:13px 15px; border-bottom:1px solid var(--line); text-align:left; vertical-align:middle; }
        th { background:#f9fafb; font-size:13px; text-transform:uppercase; letter-spacing:.04em; }
        .badge { display:inline-block; padding:5px 9px; border-radius:999px; background:#ecfccb; font-size:12px; font-weight:800; }
        .badge.muted { background:#e5e7eb; }
        .alert-success { background:#ecfccb; color:#365314; padding:12px 14px; border-radius:10px; margin-bottom:16px; }
        .form-actions { display:flex; align-items:center; gap:16px; margin-top:20px; }
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .form-grid .field { margin:0; }
        .form-grid .span-2 { grid-column:1 / -1; }
        .bike-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(230px,1fr)); gap:18px; }
        .bike-card { overflow:hidden; background:#fff; border:1px solid var(--line); border-radius:16px; }
        .bike-photo { display:flex; align-items:center; justify-content:center; min-height:190px; background:linear-gradient(135deg,#171717,#343434); color:#c7c7c7; text-align:center; padding:20px; font-size:13px; font-weight:800; letter-spacing:.08em; }
        .bike-card-body { padding:16px; }
        .bike-card-body h2 { font-size:20px; margin:7px 0; }
        .price { font-weight:900; font-size:20px; }
        .muted-text { color:var(--muted); }
        .detail-grid { display:grid; grid-template-columns:minmax(0,1.1fr) minmax(280px,.9fr); gap:26px; }
        .bike-detail-photo { min-height:360px; border-radius:16px; }
        .inline-form { display:inline; }
        .pagination { padding:16px; }
        @media (max-width:720px) {
            .shell { grid-template-columns:1fr; }
            .sidebar { position:static; }
            .nav { flex-direction:row; flex-wrap:wrap; margin-top:18px; }
            .main { padding:18px; }
            .card { margin:24px auto; padding:22px; }
            .profile-row { grid-template-columns:1fr; gap:6px; }
            .guest-header { align-items:flex-start; flex-direction:column; gap:12px; }
            .guest-nav { gap:12px; flex-wrap:wrap; }
            .page-heading { align-items:flex-start; flex-direction:column; }
            .form-grid,.detail-grid { grid-template-columns:1fr; }
            .form-grid .span-2 { grid-column:auto; }
            .bike-detail-photo { min-height:240px; }
        }
    </style>
</head>
<body>
    @auth
        <div class="shell">
            <aside class="sidebar">
                <div class="brand">GOWES<span>.</span></div>
                <nav class="nav">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}">Admin dashboard</a>
                        <a href="{{ route('admin.bookings.index') }}">Bookings</a>
                        <a href="{{ route('admin.categories.index') }}">Categories</a>
                        <a href="{{ route('admin.bike-models.index') }}">Bike Models</a>
                        <a href="{{ route('admin.bike-units.index') }}">Bike Units</a>
                    @else
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <a href="{{ route('bookings.index') }}">My bookings</a>
                    @endif
                    <a href="{{ route('bikes.index') }}">Explore Bikes</a>
                    <a href="{{ route('profile') }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Log out</button>
                    </form>
                </nav>
            </aside>
            <main class="main">
                @yield('content')
            </main>
        </div>
    @else
        <header class="guest-header">
            <a class="brand" href="{{ route('bikes.index') }}" style="color:#fff;text-decoration:none">GOWES<span>.</span></a>
            <nav class="guest-nav">
                <a href="{{ route('bikes.index') }}">Explore Bikes</a>
                <a href="{{ route('login') }}">Log in</a>
                <a class="join" href="{{ route('register') }}">Join GOWES</a>
            </nav>
        </header>
        <main>@yield('content')</main>
    @endauth
</body>
</html>
