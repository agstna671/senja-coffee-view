
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Senja Coffee View') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="margin:0; font-family:Figtree, sans-serif; color:#302820;">

    <div style="min-height:100vh; display:flex; flex-direction:column; justify-content:center; align-items:center; padding:30px 16px; box-sizing:border-box; background:#F4F0E8;">

        <div style="width:100%; max-width:440px; box-sizing:border-box; padding:32px; background:#FFFFFF; border:1px solid #E8E1D7; border-radius:14px; box-shadow:0 8px 30px rgba(54,40,29,0.07);">

            {{ $slot }}

        </div>

        <a href="{{ route('home') }}"
           style="margin-top:22px; color:#827568; font-size:13px; text-decoration:none;">
            &larr; Kembali ke Beranda Kedai
        </a>

    </div>

</body>
</html>
