<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('tittle', 'Baherindo Motor')</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<style>
    html {
        scroll-behavior: smooth; /* smooth scroll */
    }
    #about {
        position: relative;
        z-index: 20;
    }
</style>
<body class="bg-black text-white">  {{-- tambahkan bg-black dan text-white --}}
    @include('layout.navbar')

    <div>
        @yield('content')
    </div>

    @include('layout.footer')

    <script>
        AOS.init({
            duration: 1000, 
            once: true     
        });
    </script>
</body>
</html>
