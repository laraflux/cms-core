@php
    $homeUrl = Route::has('index') ? route('index') : url()->previous();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>419 • {{ config('app.name', 'CMS') }}</title>
    <style>
        :root { color-scheme: light dark; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: radial-gradient(circle at top, #fef3c7, #fefce8);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: #78350f;
        }
        .error-card {
            background: #fffbea;
            border-radius: 1.25rem;
            box-shadow: 0 25px 45px -20px rgba(146, 64, 14, .35);
            padding: 3rem clamp(2rem, 5vw, 4rem);
            text-align: center;
            width: min(520px, 100%);
        }
        .error-code {
            font-size: clamp(3rem, 12vw, 5.5rem);
            font-weight: 700;
            color: #f97316;
            margin: 0 0 .5rem;
        }
        h1 {
            margin: 0 0 1rem;
            font-size: clamp(1.4rem, 2.4vw, 2.1rem);
        }
        p {
            margin: 0 auto 2rem;
            max-width: 40ch;
            color: #92400e;
            line-height: 1.6;
        }
        a.btn {
            display: inline-flex;
            gap: .5rem;
            align-items: center;
            justify-content: center;
            padding: .85rem 1.75rem;
            border-radius: 999px;
            font-weight: 600;
            text-decoration: none;
            color: #fffbea;
            background: linear-gradient(135deg, #f97316, #ea580c);
            box-shadow: 0 15px 30px -12px rgba(234, 88, 12, .6);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        a.btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 25px 35px -18px rgba(234, 88, 12, .6);
        }
    </style>
</head>
<body>
    <main class="error-card">
        <div class="error-code">419</div>
        <h1>@lang('Session expired')</h1>
        <p>@lang('Your session has expired for security reasons. Please refresh the page or return home to continue.')</p>
        <a class="btn" href="{{ $homeUrl }}">
            <span>@lang('Refresh session')</span>
        </a>
    </main>
</body>
</html>
