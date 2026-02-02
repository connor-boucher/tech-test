<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ env('APP_NAME') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-4.0.0.min.js"
        integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao=" crossorigin="anonymous"></script>

    @vite('resources/sass/app.scss')
</head>

<body class="antialiased">
    @yield('content')

    <script>
        // Values passed to app.js
        const addToBasketRoute = "{{ route('basket.add') }}";
        const clearBasketRoute = "{{ route('basket.clear') }}";
        const deleteFromBasketRoute = "{{ route('basket.delete') }}";
        const updateBasketRoute = "{{ route('basket.update') }}";
    </script>

    @vite('resources/js/app.js')
</body>

</html>