<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Painel de Controlo | BeIntern</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar navbar-dark"
         style="background-color: #51353B;">

        <div class="container">

            <a class="navbar-brand fw-bold"
               href="{{ route('dashboard') }}">

                <i class="bi bi-mortarboard me-2"></i>
                BeIntern

            </a>

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit"
                        class="btn btn-outline-light btn-sm">

                    <i class="bi bi-box-arrow-right me-1"></i>
                    Terminar sessão

                </button>

            </form>

        </div>

    </nav>

    <main class="container py-5">

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body p-4 p-md-5">

                <div class="auth-icon mb-4">
                    <i class="bi bi-person-check"></i>
                </div>

                <h1 class="fw-bold">
                    Bem-vindo, {{ auth()->user()->name }}!
                </h1>

                <p class="text-secondary">
                    Sistema de Gestão de Estágios Comunitários
                    do FAS-IDL.
                </p>

                <div class="alert alert-success mb-0">

                    <i class="bi bi-check-circle-fill me-2"></i>

                    A sua sessão foi iniciada com sucesso.

                </div>

            </div>

        </div>

    </main>

</body>
</html>
