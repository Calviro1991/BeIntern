@extends('layouts.admin')

{{-- Identificação da página --}}
@section('title', 'Editar utilizador')

@section('page-section', 'Gestão / Utilizadores / Editar utilizador')

@section('page-title', 'Editar utilizador')

@section('page-icon', 'bi bi-person-gear')

@section('page-description', 'Actualize os dados pessoais, profissionais e de acesso do utilizador.')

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

                Editar utilizador

            </li>

        </ol>

    </nav>

@endsection

{{-- Conteúdo principal --}}
@section('admin-content')

    {{-- Identificação do utilizador --}}
    <div class="card beintern-card mb-4">

        <div class="card-body p-4">

            <div
                class="d-flex flex-wrap
                        align-items-center
                        justify-content-between gap-3">

                <div class="d-flex align-items-center gap-3">

                    {{-- Fotografia ou iniciais --}}
                    <div class="beintern-user-avatar">

                        @if ($user->avatar)
                            <img src="{{ Storage::disk('public')->url($user->avatar) }}"
                                alt="Fotografia de {{ $user->name }}" class="rounded-circle" width="40" height="40"
                                style="object-fit: cover;">
                        @else
                            {{ collect(preg_split('/\s+/u', trim($user->name)))->filter()->take(2)->map(fn($name) => mb_strtoupper(mb_substr($name, 0, 1)))->implode('') }}
                        @endif

                    </div>

                    {{-- Dados de identificação --}}
                    <div>

                        <h5 class="mb-1">
                            {{ $user->name }}
                        </h5>

                        <p class="text-body-secondary mb-0">
                            {{ $user->email }}
                        </p>

                    </div>

                </div>

                {{-- Estado actual da conta --}}
                <div>

                    @if ($user->is_active)
                        <span class="badge bg-success-subtle text-success">

                            <i class="bi bi-check-circle me-1"></i>
                            Conta activa

                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger">

                            <i class="bi bi-x-circle me-1"></i>
                            Conta inactiva

                        </span>
                    @endif

                </div>

            </div>

        </div>

    </div>

    {{-- Mensagem geral de validação --}}
    @if ($errors->any())
        <div class="alert alert-danger beintern-alert" role="alert">

            <div class="d-flex align-items-start gap-3">

                <i class="bi bi-exclamation-triangle-fill fs-5" aria-hidden="true"></i>

                <div>

                    <h6 class="alert-heading mb-1">
                        Não foi possível actualizar o utilizador.
                    </h6>

                    <p class="mb-0">
                        Verifique os campos assinalados,
                        corrija os dados e tente novamente.
                    </p>

                </div>

            </div>

        </div>
    @endif

    {{-- Formulário de edição --}}
    <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data" autocomplete="off"
        id="user-edit-form">

        @csrf

        @method('PUT')

        @include('users._form', ['user' => $user])

    </form>

@endsection
