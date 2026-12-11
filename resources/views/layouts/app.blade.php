<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POS System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            POS SYSTEM
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-white">
                {{ auth()->user()->name }}
                ({{ auth()->user()->role->name }})
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-2 bg-white border-end min-vh-100 p-3">
            <h6 class="text-muted text-uppercase mb-3">Main Menu</h6>

            <a href="{{ route('dashboard') }}"
               class="d-block text-decoration-none p-2 mb-2">
                Dashboard
            </a>

            <a href="{{ route('categories.index') }}"
               class="d-block text-decoration-none p-2 mb-2">
                Categories
            </a>

            <a href="{{ route('customers.index') }}"
            class="d-block text-decoration-none p-2 mb-2">
                Customers
            </a>

            <a href="{{ route('suppliers.index') }}"
            class="d-block text-decoration-none p-2 mb-2">
                Suppliers
            </a>

        </aside>

        <main class="col-md-10 p-4">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please correct the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </main>
    </div>
</div>

</body>
</html>
