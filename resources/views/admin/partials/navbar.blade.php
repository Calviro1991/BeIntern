@php
    $user = auth()->user();

    $initials = collect(preg_split('/\s+/u', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($name) => mb_strtoupper(mb_substr($name, 0, 1)))
        ->implode('');
@endphp

<header class="beintern-navbar" id="beintern-navbar">

    {{-- Identidade institucional --}}

    <div class="beintern-navbar-brand">

        <button type="button"
                class="beintern-navbar-menu-toggle"
                id="beintern-sidebar-toggle"
                aria-label="Abrir menu de navegação"
                aria-controls="beintern-sidebar"
                aria-expanded="false">

            <i class="bi bi-list" aria-hidden="true"></i>

        </button>

        <div class="beintern-navbar-brand-icon">

            <i class="bi bi-mortarboard"
               aria-hidden="true"></i>

        </div>

        <div class="beintern-navbar-brand-text">

            <span class="beintern-navbar-brand-title">
                {{ config('app.name') }}
            </span>

            <span class="beintern-navbar-brand-subtitle">
                Sistema de Gestão de Estágios Comunitários
            </span>

        </div>

    </div>

    {{-- Acções do cabeçalho --}}

    <div class="beintern-navbar-actions">

        <button type="button"
                class="beintern-navbar-action"
                id="beintern-fullscreen-toggle"
                title="Ecrã inteiro"
                aria-label="Activar ecrã inteiro">

            <i class="bi bi-arrows-fullscreen"
               aria-hidden="true"></i>

        </button>

        <x-theme-toggle />

        <div class="beintern-navbar-divider"></div>

        {{-- Conta do utilizador --}}

        <div class="dropdown beintern-navbar-account">

            <button type="button"
                    class="beintern-navbar-account-toggle"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="Menu da minha conta">

                <span class="beintern-navbar-avatar">
                    {{ $initials }}
                </span>

                <span class="beintern-navbar-account-name">
                    Olá, {{ \Illuminate\Support\Str::before($user->name, ' ') }}
                </span>

                <i class="bi bi-chevron-down"
                   aria-hidden="true"></i>

            </button>

            <div class="dropdown-menu dropdown-menu-end beintern-account-dropdown">

                <div class="beintern-account-dropdown-header">

                    <div class="beintern-account-dropdown-name">
                        {{ $user->name }}
                    </div>

                    <div class="beintern-account-dropdown-email">
                        {{ $user->email }}
                    </div>

                </div>

                <div class="dropdown-divider"></div>

                @if (Route::has('profile.show'))

                    <a href="{{ route('profile.show') }}"
                       class="dropdown-item">

                        <i class="bi bi-person me-2"></i>
                        Meu perfil

                    </a>

                @endif

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            class="dropdown-item text-danger">

                        <i class="bi bi-box-arrow-right me-2"></i>
                        Terminar sessão

                    </button>

                </form>

            </div>

        </div>

    </div>

</header>
