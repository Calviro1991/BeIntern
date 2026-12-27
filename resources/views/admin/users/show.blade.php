@extends('layouts.admin')

@section('title', 'Detalhes do utilizador')

@section('page-section', 'Administração / Utilizadores')

@section('page-title', 'Detalhes do utilizador')

@section('page-icon', 'bi-person-vcard')

@section('page-description', 'Informações pessoais, profissionais e de segurança da conta.')

@section('page-actions')

    <div class="d-flex flex-wrap align-items-center gap-2">

        <a href="{{ route('users.index') }}"
           class="btn btn-outline-light">

            <i class="bi bi-arrow-left me-1"></i>
            Voltar

        </a>

        @can('update', $user)

            <a href="{{ route('users.edit', $user) }}"
               class="btn btn-light">

                <i class="bi bi-pencil-square me-1"></i>
                Editar utilizador

            </a>

        @endcan

        @if (Route::has('users.roles.edit'))

            @can('assignRoles', $user)

                <a href="{{ route('users.roles.edit', $user) }}"
                   class="btn btn-outline-light">

                    <i class="bi bi-shield-lock me-1"></i>
                    Gerir perfis

                </a>

            @endcan

        @endif

    </div>

@endsection

@section('admin-content')

    @php

        $initials = collect(
            preg_split('/\s+/u', trim($user->name))
        )
            ->filter()
            ->take(2)
            ->map(fn ($name) => mb_strtoupper(
                mb_substr($name, 0, 1)
            ))
            ->implode('');

        $emailVerified = $user->email_verified_at !== null;

        $twoFactorEnabled = filled($user->two_factor_secret)
            && $user->two_factor_confirmed_at !== null;

    @endphp

    <div class="beintern-profile">

        {{-- ==================================================
             IDENTIFICAÇÃO PRINCIPAL
        ================================================== --}}

        <section class="beintern-profile-card beintern-profile-hero mb-4">

            <div class="beintern-profile-hero-body">

                <div class="beintern-profile-avatar">

                    @if ($user->avatar)

                        <img src="{{ Storage::disk('public')->url($user->avatar) }}"
                             alt="Fotografia de {{ $user->name }}">

                    @else

                        <span aria-hidden="true">
                            {{ $initials }}
                        </span>

                    @endif

                </div>

                <div class="beintern-profile-identity">

                    <h2 class="beintern-profile-name">
                        {{ $user->name }}
                    </h2>

                    <div class="beintern-profile-email">

                        <i class="bi bi-envelope me-1"></i>

                        {{ $user->email }}

                    </div>

                    @if ($user->job_title)

                        <div class="beintern-profile-position">

                            {{ $user->job_title }}

                        </div>

                    @endif

                    <div class="d-flex flex-wrap gap-2 mt-3">

                        @if ($user->is_active)

                            <span class="beintern-profile-badge is-active">

                                <i class="bi bi-check-circle me-1"></i>

                                Conta activa

                            </span>

                        @else

                            <span class="beintern-profile-badge is-inactive">

                                <i class="bi bi-x-circle me-1"></i>

                                Conta inactiva

                            </span>

                        @endif

                        @if ($user->id === auth()->id())

                            <span class="beintern-profile-badge is-info">

                                <i class="bi bi-person-check me-1"></i>

                                Minha conta

                            </span>

                        @endif

                    </div>

                </div>

                <div class="beintern-profile-id">

                    <div class="beintern-profile-label">
                        Identificador
                    </div>

                    <strong>#{{ $user->id }}</strong>

                </div>

            </div>

        </section>

        {{-- ==================================================
             PERFIS DE ACESSO
        ================================================== --}}

        <section class="beintern-profile-card mb-4">

            <div class="beintern-profile-card-header">

                <span class="beintern-profile-section-icon">

                    <i class="bi bi-shield-check"></i>

                </span>

                <h3>Perfis de acesso</h3>

            </div>

            <div class="beintern-profile-card-body">

                <div class="row g-3">

                    @forelse ($user->roles as $role)

                        <div class="col-12 col-lg-6 col-xxl-4">

                            <div class="beintern-profile-role h-100">

                                <div class="beintern-profile-role-icon">

                                    <i class="bi bi-shield-lock"></i>

                                </div>

                                <div>

                                    <div class="beintern-profile-role-name">

                                        {{ $role->display_name ?: $role->name }}

                                    </div>

                                    @if ($role->description)

                                        <div class="beintern-profile-role-description">

                                            {{ $role->description }}

                                        </div>

                                    @endif

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12 text-body-secondary">

                            Nenhum perfil de acesso atribuído.

                        </div>

                    @endforelse

                </div>

            </div>

        </section>

        <div class="row g-4 mb-4">

            {{-- ==================================================
                 INFORMAÇÕES INSTITUCIONAIS
            ================================================== --}}

            <div class="col-12 col-xl-6">

                <section class="beintern-profile-card h-100">

                    <div class="beintern-profile-card-header">

                        <span class="beintern-profile-section-icon">

                            <i class="bi bi-person-vcard"></i>

                        </span>

                        <h3>Informações institucionais</h3>

                    </div>

                    <div class="beintern-profile-card-body">

                        @foreach ([
                            [
                                'icon' => 'bi-building',
                                'label' => 'Departamento',
                                'value' => $user->department?->name,
                                'empty' => 'Não atribuído',
                            ],
                            [
                                'icon' => 'bi-person-vcard',
                                'label' => 'Número de funcionário',
                                'value' => $user->employee_number,
                                'empty' => 'Não atribuído',
                            ],
                            [
                                'icon' => 'bi-briefcase',
                                'label' => 'Cargo ou função',
                                'value' => $user->job_title,
                                'empty' => 'Não atribuído',
                            ],
                            [
                                'icon' => 'bi-telephone',
                                'label' => 'Telefone',
                                'value' => $user->phone,
                                'empty' => 'Não informado',
                            ],
                        ] as $field)

                            <div class="beintern-profile-detail-row">

                                <div class="beintern-profile-detail-icon">

                                    <i class="bi {{ $field['icon'] }}"></i>

                                </div>

                                <div class="flex-grow-1">

                                    <div class="beintern-profile-label">

                                        {{ $field['label'] }}

                                    </div>

                                    <div @class([
                                        'beintern-profile-value',
                                        'is-empty' => blank($field['value'])
                                    ])>

                                        {{ $field['value'] ?: $field['empty'] }}

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </section>

            </div>

            {{-- ==================================================
                 SEGURANÇA E ACESSO
            ================================================== --}}

            <div class="col-12 col-xl-6">

                <section class="beintern-profile-card h-100">

                    <div class="beintern-profile-card-header">

                        <span class="beintern-profile-section-icon">

                            <i class="bi bi-lock"></i>

                        </span>

                        <h3>Segurança da conta</h3>

                    </div>

                    <div class="beintern-profile-card-body">

                        <div class="beintern-profile-detail-row">

                            <div class="beintern-profile-detail-icon">

                                <i class="bi bi-envelope-check"></i>

                            </div>

                            <div class="flex-grow-1">

                                <div class="beintern-profile-label">

                                    Verificação do e-mail

                                </div>

                                <span @class([
                                    'beintern-profile-badge',
                                    'is-active' => $emailVerified,
                                    'is-warning' => !$emailVerified,
                                ])>

                                    {{ $emailVerified ? 'Verificado' : 'Não verificado' }}

                                </span>

                            </div>

                        </div>

                        <div class="beintern-profile-detail-row">

                            <div class="beintern-profile-detail-icon">

                                <i class="bi bi-shield-lock"></i>

                            </div>

                            <div class="flex-grow-1">

                                <div class="beintern-profile-label">

                                    Autenticação de dois factores (2FA)

                                </div>

                                <span @class([
                                    'beintern-profile-badge',
                                    'is-active' => $twoFactorEnabled,
                                    'is-warning' => !$twoFactorEnabled,
                                ])>

                                    {{ $twoFactorEnabled ? 'Activada' : 'Não activada' }}

                                </span>

                            </div>

                        </div>

                        <div class="beintern-profile-detail-row">

                            <div class="beintern-profile-detail-icon">

                                <i class="bi bi-clock-history"></i>

                            </div>

                            <div class="flex-grow-1">

                                <div class="beintern-profile-label">

                                    Último acesso

                                </div>

                                <div class="beintern-profile-value">

                                    {{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Sem registo' }}

                                </div>

                            </div>

                        </div>

                        <div class="beintern-profile-detail-row">

                            <div class="beintern-profile-detail-icon">

                                <i class="bi bi-globe2"></i>

                            </div>

                            <div class="flex-grow-1">

                                <div class="beintern-profile-label">

                                    Último endereço IP

                                </div>

                                <div class="beintern-profile-value font-monospace">

                                    {{ $user->last_login_ip ?: 'Sem registo' }}

                                </div>

                            </div>

                        </div>

                    </div>

                </section>

            </div>

        </div>

        {{-- ==================================================
             HISTÓRICO DO REGISTO
        ================================================== --}}

        <section class="beintern-profile-card">

            <div class="beintern-profile-card-header">

                <span class="beintern-profile-section-icon">

                    <i class="bi bi-clock-history"></i>

                </span>

                <h3>Histórico do registo</h3>

            </div>

            <div class="beintern-profile-card-body">

                <div class="row g-4">

                    <div class="col-12 col-md-6">

                        <div class="beintern-profile-history-item">

                            <div class="beintern-profile-detail-icon">

                                <i class="bi bi-calendar-plus"></i>

                            </div>

                            <div>

                                <div class="beintern-profile-label">
                                    Data de criação da conta
                                </div>

                                <div class="beintern-profile-value">

                                    {{ $user->created_at?->format('d/m/Y H:i') ?? 'Sem registo' }}

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-12 col-md-6">

                        <div class="beintern-profile-history-item">

                            <div class="beintern-profile-detail-icon">

                                <i class="bi bi-calendar-check"></i>

                            </div>

                            <div>

                                <div class="beintern-profile-label">
                                    Última actualização
                                </div>

                                <div class="beintern-profile-value">

                                    {{ $user->updated_at?->format('d/m/Y H:i') ?? 'Sem registo' }}

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </div>

@endsection
