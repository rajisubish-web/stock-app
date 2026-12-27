<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - {{ auth()->user()->company->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --brand: #4338ca; --ink: #1e1b4b; }
        body { background: #f5f5fb; }
        .side { width: 230px; background: var(--ink); min-height: 100vh; }
        .side a { display: block; color: #c7d2fe; text-decoration: none; padding: .55rem .9rem; border-radius: .5rem; }
        .side a:hover, .side a.on { background: var(--brand); color: #fff; }
        .side small { display: block; color: #818cf8; padding: 1rem .9rem .3rem; }
        .btn-dark { background: var(--brand); border-color: var(--brand); }
        .card, .table-responsive { border: 0; border-radius: .9rem; box-shadow: 0 2px 12px rgba(30,27,75,.08); }
        .table th { background: #eef2ff; color: var(--ink); }
        @media (max-width: 767px) { .side { width: 100%; min-height: 0; } }
    </style>
</head>
<body>
<div class="d-md-flex">
    <aside class="side p-3 flex-shrink-0 d-print-none">
        <h5 class="text-white px-2">{{ auth()->user()->company->name }}</h5>
        <a href="{{ route('dashboard') }}" @class(['on' => request()->routeIs('dashboard')])>Dashboard</a>
        <small>Manage</small>
        @foreach (['products' => 'Products', 'salesmen' => 'Salesmen', 'purchases' => 'Purchases', 'sales' => 'Sales', 'payments' => 'Advance'] as $r => $label)
            <a href="{{ route($r.'.index') }}" @class(['on' => request()->routeIs($r.'.*')])>{{ $label }}</a>
        @endforeach
        <small>Reports</small>
        @foreach (['stock' => 'Stock', 'daily' => 'Daily report', 'balance' => 'Balance'] as $t => $label)
            <a href="{{ route('reports', $t) }}" @class(['on' => request()->is('reports/'.$t)])>{{ $label }}</a>
        @endforeach
        <form method="POST" action="{{ route('logout') }}" class="mt-3">@csrf <button class="btn btn-sm btn-outline-light w-100">Logout</button></form>
    </aside>
    <main class="flex-grow-1 p-3 p-md-4" style="min-width:0">
        <h4 class="mb-3">@yield('title')</h4>
        @if (session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
        @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        @yield('content')
    </main>
</div>
</body>
</html>
