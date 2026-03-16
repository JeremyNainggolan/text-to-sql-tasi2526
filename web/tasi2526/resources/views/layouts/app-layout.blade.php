<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    <link rel="stylesheet preload" href="{{ asset('assets/css/plugins/fontawesome-6.css') }}" as="style">
    <link rel="stylesheet preload" href="{{ asset('assets/css/plugins/swiper.css') }}" as="style">
    <link rel="stylesheet preload" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}" as="style">
    <link rel="stylesheet preload" href="{{ asset('assets/css/style.css') }}" as="style">

</head>

<body>
    @yield('content')
    <!-- jquery Js -->
    <script src="{{ asset('assets/js/plugins/jquery.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/plugins/swiper.js') }}" defer></script>
    <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}" defer></script>
    <!-- custom js -->
    <script src="{{ asset('assets/js/main.js') }}" defer></script>
    <script>
        // Check if user has already set a theme preference
        var storedTheme = localStorage.getItem('intellactai');

        // If no preference is found, default to dark mode
        if (!storedTheme) {
            storedTheme = "dark";
            localStorage.setItem('intellactai', storedTheme);
        }

        // Set the theme based on the stored value
        document.documentElement.setAttribute('data-theme', storedTheme);
    </script>
</body>

</html>