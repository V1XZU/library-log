<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Shelf') · Folio Library Log</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink:#0F1114;
            --slate:#2A2F3A;
            --steel:#515A6A;
            --cream:#ece3cf;
            --mute:#9aa3b2;
            --pine:#1f5c46;
            --pine-hi:#3f9a77;
            --rust:#d9573f;
            --gold:#c8923a;
        }

        [data-bs-theme=dark] {
            --bs-body-bg: var(--ink);
            --bs-body-color: var(--cream);
            --bs-secondary-color: var(--mute);
            --bs-border-color: #3b4252;
            --bs-emphasis-color: #fff8e8;
        }

        body {
            background:
                radial-gradient(1200px 500px at 50% -150px, #1c2a26 0%, var(--ink) 60%) fixed,
                var(--ink);
            color: var(--cream);
            font-family: Inter, system-ui, sans-serif;
        }

        h1, h2, h3, .brand {
            font-family: Fraunces, Georgia, serif;
            color: #fff8e8;
        }

        a {
            color: var(--pine-hi);
        }

        .text-muted, .text-secondary {
            color: var(--mute) !important;
        }

        .topbar {
            background: linear-gradient(90deg, #17493a, var(--pine));
            border-bottom: 3px solid var(--gold);
        }

        .topbar .brand {
            color: #fff;
            font-size: 1.5rem;
            text-decoration: none;
        }

        .topbar .nav-link {
            color: #cfe5da;
            font-weight: 500;
        }

        .topbar .nav-link.active,
        .topbar .nav-link:hover {
            color: #fff;
            border-bottom: 2px solid var(--gold);
        }

        .paper {
            background: var(--slate);
            border: 1px solid #3b4252;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,.35);
        }

        .stat {
            padding: 1rem 1.25rem;
        }

        .stat .n {
            font-family: Fraunces, serif;
            font-size: 2rem;
            line-height: 1;
            color: #fff8e8;
        }

        .chip {
            color: #fff;
            padding: .15rem .6rem;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .table {
            --bs-table-color: var(--cream);
            --bs-table-border-color: #3b4252;
            --bs-table-hover-bg: rgba(255,255,255,.03);
        }

        .table > :not(caption) > * > * {
            background: transparent;
            color: var(--cream);
        }

        thead th {
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--mute) !important;
        }

        .table-danger > td {
            background: rgba(217,87,63,.18) !important;
            color: #ffd9d1 !important;
        }

        .table-danger > td:first-child {
            border-left: 5px solid var(--rust);
        }

        .table a.book-link {
            color: #fff8e8;
            text-decoration: none;
        }

        .table a.book-link:hover {
            color: var(--pine-hi);
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: 1.5px solid var(--steel);
            background-color: var(--ink);
            color: var(--cream);
            padding: .6rem .9rem;
        }

        .form-control::placeholder {
            color: #6f7889;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--pine-hi);
            box-shadow: 0 0 0 .25rem rgba(63,154,119,.25);
            background-color: var(--ink);
            color: #fff;
        }

        .form-select option {
            background: var(--slate);
            color: var(--cream);
        }

        .btn {
            border-radius: 999px;
            font-weight: 600;
            padding: .5rem 1.2rem;
            transition: transform .12s ease, box-shadow .12s ease;
        }

        .btn:active {
            transform: scale(.96);
        }

        .btn-sm {
            padding: .3rem .8rem;
        }

        .btn-pine {
            background: var(--pine);
            color: #fff;
            border: 0;
            box-shadow: 0 3px 0 #0f3427;
        }

        .btn-pine:hover {
            background: #26705a;
            color: #fff;
        }

        .btn-pine:active {
            box-shadow: 0 1px 0 #0f3427;
            transform: translateY(2px);
        }

        .btn-outline-dark,
        .btn-outline-secondary {
            color: var(--cream);
            border-color: var(--steel);
        }

        .btn-outline-dark:hover,
        .btn-outline-secondary:hover {
            background: var(--steel);
            border-color: var(--steel);
            color: #fff;
        }

        .btn-ghost {
            background: transparent;
            color: var(--cream);
            border: 1.5px dashed var(--steel);
        }

        .btn-ghost:hover {
            background: rgba(255,255,255,.06);
            color: #fff;
        }

        .filterbar {
            padding: .9rem;
            display: flex;
            flex-wrap: wrap;
            gap: .6rem;
            align-items: center;
        }

        .filterbar .search {
            position: relative;
            flex: 1 1 260px;
        }

        .filterbar .search .ico {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            opacity: .6;
            pointer-events: none;
        }

        .filterbar .search input {
            padding-left: 2.4rem;
        }

        .filterbar select {
            flex: 0 1 220px;
        }

        .pill-tabs .nav-link {
            color: var(--cream);
            border-radius: 999px;
        }

        .pill-tabs .nav-link:hover {
            background: rgba(255,255,255,.06);
        }

        .pill-tabs .nav-link.active {
            background: var(--pine);
            color: #fff;
        }

        .alert {
            border-radius: 12px;
            border-width: 1px;
        }

        .turbo-progress-bar {
            background: var(--gold);
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

    <script src="https://cdn.jsdelivr.net/npm/@hotwired/turbo@8.0.12/dist/turbo.es2017-umd.js"></script>
</head>

<body>

<nav class="topbar navbar navbar-expand-md navbar-dark mb-4">
    <div class="container">

        <a class="brand navbar-brand" href="{{ route('books.index') }}">
            📖 Folio
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto gap-md-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}"
                       href="{{ route('books.index') }}">
                        Books
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('borrowings.create') ? 'active' : '' }}" href="{{ route('borrowings.create') }}">Borrow a Book</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('borrowings.index') ? 'active' : '' }}" href="{{ route('borrowings.index') }}">Borrowing Log
                    @if(($overdueCount ?? 0) > 0)<span class="badge rounded-pill text-bg-danger ms-1">{{ $overdueCount }} overdue</span>@endif
                </a></li>
            </ul>
        </div>

    </div>
</nav>

<main class="container pb-5">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✅ {{ session('success') }}

            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            ⚠️ {{ session('error') }}

            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')

</main>

</body>
</html>