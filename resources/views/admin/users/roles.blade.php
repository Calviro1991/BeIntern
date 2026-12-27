@extends('layouts.admin')

@section('title', 'Atribuir perfis')

@section('page-section', 'Gestão / Utilizadores')

@section('page-title', 'Atribuição de perfis')

@section('page-icon', 'bi bi-person-lock')

@section('page-description', 'Gerir os perfis e privilégios de acesso do utilizador.')


@section('page-actions')

    @can('view', $user)
        <a href="{{ route('users.show', $user) }}" class="btn btn-light">

            <i class="bi bi-arrow-left me-1"></i>
            Voltar ao utilizador

        </a>
    @endcan

@endsection


@section('admin-content')

    @php

        $currentRoles = collect((array) old('roles', old('roles_submitted') ? [] : $selectedRoles))
            ->filter(fn($id) => is_numeric($id))
            ->map(fn($id) => (int) $id)
            ->unique()
            ->all();

        $initials = collect(preg_split('/\s+/u', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(fn($name) => mb_strtoupper(mb_substr($name, 0, 1)))
            ->implode('');

    @endphp


    {{-- ======================================================
         01. ERROS DE VALIDAÇÃO
         ====================================================== --}}

    @if ($errors->any())

        <div class="alert alert-danger mb-4" role="alert">

            <h6 class="alert-heading">

                <i class="bi bi-exclamation-circle-fill me-1"></i>

                Não foi possível actualizar os perfis

            </h6>

            <ul class="mb-0">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    {{-- ======================================================
         02. IDENTIFICAÇÃO DO UTILIZADOR
         ====================================================== --}}

    <div class="card beintern-card mb-4">

        <div class="card-body p-4">

            <div class="d-flex flex-wrap align-items-center
                        justify-content-between gap-4">

                <div class="d-flex align-items-center gap-3">

                    @if ($user->avatar)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($user->avatar) }}"
                            alt="Fotografia do utilizador" class="rounded-circle object-fit-cover flex-shrink-0"
                            width="72" height="72">
                    @else
                        <div class="rounded-circle bg-primary-subtle
                                    text-primary fw-bold fs-4 d-flex
                                    align-items-center justify-content-center
                                    flex-shrink-0"
                            style="width: 72px; height: 72px;">

                            {{ $initials }}

                        </div>
                    @endif

                    <div>

                        <h4 class="fw-bold mb-1">

                            {{ $user->name }}

                        </h4>

                        <p class="text-body-secondary mb-1">

                            {{ $user->email }}

                        </p>

                        <small class="text-body-secondary">

                            <i class="bi bi-building me-1"></i>

                            {{ $user->department?->name ?? 'Sem departamento atribuído' }}

                        </small>

                    </div>

                </div>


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


    {{-- ======================================================
         03. PERFIS ACTUALMENTE ATRIBUÍDOS
         ====================================================== --}}

    <div class="card beintern-card mb-4">

        <div class="card-header beintern-card-header">

            <h5 class="beintern-card-title">

                <i class="bi bi-shield-check me-2"></i>
                Perfis actualmente atribuídos

            </h5>

            <p class="beintern-card-description">

                Perfis de acesso associados à conta do utilizador.

            </p>

        </div>

        <div class="card-body p-4">

            <div class="d-flex flex-wrap gap-2">

                @forelse ($user->roles as $assignedRole)
                    <span class="badge rounded-pill
                                 bg-primary-subtle text-primary p-2">

                        <i class="bi bi-shield-check me-1"></i>

                        {{ $assignedRole->display_name }}

                    </span>

                @empty

                    <span class="text-body-secondary">

                        Nenhum perfil atribuído.

                    </span>
                @endforelse

            </div>

        </div>

    </div>


    {{-- ======================================================
         04. FORMULÁRIO DE ATRIBUIÇÃO DE PERFIS
         ====================================================== --}}

    <form action="{{ route('users.roles.update', $user) }}" method="POST" id="beintern-user-roles-form">

        @csrf

        @method('PUT')

        <input type="hidden" name="roles_submitted" value="1">


        <div class="card beintern-card mb-4">

            <div class="card-header beintern-card-header">

                <h5 class="beintern-card-title">

                    <i class="bi bi-person-gear me-2"></i>
                    Perfis disponíveis

                </h5>

                <p class="beintern-card-description">

                    Seleccione os perfis que pretende associar
                    ao utilizador.

                </p>

            </div>


            <div class="card-body p-4">

                <div class="alert alert-info mb-4">

                    <div class="d-flex align-items-start gap-2">

                        <i class="bi bi-info-circle-fill"></i>

                        <div>

                            É possível atribuir mais de um perfil.
                            As permissões dos perfis seleccionados
                            serão acumuladas, respeitando as regras
                            de autorização do sistema.

                        </div>

                    </div>

                </div>


                <div class="row g-3">

                    @forelse ($roles as $availableRole)

                        @php

                            $isSelected = in_array((int) $availableRole->id, $currentRoles, true);

                            $isSystemRole = in_array(
                                $availableRole->name,
                                [
                                    \App\Models\Role::ADMIN,
                                    \App\Models\Role::ROOM_MANAGER,
                                    \App\Models\Role::COLLABORATOR,
                                ],
                                true,
                            );
                        @endphp

                        <div class="col-12 col-xl-6">

                            <div class="border rounded-3 p-3 h-100">

                                <div class="d-flex align-items-start gap-3">

                                    <div class="rounded-3 bg-primary-subtle
                                                text-primary d-flex
                                                align-items-center
                                                justify-content-center
                                                flex-shrink-0"
                                        style="width: 48px; height: 48px;">

                                        <i class="bi bi-shield-check fs-4"></i>

                                    </div>


                                    <div class="flex-grow-1">

                                        <div class="form-check mb-2">

                                            <input type="checkbox" name="roles[]" id="user-role-{{ $availableRole->id }}"
                                                value="{{ $availableRole->id }}" class="form-check-input"
                                                aria-describedby="role-description-{{ $availableRole->id }}"
                                                @checked($isSelected)>

                                            <label for="user-role-{{ $availableRole->id }}"
                                                class="form-check-label fw-bold">

                                                {{ $availableRole->display_name }}

                                            </label>

                                        </div>


                                        <code class="small">

                                            {{ $availableRole->name }}

                                        </code>


                                        <p class="text-body-secondary small my-2"
                                            id="role-description-{{ $availableRole->id }}">

                                            {{ $availableRole->description ?: 'Sem descrição disponível.' }}

                                        </p>


                                        <div class="d-flex flex-wrap gap-2">

                                            @if ($isSystemRole)
                                                <span class="badge bg-secondary-subtle text-body">

                                                    Perfil do sistema

                                                </span>
                                            @else
                                                <span class="badge bg-primary-subtle text-primary">

                                                    Personalizado

                                                </span>
                                            @endif


                                            <span class="badge bg-success-subtle text-success">

                                                <i class="bi bi-key me-1"></i>

                                                {{ $availableRole->permissions_count }}
                                                permissões

                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12 text-center py-5">

                            <i class="bi bi-shield display-5
                                      text-body-secondary"></i>

                            <h6 class="mt-3">

                                Nenhum perfil disponível

                            </h6>

                            <p class="text-body-secondary mb-0">

                                Não existem perfis disponíveis
                                para atribuição.

                            </p>

                        </div>
                    @endforelse

                </div>


                @error('roles')
                    <div class="text-danger small mt-3">

                        {{ $message }}

                    </div>
                @enderror

            </div>

        </div>


        {{-- ======================================================
             05. AVISO DE SEGURANÇA
             ====================================================== --}}

        <div class="alert alert-warning mb-4">

            <div class="d-flex align-items-start gap-3">

                <i class="bi bi-exclamation-triangle-fill fs-5"></i>

                <div>

                    <h6 class="alert-heading mb-2">

                        Atenção às alterações de acesso

                    </h6>

                    <p class="mb-2">

                        A alteração dos perfis poderá conceder ou
                        retirar privilégios de acesso ao sistema.

                    </p>

                    <p class="mb-0">

                        Após uma alteração efectiva, as sessões
                        existentes do utilizador serão invalidadas,
                        sendo necessário iniciar sessão novamente.

                    </p>

                </div>

            </div>

        </div>


        {{-- ======================================================
             06. ACÇÕES DO FORMULÁRIO
             ====================================================== --}}

        <div class="card beintern-card">

            <div class="card-body p-3">

                <div class="d-flex flex-wrap align-items-center
                            justify-content-between gap-3">

                    <small class="text-body-secondary">

                        Seleccione pelo menos um perfil de acesso.

                    </small>


                    <div class="d-flex flex-wrap gap-2">

                        <a href="{{ route('users.show', $user) }}" class="btn btn-outline-secondary">

                            <i class="bi bi-x-circle me-1"></i>
                            Cancelar

                        </a>


                        @can('assignRoles', $user)
                            <button type="submit" class="btn beintern-btn-primary" @disabled($roles->isEmpty())>

                                <i class="bi bi-check-circle me-1"></i>
                                Guardar perfis

                            </button>
                        @endcan

                    </div>

                </div>

            </div>

        </div>

    </form>

@endsection
