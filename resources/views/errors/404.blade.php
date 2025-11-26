@php
    $homeUrl = Route::has('index') ? route('index') : url('/');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 • {{ config('app.name', 'CMS') }}</title>
    <style>
        :root {
            color-scheme: light dark;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f7f9fc;
            color: #111827;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .error-card {
            background: #fff;
            border-radius: 1.25rem;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, .15);
            padding: 3rem clamp(2rem, 5vw, 4rem);
            text-align: center;
            width: min(540px, 100%);
        }
        .error-code {
            font-size: clamp(3rem, 12vw, 5.5rem);
            font-weight: 700;
            color: #0ea5e9;
            margin: 0 0 .5rem;
        }
        h1 {
            margin: 0 0 1rem;
            font-size: clamp(1.5rem, 2.6vw, 2.25rem);
        }
        p {
            margin: 0 auto 2rem;
            max-width: 36ch;
            color: #475467;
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
            color: #fff;
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            box-shadow: 0 12px 30px -10px rgba(37, 99, 235, .6);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        a.btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 20px 30px -12px rgba(37, 99, 235, .6);
        }
    </style>
</head>
<body>
    <main class="error-card">
        <div class="error-code">404</div>
        <h1>@lang('Page not found')</h1>
        <p>@lang("Sorry, we couldn’t find the page you’re looking for. It may have been moved or no longer exists.")</p>
        <a class="btn" href="{{ $homeUrl }}">
            <span>@lang('Go back home')</span>
        </a>
    </main>
</body>
</html>
