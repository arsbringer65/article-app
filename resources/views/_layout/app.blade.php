<!DOCTYPE html>

<html>

<head>
    {{-- <!– PWA –> --}}
    {{-- @include('_component.pwa_config') --}}
    @include('_component.meta')
    @include('_component.styles')
    @include('_component.scripts')


    <title>@yield('title')</title>
</head>

<body>
    <header>

        @include('_component.navbar')
        @include( '_component.admin_message' )
        @include(' _component.email_verify_message')


    </header>

    <main>

        <div class="container-fluid  mt-3">
            @yield('content')
        </div>
    </main>

    <footer>
        @yield('footer')
    </footer>
    @include('_component.script_pwa')
</body>

</html>
