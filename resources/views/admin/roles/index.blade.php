@extends('layouts.admin')

@section('title', 'Perfis e permissões')
@section('page-section', 'Gestão / Perfis e permissões')
@section('page-title', 'Perfis e permissões')
@section('page-icon', 'bi bi-shield-lock')
@section('page-description', 'Controlo de acessos institucionais do BeIntern.')

@section('page-actions')

    @can('create', \App\Models\Role::class)

        <a href="{{ route('roles.create') }}" class="btn btn-light">
            <i class="bi bi-plus-circle me-2"></i>
            Novo perfil
        </a>

    @endcan

@endsection

@section('admin-content')

@php
    $viewMode = request('view') === 'table' ? 'table' : 'cards';

    $indicators = [
        ['Total de perfis', 'total_roles', 'bi-shield', 'primary'],
        ['Perfis do sistema', 'system_roles', 'bi-shield-lock', 'info'],
        ['Perfis personalizados', 'custom_roles', 'bi-person-gear', 'warning'],
        ['Total de permissões', 'total_permissions', 'bi-key', 'success'],
    ];

    $roleAppearance = [
        'super-admin' => ['bi-shield-fill-check', 'primary'],
        'admin' => ['bi-pc-display', 'neutral'],
        'collaborator' => ['bi-person-badge', 'neutral'],
        'intern' => ['bi-mortarboard', 'info'],
        'supervisor' => ['bi-clipboard-check', 'success'],
        'department-manager' => ['bi-building', 'warning'],
        'national-manager' => ['bi-globe', 'info'],
        'finance' => ['bi-cash-stack', 'success'],
    ];
@endphp

<div class="beintern-role-directory">

    {{-- Indicadores --}}

    <div class="row g-3 mb-4">

        @foreach ($indicators as [$label, $key, $icon, $variant])

            <div class="col-6 col-xl-3">

                <div class="rd-stat rd-{{ $variant }}">

                    <div class="rd-stat-icon">
                        <i class="bi {{ $icon }}"></i>
                    </div>

                    <div>
                        <div class="rd-stat-label">{{ $label }}</div>

                        <div class="rd-stat-value">
                            {{ number_format($statistics[$key], 0, ',', '.') }}
                        </div>
                    </div>

                </div>

            </div>

        @endforeach

    </div>

    {{-- Protecção dos perfis institucionais --}}

    <div class="rd-notice mb-4">

        <div class="rd-notice-icon">
            <i class="bi bi-shield-check"></i>
        </div>

        <div>

            <h2>Protecção dos perfis institucionais</h2>

            <p>
                Os perfis do sistema estão protegidos contra alterações
                e eliminações pela interface. Os perfis personalizados
                podem ser configurados de acordo com as necessidades institucionais.
            </p>

        </div>

    </div>

    {{-- Directório --}}

    <section id="beintern-roles-search" data-live-search>

        <div class="rd-toolbar">

            <form method="GET"
                  action="{{ route('roles.index') }}"
                  data-search-form>

                <input type="hidden" name="view" value="{{ $viewMode }}">

                <div class="row g-3 align-items-center">

                    <div class="col-12 col-lg-4">

                        <h2>Directório de perfis</h2>

                    </div>

                    <div class="col-12 col-lg-8">

                        <div class="d-flex gap-2">

                            <div class="input-group flex-fill">

                                <span class="input-group-text">

                                    <i class="bi bi-search"></i>

                                </span>

                                <input
                                    type="search"
                                    name="search"
                                    id="search"
                                    value="{{ request('search') }}"
                                    class="form-control"
                                    maxlength="150"
                                    placeholder="Pesquisar por perfil ou identificador"
                                    aria-label="Pesquisar perfil"
                                    autocomplete="off"
                                    data-search-input>

                            </div>

                            <button type="submit"
                                    class="btn beintern-btn-primary"
                                    aria-label="Pesquisar">

                                <i class="bi bi-search"></i>

                            </button>

                            <a href="{{ route('roles.index', ['view' => $viewMode]) }}"
                               class="btn btn-outline-secondary"
                               title="Limpar pesquisa"
                               aria-label="Limpar pesquisa"
                               data-search-reset>

                                <i class="bi bi-arrow-counterclockwise"></i>

                            </a>

                        </div>

                        @error('search')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                </div>

            </form>

        </div>

        {{-- Indicador da pesquisa automática --}}

        <div class="beintern-search-indicator d-none my-3"
             role="status"
             aria-live="polite"
             data-search-loading>

            <span class="spinner-border spinner-border-sm"></span>
            A actualizar resultados...

        </div>

        <div class="alert alert-danger d-none"
             role="alert"
             data-search-error>
        </div>

        {{-- Resultados --}}

        <div data-search-results aria-busy="false">

            <div class="rd-results-bar">

                <span class="rd-result-count" role="status">
                    <strong>{{ $roles->total() }}</strong>
                    {{ $roles->total() === 1 ? 'perfil encontrado' : 'perfis encontrados' }}
                </span>

                <div class="rd-view-switch"
                     role="group"
                     aria-label="Modo de visualização">

                    <a href="{{ request()->fullUrlWithQuery(['view' => 'cards']) }}"
                       class="{{ $viewMode === 'cards' ? 'active' : '' }}"
                       aria-current="{{ $viewMode === 'cards' ? 'true' : 'false' }}">

                        <i class="bi bi-grid"></i>
                        Cartões

                    </a>

                    <a href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}"
                       class="{{ $viewMode === 'table' ? 'active' : '' }}"
                       aria-current="{{ $viewMode === 'table' ? 'true' : 'false' }}">

                        <i class="bi bi-list-ul"></i>
                        Tabela

                    </a>

                </div>

            </div>

            @if ($roles->isEmpty())

                <div class="rd-empty">

                    <i class="bi bi-shield-exclamation"></i>

                    <h3>Nenhum perfil encontrado</h3>

                    <p>Altere os critérios de pesquisa e tente novamente.</p>

                    <a href="{{ route('roles.index', ['view' => $viewMode]) }}"
                       class="btn btn-outline-secondary btn-sm"
                       data-search-reset>

                        Limpar pesquisa

                    </a>

                </div>

            @elseif ($viewMode === 'cards')

                {{-- Visualização em cartões --}}

                <div class="row g-4">

                    @foreach ($roles as $role)

                        @php
                            [$icon, $variant] = $roleAppearance[$role->name]
                                ?? ['bi-shield', 'neutral'];
                        @endphp

                        <div class="col-12 col-md-6 col-xxl-4">

                            <article class="rd-card rd-{{ $variant }}">

                                <div class="rd-card-body">

                                    <div class="rd-card-top">

                                        <div class="rd-role-icon">
                                            <i class="bi {{ $icon }}"></i>
                                        </div>

                                        @if ($role->isSystemRole())

                                            <span class="rd-type rd-protected">
                                                <i class="bi bi-lock"></i>
                                                Sistema
                                            </span>

                                        @else

                                            <span class="rd-type rd-custom">
                                                <i class="bi bi-sliders"></i>
                                                Personalizado
                                            </span>

                                        @endif

                                    </div>

                                    <div class="rd-role-identity">

                                        <h3>

                                            @can('view', $role)

                                                <a href="{{ route('roles.show', $role) }}">
                                                    {{ $role->display_name ?: $role->name }}
                                                </a>

                                            @else

                                                {{ $role->display_name ?: $role->name }}

                                            @endcan

                                        </h3>

                                        <span class="rd-role-code">
                                            {{ $role->name }}
                                        </span>

                                    </div>

                                    <p class="rd-role-description">

                                        {{ $role->description ?: 'Sem descrição atribuída.' }}

                                    </p>

                                    {{-- Indicadores do perfil --}}

                                    <div class="rd-role-metrics">

                                        <div>

                                            <strong>{{ $role->users_count }}</strong>

                                            <span>
                                                <i class="bi bi-people"></i>
                                                Utilizadores
                                            </span>

                                        </div>

                                        <div>

                                            <strong>{{ $role->permissions_count }}</strong>

                                            <span>
                                                <i class="bi bi-key"></i>
                                                Permissões
                                            </span>

                                        </div>

                                    </div>

                                </div>

                                <div class="rd-card-footer">

                                    @include('roles._directory-actions', ['role' => $role])

                                </div>

                            </article>

                        </div>

                    @endforeach

                </div>

            @else

                {{-- Visualização em tabela --}}

                <div class="rd-table-container table-responsive">

                    <table class="table rd-table align-middle mb-0">

                        <thead>

                            <tr>
                                <th scope="col">Perfil de acesso</th>
                                <th scope="col">Tipo</th>
                                <th scope="col" class="text-center">Utilizadores</th>
                                <th scope="col" class="text-center">Permissões</th>
                                <th scope="col" class="text-end">Acções</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($roles as $role)

                                @php
                                    [$icon, $variant] = $roleAppearance[$role->name]
                                        ?? ['bi-shield', 'neutral'];
                                @endphp

                                <tr>

                                    <td>

                                        <div class="rd-table-identity rd-{{ $variant }}">

                                            <div class="rd-role-icon">
                                                <i class="bi {{ $icon }}"></i>
                                            </div>

                                            <div>

                                                @can('view', $role)

                                                    <a href="{{ route('roles.show', $role) }}"
                                                       class="rd-table-name">

                                                        {{ $role->display_name ?: $role->name }}

                                                    </a>

                                                @else

                                                    <span class="rd-table-name">
                                                        {{ $role->display_name ?: $role->name }}
                                                    </span>

                                                @endcan

                                                <div class="rd-role-code">
                                                    {{ $role->name }}
                                                </div>

                                                <div class="rd-table-description">
                                                    {{ $role->description }}
                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                    <td>

                                        @if ($role->isSystemRole())

                                            <span class="rd-type rd-protected">
                                                <i class="bi bi-lock"></i>
                                                Sistema
                                            </span>

                                        @else

                                            <span class="rd-type rd-custom">
                                                Personalizado
                                            </span>

                                        @endif

                                    </td>

                                    <td class="text-center fw-semibold">
                                        {{ $role->users_count }}
                                    </td>

                                    <td class="text-center fw-semibold">
                                        {{ $role->permissions_count }}
                                    </td>

                                    <td>

                                        @include('roles._directory-actions', ['role' => $role])

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

            {{-- Paginação --}}

            @if ($roles->count())

                <div class="rd-pagination">

                    <span>

                        A apresentar {{ $roles->firstItem() }}–{{ $roles->lastItem() }}
                        de {{ $roles->total() }} perfis

                    </span>

                    @if ($roles->hasPages())

                        {{ $roles->withQueryString()->links('pagination::bootstrap-5') }}

                    @endif

                </div>

            @endif

        </div>

    </section>

</div>

@endsection
