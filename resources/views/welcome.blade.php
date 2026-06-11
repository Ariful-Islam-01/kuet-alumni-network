<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'KUET Alumni Network') }}</title>

        <!-- Google Fonts (Outfit) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Bootstrap 5 CSS -->
        <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

        <!-- Custom Styling -->
        <style>
            body {
                font-family: 'Outfit', sans-serif;
                background: linear-gradient(135deg, #0b0f19 0%, #111827 50%, #1f2937 100%);
                color: #f3f4f6;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            .welcome-card {
                background: rgba(255, 255, 255, 0.02);
                backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.05);
                border-radius: 24px;
                box-shadow: 0 20px 45px rgba(0, 0, 0, 0.5);
            }
            .btn-welcome {
                padding: 12px 30px;
                border-radius: 12px;
                font-weight: 500;
                transition: all 0.3s ease;
            }
            .btn-welcome-primary {
                background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
                border: none;
                color: #ffffff;
            }
            .btn-welcome-primary:hover {
                background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
                transform: translateY(-2px);
                box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
            }
            .btn-welcome-outline {
                background: transparent;
                border: 1px solid rgba(255, 255, 255, 0.15);
                color: #f3f4f6;
            }
            .btn-welcome-outline:hover {
                background: rgba(255, 255, 255, 0.05);
                border-color: rgba(255, 255, 255, 0.3);
                color: #ffffff;
                transform: translateY(-2px);
            }
        </style>
        
        <!-- Scripts -->
        <script src="{{ asset('js/bootstrap.bundle.min.js') }}" defer></script>
    </head>
    <body>
        <div class="container py-5">
            <div class="row justify-content-center align-items-center min-vh-100">
                <div class="col-12 col-md-10 col-lg-7 text-center">
                    <div class="welcome-card p-5">
                        <div class="mb-4">
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 fs-7 fw-semibold rounded-pill">MSD-01 Authentication & RBAC</span>
                        </div>
                        <h1 class="display-4 fw-bold text-white mb-3">
                            KUET <span class="text-primary">Alumni Network</span>
                        </h1>
                        <p class="lead text-secondary mb-5 max-w-md mx-auto">
                            Connecting former students, building networks, and promoting collaboration within the Khulna University of Engineering & Technology alumni community.
                        </p>

                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="btn btn-welcome btn-welcome-primary text-decoration-none">
                                        Go to Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-welcome btn-welcome-primary text-decoration-none">
                                        Sign In
                                    </a>

                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn btn-welcome btn-welcome-outline text-decoration-none">
                                            Create Account
                                        </a>
                                    @endif
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
