<!DOCTYPE html>

<html lang="pt-AO" data-bs-theme="light">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="application-name"
          content="{{ config('app.name') }}">

    <meta name="description"
          content="BeIntern - Sistema de Gestão de Estágios Comunitários do FAS-IDL">

    <title>
        @yield('title', 'Início') | {{ config('app.name') }}
    </title>

    <script>
        (function () {
            let theme;

            try {
                theme = localStorage.getItem('beintern-theme');
            } catch {
                theme = null;
            }

            if (theme !== 'light' && theme !== 'dark') {
                theme = window.matchMedia(
                    '(prefers-color-scheme: dark)'
                ).matches ? 'dark' : 'light';
            }

            document.documentElement.setAttribute(
                'data-bs-theme',
                theme
            );
        })();
    </script>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @stack('styles')

@auth
    <meta name="beintern-community-presence"
          content="{{ route('portal.community.presence') }}">
@endauth
</head>

<body class="@yield('body-class')">

    @yield('content')

    @stack('scripts')

</body>

</html>
