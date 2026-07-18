{{-- Guest Layout Container --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'KUET Alumni Network') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 CSS via public asset --}}
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            color: #f8fafc;
        }
        .auth-card {
            background: rgba(30, 41, 59, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }
        .text-danger-custom {
            color: #f87171;
            font-size: 0.85rem;
        }
        .form-control-custom {
            background-color: rgba(15, 23, 42, 0.6);
            border: 1.5px solid rgba(255, 255, 255, 0.12);
            color: #f8fafc;
            border-radius: 10px;
            padding: 12px 16px;
            transition: all 0.25s ease;
        }
        .form-control-custom:focus {
            background-color: rgba(15, 23, 42, 0.85);
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.25);
            color: #f8fafc;
        }
        .form-label-custom {
            font-size: 0.85rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .btn-custom {
            background: #16a34a;
            border: none;
            color: #ffffff;
            font-weight: 600;
            border-radius: 10px;
            padding: 12px 24px;
            transition: all 0.25s ease;
        }
        .btn-custom:hover {
            background: #15803d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.35);
            color: #ffffff;
        }
        .link-custom {
            color: #4ade80;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .link-custom:hover {
            color: #86efac;
        }
    </style>
</head>
<body class="d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-5">
                {{-- Application logo / branding --}}
                <div class="text-center mb-4">
                    <a href="{{ url('/') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none mb-1">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #16a34a;">
                            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <span class="fs-3 fw-bold text-white">KUET <span style="color: #16a34a;">Alumni</span></span>
                    </a>
                    <p class="text-secondary small text-uppercase" style="letter-spacing: 1.5px;">Engineering Excellence</p>
                </div>

                {{-- Card contents container --}}
                <div class="auth-card p-4 p-sm-5">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>

    {{-- Bootstrap 5 JS via public asset --}}
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
