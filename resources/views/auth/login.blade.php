@extends('layouts.auth')

@section('title', 'Iniciar sessão')

@section('auth-content')

    <div class="beintern-auth-card">

        {{-- Cabeçalho institucional --}}

        <div class="beintern-auth-card-header">

            <div class="beintern-auth-decoration"
                 aria-hidden="true">
            </div>

            <div class="beintern-auth-logo">

                <i class="bi bi-mortarboard"
                   aria-hidden="true"></i>

            </div>

            <h1 class="beintern-auth-title">
                Bem-vindo ao {{ config('app.name') }}
            </h1>

            <p class="beintern-auth-subtitle">
                Sistema de Gestão de Estágios Comunitários
            </p>

        </div>

        {{-- Formulário de autenticação --}}

        <div class="beintern-auth-card-body">

            @if (session('status'))

                <div class="alert alert-success" role="status">

                    <i class="bi bi-check-circle me-2"></i>

                    {{ session('status') }}

                </div>

            @endif

            <form method="POST"
                  action="{{ route('login') }}"
                  class="beintern-auth-form">

                @csrf

                {{-- E-mail --}}

                <div class="beintern-auth-field mb-3">

                    <label for="email" class="form-label">
                        E-MAIL
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-envelope"
                               aria-hidden="true"></i>
                        </span>

                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="Introduza o seu e-mail"
                               autocomplete="username"
                               required
                               autofocus>

                    </div>

                    @error('email')

                        <div class="invalid-feedback d-block"
                             role="alert">
                            {{ $message }}
                        </div>

                    @enderror

                </div>

                {{-- Palavra-passe --}}

                <div class="beintern-auth-field mb-3">

                    <label for="password" class="form-label">
                        PALAVRA-PASSE
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-lock"
                               aria-hidden="true"></i>
                        </span>

                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Introduza a sua palavra-passe"
                               autocomplete="current-password"
                               required>

                        <button type="button"
                                class="btn beintern-password-toggle"
                                data-password-toggle
                                aria-controls="password"
                                aria-label="Mostrar palavra-passe">

                            <i class="bi bi-eye"
                               aria-hidden="true"></i>

                        </button>

                    </div>

                    @error('password')

                        <div class="invalid-feedback d-block"
                             role="alert">
                            {{ $message }}
                        </div>

                    @enderror

                </div>

                {{-- Opções de autenticação --}}

                <div class="beintern-auth-options">

                    <div class="form-check">

                        <input type="checkbox"
                               class="form-check-input"
                               id="remember"
                               name="remember"
                               value="1"
                               @checked(old('remember'))>

                        <label class="form-check-label"
                               for="remember">
                            Lembrar-me
                        </label>

                    </div>

                    @if (
                        Route::has('password.request')
                        && View::exists('auth.forgot-password')
                    )

                        <a href="{{ route('password.request') }}"
                           class="beintern-auth-forgot-password">

                            Esqueceu a palavra-passe?

                        </a>

                    @endif

                </div>

                {{-- Botão de autenticação --}}

                <button type="submit"
                        class="btn beintern-btn-login w-100">

                    <i class="bi bi-box-arrow-in-right me-2"
                       aria-hidden="true"></i>

                    Entrar

                </button>

            </form>

        </div>

    </div>

@endsection
