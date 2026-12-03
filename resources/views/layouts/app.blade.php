<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name', 'School Hub') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">
    <div class="min-h-screen lg:flex">
        @include('layouts.partials.sidebar')

        <div class="min-w-0 flex-1">
            @include('layouts.partials.topbar')

            <main class="px-4 py-8 sm:px-8">
                @include('layouts.partials.flash')

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var sidebar = document.getElementById('sidebar');
            var backdrop = document.getElementById('sidebar-backdrop');
            var menuButton = document.getElementById('user-menu-button');
            var menu = document.getElementById('user-menu');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }

            document.querySelectorAll('[data-sidebar-open]').forEach(function (button) {
                button.addEventListener('click', openSidebar);
            });
            document.querySelectorAll('[data-sidebar-close]').forEach(function (element) {
                element.addEventListener('click', closeSidebar);
            });

            menuButton.addEventListener('click', function (event) {
                event.stopPropagation();
                menu.classList.toggle('hidden');
            });
            document.addEventListener('click', function () {
                menu.classList.add('hidden');
            });
        });
    </script>
</body>
</html>
