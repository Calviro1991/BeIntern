@extends('layouts.app')

@section('body-class', 'beintern-admin-body')

@section('content')

    <div class="beintern-admin-wrapper">

        {{-- ==================================================
             01. FUNDO INSTITUCIONAL
        ================================================== --}}

        <div class="beintern-admin-background" aria-hidden="true">
        </div>

        {{-- ==================================================
             02. CABEÇALHO INSTITUCIONAL
        ================================================== --}}

        @include('partials.navbar')

        {{-- ==================================================
             03. ESTRUTURA PRINCIPAL
        ================================================== --}}

        <div class="beintern-admin-shell">

            {{-- Barra lateral de navegação --}}
            @include('partials.sidebar')

            {{-- Área principal --}}
            <div class="beintern-admin-main" id="admin-main">

                <main class="beintern-admin-content" id="main-content">

                    {{-- Identificação do módulo --}}
                    @hasSection('page-section')
                        <div class="beintern-page-section">
                            @yield('page-section')
                        </div>
                    @endif

                    {{-- Cabeçalho interno institucional --}}
                    @hasSection('page-title')

                        <header class="beintern-page-header">

                            <div class="beintern-page-heading">

                                <div class="beintern-page-icon">

                                    @hasSection('page-icon')
                                        <i class="@yield('page-icon')" aria-hidden="true">
                                        </i>
                                    @else
                                        <i class="bi bi-grid" aria-hidden="true">
                                        </i>
                                    @endif

                                </div>

                                <div class="beintern-page-heading-text">

                                    <h1 class="beintern-page-title">
                                        @yield('page-title')
                                    </h1>

                                    @hasSection('page-description')
                                        <p class="beintern-page-description">
                                            @yield('page-description')
                                        </p>
                                    @endif

                                </div>

                            </div>

                            {{-- Acções principais da página --}}
                            @hasSection('page-actions')
                                <div class="beintern-page-actions">
                                    @yield('page-actions')
                                </div>
                            @endif

                        </header>

                    @endif

                    {{-- Navegação contextual --}}
                    @hasSection('breadcrumb')
                        <div class="beintern-breadcrumb-wrapper">
                            @yield('breadcrumb')
                        </div>
                    @endif

                    {{-- ==================================================
                         04. FEEDBACK DAS OPERAÇÕES
                    ================================================== --}}

                    @php
                        $flashMessages = [
                            'success' => [
                                'class' => 'success',
                                'icon' => 'bi-check-circle-fill',
                            ],
                            'error' => [
                                'class' => 'danger',
                                'icon' => 'bi-exclamation-circle-fill',
                            ],
                            'warning' => [
                                'class' => 'warning',
                                'icon' => 'bi-exclamation-triangle-fill',
                            ],
                            'info' => [
                                'class' => 'info',
                                'icon' => 'bi-info-circle-fill',
                            ],
                        ];
                    @endphp

                    @foreach ($flashMessages as $type => $message)
                        @if (session()->has($type))
                            <div class="alert
                                        alert-{{ $message['class'] }}
                                        alert-dismissible
                                        fade show
                                        beintern-alert"
                                role="alert">

                                <i class="bi {{ $message['icon'] }} me-2" aria-hidden="true">
                                </i>

                                {{ session($type) }}

                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar">
                                </button>

                            </div>
                        @endif
                    @endforeach

                    {{-- ==================================================
                         05. CONTEÚDO ESPECÍFICO DO MÓDULO
                    ================================================== --}}

                    <div class="beintern-module-content">

                        @yield('admin-content')

                    </div>

                </main>

                {{-- ==================================================
                     06. RODAPÉ INSTITUCIONAL
                ================================================== --}}

                @include('partials.footer')

            </div>

        </div>

    </div>

    {{-- Componente global de confirmação de operações --}}
    <x-confirmation-modal />

@endsection
