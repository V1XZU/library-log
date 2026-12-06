<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Shelf') · Folio Library Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --paper:#f6f1e7; --card:#fffdf8; --ink:#1f2a24; --pine:#1f5c46; --rust:#b3402a; --gold:#c8923a; }
        body { background: var(--paper); color: var(--ink); font-family: Inter, system-ui, sans-serif; }
        h1, h2, h3, .brand { font-family: Fraunces, Georgia, serif; }
        .topbar { background: var(--pine); border-bottom: 4px solid var(--gold); }
        .topbar .brand { color: #fff; font-size: 1.5rem; text-decoration: none; }
        .topbar .nav-link { color: #d9eadf; font-weight: 500; }
        .topbar .nav-link.active, .topbar .nav-link:hover { color: #fff; border-bottom: 2px solid var(--gold); }
        .paper { background: var(--card); border: 1px solid #e6dcc6; border-radius: 14px; box-shadow: 0 2px 0 #e6dcc6; }
        .stat { padding: 1rem 1.25rem; }
        .stat .n { font-family: Fraunces, serif; font-size: 2rem; line-height: 1; }
        .chip { color:#fff; padding:.15rem .6rem; border-radius:999px; font-size:.78rem; font-weight:600; white-space:nowrap; }
        .btn-pine { background: var(--pine); color:#fff; } .btn-pine:hover { background:#174a38; color:#fff; }
        .table > :not(caption) > * > * { background: transparent; }
        .table-danger > td { background: #f8d7d2 !important; }
        .table-danger > td:first-child { border-left: 5px solid var(--rust); }
        thead th { font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:#6b6b5e; }
        .pill-tabs .nav-link { color: var(--ink); border-radius: 999px; }
        .pill-tabs .nav-link.active { background: var(--pine); color:#fff; }
    </style>
</head>
<body>
<nav class="topbar navbar navbar-expand-md navbar-dark mb-4">
    <div class="container">
        <a class="brand navbar-brand" href="{{ route('books.index') }}">📖 Folio</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto gap-md-2">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">Books</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('borrowings.create') ? 'active' : '' }}" href="{{ route('borrowings.create') }}">Borrow a Book</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('borrowings.index') ? 'active' : '' }}" href="{{ route('borrowings.index') }}">Borrowing Log
                    @if($overdueCount > 0)<span class="badge rounded-pill text-bg-danger ms-1">{{ $overdueCount }} overdue</span>@endif
                </a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">⚠️ {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
