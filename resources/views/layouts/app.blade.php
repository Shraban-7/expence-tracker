<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title') | {{ env('APP_NAME') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
</head>

<body data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-offset="70">
    <nav id="mainNav" class="navbar navbar-expand-md bg-primary fixed-top">
        <div class="container px-3">
            <a class="navbar-brand fw-semibold text-white" href="{{ route('home') }}">{{ env('APP_NAME') }}</a>
            <?php $routeName = request()->route()->getName(); ?>
            <div class="navbar-nav ms-auto d-none d-md-flex">
                <a class="nav-link {{ $routeName == 'home' ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                <a class="nav-link {{ $routeName == 'categories.index' ? 'active' : '' }}"
                    href="{{ route('categories.index') }}">Categories</a>
                <a class="nav-link {{ $routeName == 'transactions.index' ? 'active' : '' }}"
                    href="{{ route('transactions.index') }}">Transactions</a>
                <a class="nav-link {{ $routeName == 'reports.index' ? 'active' : '' }}"
                    href="{{ route('reports.index') }}">Reports</a>
                <a class="nav-link {{ $routeName == 'settings.index' ? 'active' : '' }}"
                    href="{{ route('settings.index') }}">Settings</a>
            </div>
        </div>
    </nav>

    <main class="container mt-5 pt-4">
        @yield('content')
        <!-- <footer>© 2025 FinTrack — Expense Tracker</footer> -->
    </main>

    <button class="floating-btn" data-bs-toggle="modal" data-bs-target="#addModal">+</button>

    <div class="bottom-nav d-md-none">
        <a href="{{ route('home') }}" class="{{ $routeName == 'home' ? 'active' : '' }}">
            <i class="bi bi-house"></i><span>Home</span>
        </a>
        <a href="{{ route('categories.index') }}" class="{{ $routeName == 'categories.index' ? 'active' : '' }}">
            <i class="bi bi-folder"></i><span>Categories</span>
        </a>
        <a href="{{ route('transactions.index') }}" class="{{ $routeName == 'transactions.index' ? 'active' : '' }}">
            <i class="bi bi-list-check"></i><span>Transactions</span>
        </a>
        <a href="{{ route('reports.index') }}" class="{{ $routeName == 'reports.index' ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i><span>Reports</span>
        </a>
        <a href="{{ route('settings.index') }}" class="{{ $routeName == 'settings.index' ? 'active' : '' }}">
            <i class="bi bi-gear"></i><span>Settings</span>
        </a>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @include('includes.transaction-modal')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>
