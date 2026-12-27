@extends('layouts.admin')

{{-- Identificação da página --}}
@section('title', 'Novo utilizador')

@section('page-section', 'Gestão / Utilizadores / Novo utilizador')

@section('page-title', 'Novo utilizador')

@section('page-icon', 'bi bi-person-plus')

@section('page-description', 'Registe um novo utilizador e configure os seus dados de acesso ao BeIntern.')

{{-- Acções do cabeçalho --}}
@section('page-actions')

    <a href="{{ route('users.index') }}" class="btn btn-light">

        <i class="bi bi-arrow-left me-2"></i>
        Voltar à listagem

    </a>

@endsection

{{-- Navegação contextual --}}
@section('breadcrumb')

    <nav aria-label="Navegação contextual">

        <ol class="breadcrumb">

            <li class="breadcrumb-item">
                Gestão
            </li>

            <li class="breadcrumb-item">

                <a href="{{ route('users.index') }}">
                    Utilizadores
                </a>

            </li>

            <li class="breadcrumb-item active" aria-current="page">

                Novo utilizador

            </li>

        </ol>

    </nav>

@endsection

{{-- Conteúdo principal --}}
@section('admin-content')

    {{-- Mensagem geral de validação --}}
    @if ($errors->any())
        <div class="alert alert-danger beintern-alert" role="alert">

            <div class="d-flex align-items-start gap-3">

                <i class="bi bi-exclamation-triangle-fill fs-5" aria-hidden="true"></i>

                <div>

                    <h6 class="alert-heading mb-1">
                        Não foi possível registar o utilizador.
                    </h6>

                    <p class="mb-0">
                        Verifique os campos assinalados,
                        corrija os dados e tente novamente.
                    </p>

                </div>

            </div>

        </div>
    @endif

    {{-- Formulário de registo --}}
    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off"
        id="user-create-form">

        @csrf

        @include('users._form', ['user' => null])

    </form>

@endsection
