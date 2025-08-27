<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >
    <title>@yield('title', config('app.name', 'SISTEMA'))</title>

    {{-- Font --}}
    <link
        href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap"
        rel="stylesheet"
    >

    {{-- Bootstrap CSS (tanpa npm) --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    >

    {{-- CSS kustom (opsional) --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/public.css') }}"> --}}

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>

    @livewireStyles
    @stack('styles')
</head>
<body class="antialiased bg-light text-dark">

    {{-- navbar --}}
    <header>
        <x-navbar/>
    </header>

    {{-- Konten --}}
    <main class="p-4">
        @yield('content')
    </main>

    @push('scripts')
<script>
    Livewire.on('open-new-tab', url => {
        window.open(url, '_blank');
    });
</script>
@endpush

    {{-- Footer opsional --}}
    @includeIf('layouts.partials.footer')

    {{-- Bootstrap Bundle JS (dengan Popper) --}}
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"
    ></script>

    @livewireScripts
    @stack('scripts')
</body>
</html>
