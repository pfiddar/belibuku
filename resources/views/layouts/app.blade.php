<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/my-style.css') }}">
    <script src="https://kit.fontawesome.com/b394b6c743.js" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
<body>
    <main class="relative max-h-dvh h-full">
        @include('layouts.partials.header')
        @yield('content')
        @include('layouts.partials.footer')
    </main>

    @stack('scripts')
</body>
</html>