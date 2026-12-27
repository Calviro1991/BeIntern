@extends('layouts.admin')

@section('title', 'Detalhes do perfil')
@section('page-section', 'Gestão / Perfis e permissões')
@section('page-title', 'Detalhes do perfil')
@section('page-icon', 'bi bi-shield-check')
@section('page-description', 'Consulte os privilégios e as permissões atribuídas ao perfil de acesso.')

@section('page-actions')

    <div class="d-flex flex-wrap gap-2">

        @can('viewAny', \App\Models\Role::class)

            <a href="{{ route('roles.index') }}" class="btn btn-outline-light">
                <i class="bi bi-arrow-left me-2"></i>
                Voltar à listagem
            </a>

        @endcan

        @unless ($isProtected)

            @can('update', $role)

                @can('assignPermissions', $role)

                    <a href="{{ route('roles.edit', $role) }}" class="btn btn-light">

                        <i class="bi bi-pencil-square me-2"></i>
                        Editar perfil

                    </a>

                @endcan

            @endcan

        @endunless

    </div>

@endsection

@section('breadcrumb')

    <nav aria-label="Navegação contextual">

        <ol class="breadcrumb">

            <li class="breadcrumb-item">Gestão</li>

            <li class="breadcrumb-item">
                <a href="{{ route('roles.index') }}">
                    Perfis e permissões
                </a>
            </li>

            <li class="breadcrumb-item active" aria-current="page">
                {{ $role->display_name ?: $role->name }}
            </li>

        </ol>

    </nav>

@endsection

@section('admin-content')

@php
    $moduleCatalog = config('beintern_access.modules', []);

    $roleIcons = [
        'super-admin' => 'bi-shield-fill-check',
        'admin' => 'bi-pc-display',
        'collaborator' => 'bi-person-badge',
        'intern' => 'bi-mortarboard',
        'supervisor' => 'bi-clipboard-check',
        'department-manager' => 'bi-building',
        'national-manager' => 'bi-globe',
        'finance' => 'bi-cash-stack',
    ];

    $metrics = [
        ['Utilizadores associados', $role->users_count, 'bi-people'],
        ['Permissões atribuídas', $role->permissions_count, 'bi-key'],
        ['Módulos abrangidos', $permissions->count(), 'bi-grid'],
    ];
@endphp

<div class="beintern-role-details">

    {{-- ==================================================
         IDENTIFICAÇÃO DO PERFIL
    ================================================== --}}

    <section class="rdp-hero mb-4">

        <div class="rdp-hero-main">

            <div class="rdp-avatar">

                <i class="bi {{ $roleIcons[$role->name] ?? 'bi-shield' }}"></i>

            </div>

            <div class="rdp-hero-info">

                <h2>{{ $role->display_name ?: $role->name }}</h2>

                <div class="d-flex align-items-center flex-wrap gap-2">

                    <code class="rdp-identifier">{{ $role->name }}</code>

                    @if ($isProtected)

                        <span class="rdp-protected">

                            <i class="bi bi-lock-fill"></i>
                            Perfil institucional protegido

                        </span>

                    @else

                        <span class="rdp-custom">

                            <i class="bi bi-sliders"></i>
                            Perfil personalizado

                        </span>

                    @endif

                </div>

                <p class="rdp-description">

                    {{ $role->description ?: 'Sem descrição atribuída.' }}

                </p>

            </div>

        </div>

        {{-- Indicadores --}}

        <div class="row g-3">

            @foreach ($metrics as [$label, $value, $icon])

                <div class="col-12 col-md-4">

                    <div class="rdp-metric">

                        <div class="rdp-metric-icon">
                            <i class="bi {{ $icon }}"></i>
                        </div>

                        <div>

                            <div class="rdp-metric-value">
                                {{ number_format($value, 0, ',', '.') }}
                            </div>

                            <div class="rdp-metric-label">
                                {{ $label }}
                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </section>

    {{-- ==================================================
         PROTECÇÃO INSTITUCIONAL
    ================================================== --}}

    @if ($isProtected)

        <div class="rdp-notice mb-4">

            <div class="rdp-notice-icon">
                <i class="bi bi-shield-lock"></i>
            </div>

            <div>

                <h3>Perfil protegido pelo sistema</h3>

                <p>
                    Este perfil integra a estrutura institucional de controlo
                    de acessos. A sua alteração ou eliminação não é permitida
                    através da interface administrativa.
                </p>

            </div>

        </div>

    @endif

    {{-- ==================================================
         PERMISSÕES ATRIBUÍDAS
    ================================================== --}}

    <section class="rdp-panel mb-4" data-rdp-permissions>

        <div class="rdp-panel-header">

            <div class="rdp-section-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <div>

                <h2>Permissões atribuídas</h2>

                <p data-rdp-result-count aria-live="polite">

                    {{ $role->permissions_count }} permissões distribuídas
                    por {{ $permissions->count() }} módulos

                </p>

            </div>

        </div>

        <div class="rdp-panel-body">

            @if ($permissions->isNotEmpty())

                {{-- Pesquisa instantânea --}}

                <div class="input-group rdp-search mb-4">

                    <span class="input-group-text">

                        <i class="bi bi-search"></i>

                    </span>

                    <input
                        type="search"
                        class="form-control"
                        aria-label="Pesquisar permissões"
                        placeholder="Pesquisar permissões ou módulos..."
                        autocomplete="off"
                        data-rdp-search>

                </div>

                <div class="row g-3">

                    @foreach ($permissions as $module => $items)

                        @php

                            $moduleMeta = $moduleCatalog[$module] ?? [];

                            $moduleLabel = $moduleMeta['label']
                                ?? \Illuminate\Support\Str::headline($module ?: 'Outros');

                            $moduleIcon = $moduleMeta['icon'] ?? 'bi-grid';

                        @endphp

                        <div class="col-12 col-lg-6 col-xxl-4"
                             data-rdp-module
                             data-module-label="{{ $moduleLabel }} {{ $module }}">

                            <article class="rdp-module">

                                <div class="rdp-module-header">

                                    <div class="rdp-module-icon">

                                        <i class="bi {{ $moduleIcon }}"></i>

                                    </div>

                                    <h3>{{ $moduleLabel }}</h3>

                                    <span class="rdp-module-count"
                                          data-rdp-module-count>

                                        {{ $items->count() }}

                                    </span>

                                </div>

                                <div class="rdp-permission-list">

                                    @foreach ($items as $permission)

                                        <div class="rdp-permission"
                                             data-rdp-permission>

                                            <div class="rdp-permission-check">

                                                <i class="bi bi-check-circle-fill"
                                                   aria-hidden="true"></i>

                                            </div>

                                            <div class="rdp-permission-info">

                                                <strong>

                                                    {{ $permission->display_name ?: $permission->name }}

                                                </strong>

                                                @if (
                                                    filled($permission->description)
                                                    && trim($permission->description) !== trim(
                                                        $permission->display_name ?: $permission->name
                                                    )
                                                )

                                                    <p>{{ $permission->description }}</p>

                                                @endif

                                                <code>{{ $permission->name }}</code>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            </article>

                        </div>

                    @endforeach

                </div>

                <div class="rdp-empty" data-rdp-no-results hidden>

                    <i class="bi bi-search"></i>

                    <h3>Nenhuma permissão encontrada</h3>

                    <p>Experimente outro termo de pesquisa.</p>

                </div>

            @else

                <div class="rdp-empty">

                    <i class="bi bi-shield-exclamation"></i>

                    <h3>Nenhuma permissão atribuída</h3>

                    <p>Este perfil ainda não possui permissões de acesso.</p>

                </div>

            @endif

        </div>

    </section>

    {{-- ==================================================
         INFORMAÇÕES TÉCNICAS
    ================================================== --}}

    <section class="rdp-panel">

        <div class="rdp-panel-header">

            <div class="rdp-section-icon">
                <i class="bi bi-info-circle"></i>
            </div>

            <h2>Informações técnicas</h2>

        </div>

        <div class="rdp-panel-body">

            <dl class="rdp-information-grid">

                <div>

                    <dt>Contexto de autenticação</dt>

                    <dd>

                        <i class="bi bi-globe me-1"></i>

                        {{ $role->guard_name === 'web' ? 'Aplicação Web' : $role->guard_name }}

                    </dd>

                </div>

                <div>

                    <dt>Tipo de perfil</dt>

                    <dd>
                        {{ $isProtected ? 'Institucional' : 'Personalizado' }}
                    </dd>

                </div>

                <div>

                    <dt>Data de registo</dt>

                    <dd>

                        <i class="bi bi-calendar3 me-1"></i>

                        {{ $role->created_at?->format('d/m/Y H:i') ?? '—' }}

                    </dd>

                </div>

                <div>

                    <dt>Última actualização</dt>

                    <dd>

                        <i class="bi bi-clock-history me-1"></i>

                        {{ $role->updated_at?->format('d/m/Y H:i') ?? '—' }}

                    </dd>

                </div>

            </dl>

        </div>

    </section>

    {{-- Eliminação de perfis personalizados --}}

    @unless ($isProtected)

        @can('delete', $role)

            <div class="rdp-danger-zone mt-4">

                <div>
                    <h3>Eliminar perfil</h3>
                    <p>Remover definitivamente este perfil personalizado.</p>
                </div>

                <form method="POST"
                      action="{{ route('roles.destroy', $role) }}"
                      data-confirm
                      data-confirm-variant="danger"
                      data-confirm-title="Eliminar perfil"
                      data-confirm-message="Confirma a eliminação deste perfil?"
                      data-confirm-record="{{ $role->display_name }}"
                      data-confirm-warning="Esta operação não pode ser revertida."
                      data-confirm-button="Sim, eliminar">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-outline-danger">

                        <i class="bi bi-trash me-2"></i>

                        Eliminar perfil

                    </button>

                </form>

            </div>

        @endcan

    @endunless

</div>

@endsection
