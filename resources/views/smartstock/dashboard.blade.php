
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SmartStock AI | Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #101b32;
            --navy-light: #1b2944;
            --blue: #3478f6;
            --blue-soft: #edf4ff;
            --text: #17243b;
            --muted: #8490a4;
            --border: #e9edf4;
            --surface: #ffffff;
            --background: #f5f7fb;
            --green: #16a36a;
            --orange: #e99a32;
            --red: #df5b65;
            --shadow: 0 8px 30px rgba(26, 43, 75, .045);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        a { text-decoration: none; color: inherit; }

        .app {
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: var(--navy);
            color: #fff;
            padding: 27px 17px;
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
            background: linear-gradient(145deg, #478cff, #245bd0);
            display: grid;
            place-items: center;
            font-size: 21px;
            font-weight: 800;
            box-shadow: 0 6px 18px rgba(52,120,246,.3);
        }

        .brand-name {
            font-family: Manrope, sans-serif;
            font-weight: 800;
            font-size: 16px;
            letter-spacing: -.5px;
        }

        .brand-name span {
            color: #71a5ff;
        }

        .brand-sub {
            color: #94a5c1;
            font-size: 10px;
            margin-top: 3px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .nav-label {
            color: #7585a2;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            padding: 13px 12px 9px;
            text-transform: uppercase;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            border-radius: 10px;
            color: #b5c2d8;
            font-size: 13px;
            font-weight: 600;
            margin: 2px 0;
            transition: .2s;
        }

        .nav-link:hover, .nav-link.active {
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

        .sidebar-bottom {
            margin-top: auto;
            padding: 15px 9px 0;
        }

        .ai-card {
            padding: 16px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 13px;
            background: linear-gradient(145deg, #1d3154, #182640);
        }

        .ai-card strong {
            display: block;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .ai-card p {
            color: #a7b7d0;
            font-size: 11px;
            line-height: 1.6;
            margin: 0;
        }

        .ai-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
            font-size: 10px;
            color: #81d9b0;
        }

        .ai-status:before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #37cf8b;
        }

        /* Main workspace */
        .main {
            min-width: 0;
            flex: 1;
        }

        .topbar {
            height: 76px;
            padding: 0 36px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
        }

        .breadcrumb strong {
            color: var(--text);
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .icon-button {
            width: 38px;
            height: 38px;
            border: 1px solid var(--border);
            background: white;
            border-radius: 11px;
            display: grid;
            place-items: center;
            color: #69778e;
            font-size: 17px;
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
            font-weight: 800;
            font-size: 13px;
        }

        .profile-name {
            font-size: 12px;
            font-weight: 800;
        }

        .profile-role {
            font-size: 10px;
            color: var(--muted);
            margin-top: 3px;
        }

        .content {
            max-width: 1500px;
            margin: auto;
            padding: 34px 36px 45px;
        }

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .eyebrow {
            color: var(--blue);
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.6px;
            margin-bottom: 9px;
        }

        h1 {
            font-family: Manrope, sans-serif;
            font-size: 27px;
            letter-spacing: -1px;
            margin: 0;
            font-weight: 800;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            margin: 8px 0 0;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border-radius: 10px;
            padding: 12px 17px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            transition: .2s;
        }

        .button-primary {
            background: var(--blue);
            color: white;
            box-shadow: 0 5px 13px rgba(52,120,246,.2);
        }

        .button-primary:hover {
            background: #2465df;
            transform: translateY(-1px);
        }

        .button-secondary {
            border: 1px solid var(--border);
            background: white;
            color: var(--text);
        }

        /* Summary cards */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin: 29px 0;
        }

        .stat-card {
            padding: 21px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-label {
            color: #77849a;
            font-size: 12px;
            font-weight: 600;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            font-size: 18px;
        }

        .stat-icon.blue { background: #edf4ff; color: #3478f6; }
        .stat-icon.green { background: #eaf8f1; color: #16a36a; }
        .stat-icon.orange { background: #fff5e9; color: #e99a32; }

        .stat-number {
            font-family: Manrope, sans-serif;
            font-size: 31px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-top: 15px;
        }

        .stat-foot {
            color: #9aa5b5;
            font-size: 11px;
            margin-top: 5px;
        }

        /* Content panels */
        .section-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.8fr) minmax(250px, .85fr);
            gap: 18px;
            align-items: start;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .panel-header {
            padding: 20px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title {
            font-family: Manrope, sans-serif;
            font-size: 14px;
            font-weight: 800;
            margin: 0;
        }

        .panel-description {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .text-link {
            color: var(--blue);
            font-size: 11px;
            font-weight: 800;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            padding: 13px 18px;
            text-align: left;
            color: #8995a8;
            font-size: 9px;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 800;
            background: #fbfcfe;
        }

        td {
            padding: 15px 18px;
            border-top: 1px solid #f0f2f6;
            font-size: 11px;
            color: #536078;
        }

        td a {
            color: var(--text);
            font-weight: 800;
        }

        td a:hover { color: var(--blue); }

        .sku {
            color: #8a96a9;
            font-weight: 700;
            font-size: 10px;
        }

        .unit-badge {
            display: inline-block;
            padding: 5px 9px;
            background: #f1f4f9;
            color: #68758a;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
        }

        .empty {
            padding: 35px 20px;
            text-align: center;
            color: var(--muted);
            white-space: normal;
            line-height: 1.7;
        }

        /* Quick actions */
        .quick-actions {
            padding: 18px;
        }

        .action-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 10px;
            border-bottom: 1px solid #f0f2f6;
            transition: .2s;
        }

        .action-link:last-child { border-bottom: 0; }

        .action-link:hover {
            background: #f8faff;
            border-radius: 9px;
        }

        .action-icon {
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: var(--blue-soft);
            color: var(--blue);
            border-radius: 10px;
            font-size: 16px;
        }

        .action-text strong {
            display: block;
            font-size: 11px;
            font-weight: 800;
        }

        .action-text span {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 4px;
        }

        .action-arrow {
            margin-left: auto;
            color: #aab4c4;
        }

        .footer {
            color: #9aa5b5;
            font-size: 10px;
            text-align: center;
            padding-top: 30px;
        }

        .mobile-menu { display: none; }

        @media(max-width: 1050px) {
            .sidebar { width: 215px; }
            .content { padding: 28px 22px; }
            .topbar { padding: 0 22px; }
            .section-grid { grid-template-columns: 1fr; }
        }

        @media(max-width: 700px) {
            .sidebar { display: none; }
            .topbar { height: 64px; padding: 0 15px; }
            .content { padding: 25px 15px; }
            .stats { grid-template-columns: 1fr; gap: 11px; margin: 22px 0; }
            .stat-card { padding: 17px; }
            .stat-number { font-size: 27px; }
            h1 { font-size: 23px; }
            .profile-info { display: none; }
            .mobile-menu { display: grid; }
            .welcome { align-items: flex-start; }
            .welcome .button { width: 100%; }
            .panel-header { padding: 17px; }
        }
    </style>
</head>

<body>
<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">S</div>
            <div>
                <div class="brand-name">SmartStock <span>AI</span></div>
                <div class="brand-sub">Intelligent Inventory</div>
            </div>
        </div>

        <div class="nav-label">Workspace</div>

        <a href="{{ route('smartstock.dashboard') }}" class="nav-link active">
            <span class="nav-icon">▦</span> Dashboard
        </a>

        <a href="{{ route('smartstock.items.index') }}" class="nav-link">
            <span class="nav-icon">▤</span> Inventory
        </a>

        <a href="{{ route('smartstock.items.create') }}" class="nav-link">
            <span class="nav-icon">＋</span> Add new item
        </a>

        <div class="nav-label">Management</div>

        <a href="{{ route('smartstock.items.index') }}" class="nav-link">
            <span class="nav-icon">▣</span> Stock control
        </a>

        <a href="{{ route('smartstock.items.index') }}" class="nav-link">
            <span class="nav-icon">▧</span> Assets
        </a>

        <a href="{{ route('smartstock.items.index') }}" class="nav-link">
            <span class="nav-icon">⇄</span> Stock movements
        </a>

        <div class="nav-label">Intelligence</div>

        <a href="{{ route('smartstock.dashboard') }}" class="nav-link">
            <span class="nav-icon">✧</span> AI insights
        </a>

        <a href="{{ route('smartstock.dashboard') }}" class="nav-link">
            <span class="nav-icon">▥</span> Reports
        </a>

        <div class="sidebar-bottom">
            <div class="ai-card">
                <strong>✦ SmartStock Intelligence</strong>
                <p>Your intelligent inventory management workspace. AI forecasting and recommendations can be enabled as the platform develops.</p>
                <div class="ai-status">Platform online</div>
            </div>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main">

        <header class="topbar">
            <div class="breadcrumb">
                Workspace <span style="margin:0 8px;color:#c4cbd6">/</span>
                <strong>Dashboard</strong>
            </div>

            <div class="top-actions">
                <button class="icon-button mobile-menu" type="button" aria-label="Menu">☰</button>

                <div class="profile">
                    <div class="avatar">SA</div>
                    <div class="profile-info">
                        <div class="profile-name">School Administrator</div>
                        <div class="profile-role">Inventory Management</div>
                    </div>
                </div>
            </div>
        </header>

        <div class="content">

            <!-- WELCOME -->
            <section class="welcome">
                <div>
                    <div class="eyebrow">Overview · Inventory intelligence</div>
                    <h1>Good day, welcome back.</h1>
                    <p class="subtitle">Here's what's happening across your inventory operations.</p>
                </div>

                <a class="button button-primary" href="{{ route('smartstock.items.create') }}">
                    <span style="font-size:17px">＋</span>
                    Add inventory item
                </a>
            </section>

            <!-- KPI CARDS -->
            <section class="stats">

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Catalogue items</div>
                        <div class="stat-icon blue">▤</div>
                    </div>
                    <div class="stat-number">{{ number_format($itemCount) }}</div>
                    <div class="stat-foot">Total registered inventory items</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Stock movements</div>
                        <div class="stat-icon green">⇄</div>
                    </div>
                    <div class="stat-number">{{ number_format($movementCount) }}</div>
                    <div class="stat-foot">Recorded stock transactions</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Low stock alerts</div>
                        <div class="stat-icon orange">⚑</div>
                    </div>
                    <div class="stat-number">{{ number_format($lowStockCount) }}</div>
                    <div class="stat-foot">Items requiring stock review</div>
                </div>

            </section>

            <!-- MAIN CONTENT -->
            <section class="section-grid">

                <!-- RECENT ITEMS -->
                <div class="panel">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">Recently added items</h2>
                            <div class="panel-description">Latest additions to your inventory catalogue</div>
                        </div>

                        <a href="{{ route('smartstock.items.index') }}" class="text-link">
                            View all →
                        </a>
                    </div>

                    <div class="table-wrap">
                        <table>
                            <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Item details</th>
                                <th>Category</th>
                                <th>Unit</th>
                                <th>Reorder level</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($recentItems as $item)
                                <tr>
                                    <td class="sku">{{ $item->sku ?: '—' }}</td>
                                    <td>
                                        <a href="{{ route('smartstock.items.show', $item) }}">
                                            {{ $item->name }}
                                        </a>
                                    </td>
                                    <td>{{ $item->category?->name ?? 'Uncategorised' }}</td>
                                    <td><span class="unit-badge">{{ $item->unit }}</span></td>
                                    <td>{{ number_format($item->reorder_level) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty">
                                            <div style="font-size:28px;margin-bottom:8px">▤</div>
                                            <strong>No inventory items yet</strong><br>
                                            Start building your inventory catalogue by adding your first item.
                                            <div style="margin-top:14px">
                                                <a href="{{ route('smartstock.items.create') }}" class="text-link">
                                                    Add your first item →
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- QUICK ACTIONS -->
                <div class="panel">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">Quick actions</h2>
                            <div class="panel-description">Common inventory operations</div>
                        </div>
                    </div>

                    <div class="quick-actions">

                        <a href="{{ route('smartstock.items.create') }}" class="action-link">
                            <div class="action-icon">＋</div>
                            <div class="action-text">
                                <strong>Add new item</strong>
                                <span>Register inventory and supplies</span>
                            </div>
                            <span class="action-arrow">›</span>
                        </a>

                        <a href="{{ route('smartstock.items.index') }}" class="action-link">
                            <div class="action-icon">▤</div>
                            <div class="action-text">
                                <strong>Browse inventory</strong>
                                <span>View and manage catalogue items</span>
                            </div>
                            <span class="action-arrow">›</span>
                        </a>

                        <a href="{{ route('smartstock.items.index') }}" class="action-link">
                            <div class="action-icon">⇄</div>
                            <div class="action-text">
                                <strong>Stock control</strong>
                                <span>Review available inventory</span>
                            </div>
                            <span class="action-arrow">›</span>
                        </a>

                        <a href="{{ route('smartstock.dashboard') }}" class="action-link">
                            <div class="action-icon">✧</div>
                            <div class="action-text">
                                <strong>AI intelligence</strong>
                                <span>Forecasting and smart recommendations</span>
                            </div>
                            <span class="action-arrow">›</span>
                        </a>

                    </div>
                </div>

            </section>

            <div class="footer">
                SmartStock AI · Intelligent Inventory Management · © {{ date('Y') }}
            </div>

        </div>
    </main>
</div>
</body>
</html>
