@extends('layouts.admin')

@section('title', 'Editar perfil')

@section('page-section', 'Gestão / Perfis e permissões')

@section('page-title', 'Editar perfil de acesso')

@section('page-icon', 'bi bi-pencil-square')

@section('page-description', 'Actualize as informações e permissões do perfil de acesso.')


@section('page-actions')

    @can('view', $role)
        <a href="{{ route('roles.show', $role) }}" class="btn btn-light">

            <i class="bi bi-eye me-1"></i>
            Consultar perfil

        </a>
    @endcan


    @can('viewAny', \App\Models\Role::class)
        <a href="{{ route('roles.index') }}" class="btn btn-outline-light">

            <i class="bi bi-arrow-left me-1"></i>
            Voltar à listagem

        </a>
    @endcan

@endsection


@section('breadcrumb')

    <nav aria-label="breadcrumb">

        <ol class="breadcrumb mb-3">

            <li class="breadcrumb-item">

                Gestão

            </li>

            <li class="breadcrumb-item">

                <a href="{{ route('roles.index') }}">

                    Perfis e permissões

                </a>

            </li>

            <li class="breadcrumb-item active" aria-current="page">

                Editar perfil

            </li>

        </ol>

    </nav>

@endsection


@section('admin-content')

    {{-- ======================================================
         01. ERROS DE VALIDAÇÃO
         ====================================================== --}}

    @if ($errors->any())

        <div class="alert alert-danger mb-4" role="alert">

            <div class="d-flex align-items-start gap-3">

                <i class="bi bi-exclamation-circle-fill fs-5" aria-hidden="true"></i>

                <div>

                    <h6 class="alert-heading mb-2">

                        Não foi possível actualizar o perfil

                    </h6>

                    <p class="mb-2">

                        Verifique os campos abaixo e corrija
                        as informações assinaladas.

                    </p>

                    <ul class="mb-0">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif


    {{-- ======================================================
         02. IDENTIFICAÇÃO DO PERFIL
         ====================================================== --}}

    <div class="card beintern-card mb-4">

        <div class="card-body p-4">

            <div class="d-flex flex-wrap align-items-center
                        justify-content-between gap-3">

                <div class="d-flex align-items-center gap-3">

                    <div class="rounded-3 bg-primary-subtle
                                text-primary d-flex
                                align-items-center justify-content-center
                                flex-shrink-0"
                        style="width: 64px; height: 64px;">

                        <i class="bi bi-shield-check fs-2"></i>

                    </div>

                    <div>

                        <h5 class="fw-bold mb-1">

                            {{ $role->display_name }}

                        </h5>

                        <div class="text-body-secondary mb-2">

                            <code>{{ $role->name }}</code>

                        </div>

                        <span class="badge bg-primary-subtle text-primary">

                            <i class="bi bi-shield me-1"></i>
                            Perfil personalizado

                        </span>

                    </div>

                </div>


                <div class="d-flex flex-wrap gap-4">

                    <div>

                        <small class="text-body-secondary d-block">

                            Permissões atribuídas

                        </small>

                        <h5 class="fw-bold mb-0">

                            {{ count($selectedPermissions) }}

                        </h5>

                    </div>


                    <div>

                        <small class="text-body-secondary d-block">

                            Última actualização

                        </small>

                        <span class="fw-semibold">

                            {{ $role->updated_at?->format('d/m/Y H:i') ?? 'Sem registo' }}

                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ======================================================
         03. FORMULÁRIO DE ACTUALIZAÇÃO
         ====================================================== --}}

    <form action="{{ route('roles.update', $role) }}" method="POST" id="beintern-role-form">

        @csrf

        @method('PUT')

        @include('roles._form', [
            'role' => $role,
            'permissions' => $permissions,
            'selectedPermissions' => $selectedPermissions,
        ])

    </form>

@endsection
