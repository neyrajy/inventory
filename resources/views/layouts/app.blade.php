
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | SmartStock AI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #101b32;
            --navy-light: #1b2944;
            --blue: #3478f6;
            --blue-dark: #2465df;
            --blue-soft: #edf4ff;
            --text: #17243b;
            --muted: #8490a4;
            --border: #e9edf4;
            --surface: #ffffff;
            --background: #f5f7fb;
            --green: #16a36a;
            --orange: #e99a32;
            --red: #df5b65;
            --shadow: 0 8px 30px rgba(26,43,75,.045);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: var(--navy);
            color: white;
            padding: 26px 17px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 32px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: linear-gradient(145deg,#478cff,#245bd0);
            display: grid;
            place-items: center;
            font-family: Manrope,sans-serif;
            font-size: 21px;
            font-weight: 800;
            box-shadow: 0 6px 18px rgba(52,120,246,.3);
        }

        .brand-name {
            font-family: Manrope,sans-serif;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-name span { color: #71a5ff; }

        .brand-sub {
            color: #94a5c1;
            font-size: 9px;
            margin-top: 3px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .nav-label {
            color: #7585a2;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            padding: 15px 12px 9px;
            text-transform: uppercase;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            border-radius: 10px;
            color: #b5c2d8;
            font-size: 12px;
            font-weight: 600;
            margin: 2px 0;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--navy-light);
            color: white;
        }

        .nav-link.active {
            box-shadow: inset 3px 0 #5792ff;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .nav-coming {
            margin-left: auto;
            font-size: 8px;
            color: #8494ae;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 20px 9px 0;
        }

        .sidebar-ai {
            padding: 15px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 13px;
            background: linear-gradient(145deg,#1d3154,#182640);
        }

        .sidebar-ai strong {
            display: block;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .sidebar-ai p {
            color: #a7b7d0;
            font-size: 10px;
            line-height: 1.6;
            margin: 0;
        }

        .ai-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
            font-size: 9px;
            color: #81d9b0;
        }

        .ai-status:before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #37cf8b;
        }

        /* MAIN AREA */

        .main-area {
            min-width: 0;
            flex: 1;
        }

        .topbar {
            min-height: 72px;
            padding: 0 35px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 11px;
        }

        .breadcrumb strong { color: var(--text); }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 37px;
            height: 37px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #eaf1ff;
            color: var(--blue);
            font-size: 12px;
            font-weight: 800;
        }

        .profile-name {
            font-size: 11px;
            font-weight: 800;
        }

        .profile-role {
            font-size: 9px;
            color: var(--muted);
            margin-top: 3px;
        }

        .mobile-menu {
            display: none;
            border: 1px solid var(--border);
            background: white;
            border-radius: 9px;
            padding: 8px 11px;
            cursor: pointer;
        }

        /* PAGE CONTENT */

        .page-container {
            max-width: 1550px;
            margin: auto;
            padding: 32px 35px 45px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 26px;
        }

        .eyebrow {
            color: var(--blue);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .page-title {
            font-family: Manrope,sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.8px;
            margin: 0;
        }

        .page-description {
            color: var(--muted);
            font-size: 12px;
            margin: 7px 0 0;
        }

        /* BUTTONS */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            border-radius: 9px;
            border: 1px solid transparent;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary {
            background: var(--blue);
            color: white;
            box-shadow: 0 5px 13px rgba(52,120,246,.17);
        }

        .btn-primary:hover {
            background: var(--blue-dark);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: white;
            border-color: var(--border);
            color: var(--text);
        }

        .btn-secondary:hover { background: #f8faff; }

        .btn-danger {
            background: #fff0f1;
            color: var(--red);
            border-color: #f9d9dc;
        }

        /* CARDS AND TABLES */

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-body { padding: 21px; }

        .card-header {
            padding: 19px 21px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .card-title {
            font-family: Manrope,sans-serif;
            font-size: 13px;
            font-weight: 800;
            margin: 0;
        }

        .card-description {
            color: var(--muted);
            font-size: 10px;
            margin-top: 5px;
        }

        .table-wrap { overflow-x: auto; }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        .data-table th {
            padding: 13px 17px;
            text-align: left;
            color: #8995a8;
            font-size: 9px;
            letter-spacing: .8px;
            text-transform: uppercase;
            font-weight: 800;
            background: #fbfcfe;
        }

        .data-table td {
            padding: 14px 17px;
            border-top: 1px solid #f0f2f6;
            font-size: 11px;
            color: #536078;
            vertical-align: middle;
        }

        .data-table tbody tr:hover { background: #fafcff; }

        .data-table td a {
            color: var(--text);
            font-weight: 700;
        }

        .data-table td a:hover { color: var(--blue); }

        .muted { color: var(--muted); }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 800;
        }

        .badge-blue { background: #edf4ff; color: #3478f6; }
        .badge-green { background: #eaf8f1; color: #16a36a; }
        .badge-orange { background: #fff5e9; color: #c7801e; }
        .badge-red { background: #fff0f1; color: #df5b65; }
        .badge-gray { background: #f1f4f9; color: #68758a; }

        /* ALERTS */

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 11px;
            font-weight: 600;
        }

        .alert-success {
            background: #eaf8f1;
            border: 1px solid #cceedd;
            color: #14784f;
        }

        .alert-error {
            background: #fff0f1;
            border: 1px solid #f5d4d8;
            color: #b83c48;
        }

        /* FORMS */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-group.full { grid-column: 1 / -1; }

        .form-label {
            font-size: 10px;
            font-weight: 800;
            color: #536078;
        }

        .form-control {
            width: 100%;
            padding: 11px 13px;
            background: #fff;
            border: 1px solid #dfe5ee;
            border-radius: 9px;
            outline: none;
            color: var(--text);
            font-size: 11px;
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(52,120,246,.1);
        }

        .form-help {
            color: var(--muted);
            font-size: 9px;
        }

        /* PAGINATION */

        nav[aria-label="Pagination Navigation"] {
            padding: 16px 18px;
        }

        nav[aria-label="Pagination Navigation"] svg {
            width: 16px;
            height: 16px;
        }

        nav[aria-label="Pagination Navigation"] a,
        nav[aria-label="Pagination Navigation"] span {
            font-size: 10px;
        }

        /* FOOTER */

        .page-footer {
            padding-top: 28px;
            text-align: center;
            color: #9aa5b5;
            font-size: 9px;
        }

        @media(max-width: 1000px) {
            .sidebar { width: 215px; }
            .page-container { padding: 27px 22px; }
            .topbar { padding: 0 22px; }
        }

        @media(max-width: 700px) {
            .sidebar { display: none; }
            .topbar { min-height: 62px; padding: 0 15px; }
            .page-container { padding: 23px 14px 35px; }
            .page-title { font-size: 22px; }
            .mobile-menu { display: block; }
            .profile-info { display: none; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: auto; }
            .page-heading { align-items: flex-start; }
            .page-actions { width: 100%; }
        }
    </style>

    @stack('styles')
</head>

<body>
<div class="app-shell">

    <aside class="sidebar">
        <a href="{{ route('smartstock.dashboard') }}" class="brand">
            <div class="brand-icon">S</div>
            <div>
                <div class="brand-name">SmartStock <span>AI</span></div>
                <div class="brand-sub">Intelligent Inventory</div>
            </div>
        </a>

        <div class="nav-label">Workspace</div>

        <a href="{{ route('smartstock.dashboard') }}"
           class="nav-link {{ request()->routeIs('smartstock.dashboard') ? 'active' : '' }}">
            <span class="nav-icon">▦</span> Dashboard
        </a>

        <a href="{{ route('smartstock.items.index') }}"
           class="nav-link {{ request()->routeIs('smartstock.items.*') ? 'active' : '' }}">
            <span class="nav-icon">▤</span> Inventory
        </a>

        <a href="{{ route('smartstock.items.create') }}"
           class="nav-link {{ request()->routeIs('smartstock.items.create') ? 'active' : '' }}">
            <span class="nav-icon">＋</span> Add new item
        </a>

        <div class="nav-label">Management</div>

        <div class="nav-link" style="opacity:.65;cursor:default">
            <span class="nav-icon">▣</span> Assets
            <span class="nav-coming">Soon</span>
        </div>

        <div class="nav-link" style="opacity:.65;cursor:default">
            <span class="nav-icon">⇄</span> Procurement
            <span class="nav-coming">Soon</span>
        </div>

        <div class="nav-link" style="opacity:.65;cursor:default">
            <span class="nav-icon">▧</span> Suppliers
            <span class="nav-coming">Soon</span>
        </div>

        <div class="nav-label">Intelligence</div>

        <div class="nav-link" style="opacity:.65;cursor:default">
            <span class="nav-icon">✧</span> AI insights
            <span class="nav-coming">Soon</span>
        </div>

        <div class="nav-link" style="opacity:.65;cursor:default">
            <span class="nav-icon">▥</span> Reports
            <span class="nav-coming">Soon</span>
        </div>

        <div class="sidebar-bottom">
            <div class="sidebar-ai">
                <strong>✦ SmartStock Intelligence</strong>
                <p>Intelligent inventory management, forecasting and operational insights.</p>
                <div class="ai-status">Platform online</div>
            </div>
        </div>
    </aside>

    <main class="main-area">

        <header class="topbar">
            <div style="display:flex;align-items:center;gap:13px">
                <button class="mobile-menu" type="button" onclick="document.querySelector('.sidebar').style.display = document.querySelector('.sidebar').style.display === 'flex' ? 'none' : 'flex'">☰</button>

                <div class="breadcrumb">
                    SmartStock AI
                    <span style="margin:0 7px;color:#c4cbd6">/</span>
                    <strong>@yield('breadcrumb', 'Dashboard')</strong>
                </div>
            </div>

            <div class="topbar-right">
                <div class="profile">
                    <div class="avatar">SA</div>
                    <div class="profile-info">
                        <div class="profile-name">School Administrator</div>
                        <div class="profile-role">Inventory Management</div>
                    </div>
                </div>
            </div>
        </header>

        <div class="page-container">

            @if(session('success'))
                <div class="alert alert-success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    Please review the form. Some information needs correction.
                    <ul style="margin:8px 0 0;padding-left:18px">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @hasSection('page-heading')
                <section class="page-heading">
                    <div>
                        @hasSection('eyebrow')
                            <div class="eyebrow">@yield('eyebrow')</div>
                        @endif

                        <h1 class="page-title">@yield('page-heading')</h1>

                        @hasSection('page-description')
                            <p class="page-description">@yield('page-description')</p>
                        @endif
                    </div>

                    @hasSection('page-actions')
                        <div class="page-actions">
                            @yield('page-actions')
                        </div>
                    @endif
                </section>
            @endif

            @yield('content')

            <footer class="page-footer">
                SmartStock AI · Intelligent Inventory Management · © {{ date('Y') }}
            </footer>

        </div>
    </main>
</div>

@stack('scripts')
</body>
</html>
