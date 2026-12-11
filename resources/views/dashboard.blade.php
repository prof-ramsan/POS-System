
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | POS System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            POS System
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-white">
                {{ auth()->user()->name }}
                ({{ auth()->user()->role->name }})
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h2 class="fw-bold">Welcome to POS System</h2>

            <p class="text-muted mb-1">
                You have successfully logged in.
            </p>

            <p>
                Your role:
                <span class="badge bg-primary">
                    {{ auth()->user()->role->name }}
                </span>
            </p>
        </div>
    </div>
</div>

</body>
</html>
