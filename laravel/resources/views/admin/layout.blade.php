<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Basha Admin — @yield('title', 'Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @yield('head')
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f4f6f5;
            color: #1a1a1a;
        }
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 24px;
            background: #fff;
            border-bottom: 1px solid #e5e5e5;
            flex-wrap: wrap;
            gap: 12px;
        }
        header h1 { font-size: 18px; margin: 0; }
        nav { display: flex; gap: 4px; flex-wrap: wrap; }
        nav a {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
            color: #444;
            text-decoration: none;
        }
        nav a:hover { background: #f0f0f0; }
        nav a.active { background: #2f6f4f; color: #fff; }
        form.logout button, .btn {
            padding: 8px 14px;
            border: 1px solid #ddd;
            background: #fff;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            color: #1a1a1a;
            display: inline-block;
        }
        .btn-primary { background: #2f6f4f; color: #fff; border-color: #2f6f4f; }
        .btn-primary:hover { background: #275f43; }
        .btn-danger { color: #b3261e; border-color: #f3c8c4; }
        .btn-danger:hover { background: #fef2f2; }
        main { padding: 24px; max-width: 1200px; margin: 0 auto; }
        .page-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .page-head h2 { font-size: 20px; margin: 0; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 32px; }
        .stat-card {
            background: #fff;
            border-radius: 10px;
            padding: 18px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }
        .stat-card .value { font-size: 28px; font-weight: 600; }
        .stat-card .label { font-size: 13px; color: #666; margin-top: 4px; }
        section { margin-bottom: 36px; }
        section h2 { font-size: 15px; text-transform: uppercase; letter-spacing: .04em; color: #555; margin-bottom: 12px; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }
        th, td { text-align: left; padding: 10px 14px; font-size: 14px; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        th { background: #fafafa; font-weight: 600; color: #555; }
        tr:last-child td { border-bottom: none; }
        td.actions { white-space: nowrap; text-align: right; }
        td.actions a, td.actions button.link {
            font-size: 13px;
            margin-left: 12px;
            color: #2f6f4f;
            text-decoration: none;
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
        }
        td.actions button.link.danger, td.actions a.danger { color: #b3261e; }
        .empty { padding: 20px; color: #888; font-size: 14px; text-align: center; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .badge-placed, .badge-received { background: #eef2ff; color: #3730a3; }
        .badge-preparing { background: #fff7ed; color: #9a3412; }
        .badge-ready { background: #ecfdf5; color: #065f46; }
        .badge-served { background: #f0f9ff; color: #075985; }
        .badge-paid, .badge-completed { background: #f0fdf4; color: #166534; }
        .badge-cancelled { background: #fef2f2; color: #991b1b; }
        .badge-pending { background: #fffbeb; color: #92400e; }
        .badge-active { background: #ecfdf5; color: #065f46; }
        .badge-inactive { background: #f3f4f6; color: #4b5563; }
        .out-of-tolerance { color: #b3261e; font-weight: 600; }
        .flash { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .flash-success { background: #ecfdf5; color: #065f46; }
        .form-card {
            background: #fff;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
            max-width: 520px;
        }
        .form-card label { display: block; font-size: 13px; color: #555; margin: 0 0 4px; }
        .form-card input[type=text], .form-card input[type=number], .form-card input[type=email],
        .form-card input[type=password], .form-card select, .form-card textarea {
            width: 100%;
            padding: 9px 10px;
            margin-bottom: 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
        }
        .form-card .checkbox-row { display: flex; align-items: center; gap: 8px; margin-bottom: 14px; }
        .form-card .checkbox-row input { width: auto; margin: 0; }
        .form-card .error { color: #b3261e; font-size: 12px; margin: -10px 0 14px; }
        .form-card .row { display: flex; gap: 12px; }
        .form-card .row > * { flex: 1; }
        .price-grid { display: grid; grid-template-columns: 1fr 140px; gap: 8px 12px; align-items: center; margin-bottom: 14px; }
        .price-grid .grade-name { font-size: 14px; }
    </style>
</head>
<body>
    <header>
        <h1>Basha Admin</h1>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.staff.index') }}" class="{{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">Staff</a>
            <a href="{{ route('admin.tables.index') }}" class="{{ request()->routeIs('admin.tables.*') ? 'active' : '' }}">Tables</a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a>
            <a href="{{ route('admin.grades.index') }}" class="{{ request()->routeIs('admin.grades.*') ? 'active' : '' }}">Grades</a>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Menu</a>
        </nav>
        <form class="logout" method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Log out</button>
        </form>
    </header>

    <main>
        @if (session('status'))
            <div class="flash flash-success">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
