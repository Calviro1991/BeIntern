@extends('layouts.admin')

@section('title', 'Novo perfil')

@section('page-section', 'Gestão / Perfis e permissões')

@section('page-title', 'Novo perfil de acesso')

@section('page-icon', 'bi bi-shield-plus')

@section('page-description', 'Crie um perfil personalizado e defina as respectivas permissões de acesso.')


@section('page-actions')

    @can('viewAny', \App\Models\Role::class)
        <a href="{{ route('roles.index') }}" class="btn btn-light">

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

                Novo perfil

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

                        Não foi possível registar o perfil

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
         02. FORMULÁRIO DE CRIAÇÃO
         ====================================================== --}}

    <form action="{{ route('roles.store') }}" method="POST" id="beintern-role-form">

        @csrf

        @include('roles._form', [
            'permissions' => $permissions,
            'selectedPermissions' => [],
        ])

    </form>

@endsection
