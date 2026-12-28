<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Authentication') - EduPortal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #eef2ff, #f0fdf4);
            font-family: Arial, sans-serif;
        }

        .auth-card {
            width: 100%;
            max-width: 460px;
            border: 0;
            border-radius: 20px;
            box-shadow: 0 15px 45px rgba(15, 23, 42, 0.10);
        }

        .auth-brand {
            color: #4338ca;
            font-weight: 800;
            font-size: 28px;
        }

        .auth-subtitle {
            color: #64748b;
        }

        .btn-primary {
            background: #4338ca;
            border-color: #4338ca;
        }

        .btn-primary:hover {
            background: #3730a3;
            border-color: #3730a3;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
        }

        .auth-link {
            color: #4338ca;
            text-decoration: none;
            font-weight: 600;
        }
    </style>

    @stack('styles')
</head>
<body>
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="card auth-card p-4 p-md-5">
            <div class="text-center mb-4">
                <a href="/" class="auth-brand text-decoration-none">EduPortal</a>
                <p class="auth-subtitle mb-0">Your gateway to better education</p>
            </div>

            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
