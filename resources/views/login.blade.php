<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phone Login | {{ env('APP_NAME') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="login-gradient d-flex align-items-center justify-content-center p-4">
    <div class="w-100 card shadow-lg border-0 rounded-4">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <h2 class="mt-3 fs-2 fw-bold text-dark">Welcome Back</h2>
                <p class="text-secondary">Sign in to manage your finances</p>
            </div>

            <form class="mt-4" method="POST">
                @CSRF
                <div class="mb-3">
                    <label for="phone" class="form-label fw-medium text-secondary mb-1">Phone Number</label>
                    <input id="phone" name="phone" type="tel" required
                        class="form-control rounded-3"
                        placeholder="e.g., 01XXXXXXXXX">
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label fw-medium text-secondary mb-1">Password</label>
                    <input id="password" name="password" type="password" required
                        class="form-control rounded-3">
                </div>
                <div class="d-grid">
                    <button type="submit" id="loginButton" class="btn btn-orange btn-lg rounded-3">
                        Sign In
                    </button>
                    <x-flash-message/>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>