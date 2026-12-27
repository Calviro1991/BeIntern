@extends('layouts.app')

@section('body-class', 'beintern-auth-body')

@section('content')

    <div class="beintern-auth-wrapper">

        <div class="beintern-auth-pattern"
             aria-hidden="true">
        </div>

        <header class="beintern-auth-header">

            <div class="beintern-auth-actions">

                @auth
                    <form method="POST"
                          action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="btn beintern-theme-toggle"
                                aria-label="Terminar sessão">

                            <i class="bi bi-box-arrow-right"
                               aria-hidden="true"></i>

                        </button>
                    </form>
                @endauth

                <x-theme-toggle />

            </div>

        </header>

        <main class="beintern-auth-main">

            <div class="beintern-auth-container">

                @yield('auth-content')

            </div>

        </main>

        <footer class="beintern-auth-footer">

            <p class="beintern-auth-copyright">

                &copy; {{ now()->year }}
                {{ config('app.name') }} &mdash;
                FAS - Instituto de Desenvolvimento Local

            </p>

        </footer>

    </div>

@endsection
