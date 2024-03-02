<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <title>@yield('title')</title>
</head>

<body>
    <header>

        @include('_component.navbar')

    </header>

    <main>

        <div class="container-fluid  mt-3">
            @yield('content')
        </div>
    </main>

    <footer>
        @yield('footer')
    </footer>
    <script src="{{ asset('js/bootstrap.js') }}" />
    </script>
</body>

</html>
