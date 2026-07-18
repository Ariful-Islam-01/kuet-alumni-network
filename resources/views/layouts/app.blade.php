<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="KUET Alumni Network — Connecting graduates, building careers, and strengthening community.">

    <title>{{ config('app.name', 'KUET Alumni Network') }}</title>

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 CSS --}}
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

    <style>
        :root {
            --brand-green:       #16a34a;
            --brand-green-dark:  #15803d;
            --brand-green-light: #dcfce7;
            --brand-green-muted: #86efac;
            --surface:           #ffffff;
            --surface-alt:       #f8fafc;
            --text-primary:      #0f172a;
            --text-secondary:    #475569;
            --text-muted:        #94a3b8;
            --border:            #e2e8f0;
            --shadow-sm:         0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --shadow-md:         0 4px 12px rgba(0,0,0,.08);
            --shadow-lg:         0 10px 30px rgba(0,0,0,.10);
            --radius:            12px;
            --radius-sm:         8px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--surface-alt);
            color: var(--text-primary);
            font-size: 0.9375rem;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Brand colours ── */
        .text-brand   { color: var(--brand-green) !important; }
        .bg-brand     { background-color: var(--brand-green) !important; }
        .border-brand { border-color: var(--brand-green) !important; }

        /* ── Buttons ── */
        .btn-brand {
            background-color: var(--brand-green);
            border-color: var(--brand-green);
            color: #fff;
            font-weight: 600;
            border-radius: var(--radius-sm);
            padding: .5rem 1.25rem;
            transition: background .2s, transform .15s, box-shadow .15s;
        }
        .btn-brand:hover, .btn-brand:focus {
            background-color: var(--brand-green-dark);
            border-color: var(--brand-green-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(22,163,74,.35);
        }
        .btn-outline-brand {
            background-color: transparent;
            border: 1.5px solid var(--brand-green);
            color: var(--brand-green);
            font-weight: 600;
            border-radius: var(--radius-sm);
            padding: .5rem 1.25rem;
            transition: all .2s;
        }
        .btn-outline-brand:hover, .btn-outline-brand:focus {
            background-color: var(--brand-green);
            color: #fff;
            transform: translateY(-1px);
        }

        /* ── Cards ── */
        .card {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            background: var(--surface);
        }
        .card-hover {
            transition: transform .2s, box-shadow .2s;
        }
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        /* ── Stat cards ── */
        .stat-card {
            border-radius: var(--radius);
            padding: 1.4rem 1.25rem;
            background: var(--surface);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }
        .stat-card .stat-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center;
            background: var(--brand-green-light);
            color: var(--brand-green);
            flex-shrink: 0;
        }
        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.1;
        }
        .stat-card .stat-label {
            font-size: .78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--text-muted);
        }
        .stat-card .stat-sub {
            font-size: .8rem;
            color: var(--text-secondary);
        }

        /* ── Quick-action tiles ── */
        .qa-tile {
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: .5rem; padding: 1.25rem .75rem;
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            background: var(--surface);
            cursor: pointer; text-decoration: none;
            color: var(--text-primary);
            transition: border-color .2s, box-shadow .2s, transform .15s;
            text-align: center;
        }
        .qa-tile:hover {
            border-color: var(--brand-green);
            box-shadow: 0 0 0 3px rgba(22,163,74,.08);
            transform: translateY(-2px);
            color: var(--brand-green);
        }
        .qa-tile .qa-icon {
            width: 44px; height: 44px;
            border-radius: 50%;
            background: var(--brand-green-light);
            color: var(--brand-green);
            display: flex; align-items: center; justify-content: center;
        }
        .qa-tile span { font-size: .82rem; font-weight: 600; }

        /* ── Section headings ── */
        .section-title {
            font-size: 1rem; font-weight: 700;
            color: var(--text-primary); margin-bottom: .75rem;
        }

        /* ── Badge variants ── */
        .badge-green  { background: var(--brand-green-light); color: var(--brand-green);  font-weight: 600; }
        .badge-blue   { background: #dbeafe; color: #1d4ed8; font-weight: 600; }
        .badge-amber  { background: #fef3c7; color: #92400e; font-weight: 600; }
        .badge-red    { background: #fee2e2; color: #b91c1c; font-weight: 600; }
        .badge-gray   { background: #f1f5f9; color: #475569;  font-weight: 600; }

        /* ── Table-in-card ── */
        .activity-item {
            display: flex; align-items: center; gap: .75rem;
            padding: .7rem 0;
            border-bottom: 1px solid var(--border);
        }
        .activity-item:last-child { border-bottom: none; }
        .activity-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--brand-green); flex-shrink: 0;
        }

        /* ── Dashboard welcome banner ── */
        .dash-banner {
            border-radius: var(--radius);
            padding: 2rem 2.25rem;
            color: #fff;
            position: relative; overflow: hidden;
        }
        .dash-banner::after {
            content: '';
            position: absolute; right: -40px; top: -40px;
            width: 220px; height: 220px;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
        }
        .dash-banner .banner-badge {
            display: inline-flex; align-items: center; gap: .4rem;
            background: rgba(255,255,255,.18);
            border-radius: 20px; padding: .25rem .75rem;
            font-size: .78rem; font-weight: 600;
            margin-bottom: .6rem;
        }
        .dash-banner h2 { font-size: 1.65rem; font-weight: 700; margin-bottom: .25rem; }
        .dash-banner p  { opacity: .8; font-size: .9rem; margin-bottom: 0; }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }

        /* ── Utilities ── */
        .fw-semibold { font-weight: 600 !important; }
        .gap-sm      { gap: .5rem; }
        .text-xs     { font-size: .75rem; }
        .text-sm     { font-size: .875rem; }
        .rounded-xl  { border-radius: var(--radius) !important; }
        .rounded-lg  { border-radius: var(--radius-sm) !important; }
    </style>
</head>
<body>
    {{-- Navigation --}}
    @include('layouts.navigation')

    {{-- Page Heading (optional slot) --}}
    @isset($header)
        <div class="bg-white border-bottom py-3 px-4">
            <div class="container-fluid px-lg-4">
                {{ $header }}
            </div>
        </div>
    @endisset

    {{-- Main content --}}
    <main>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    @include('layouts.footer')

    {{-- Bootstrap 5 JS --}}
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    {{-- Page-specific scripts --}}
    @stack('scripts')
</body>
</html>
