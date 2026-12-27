@extends('layouts.admin')

@section('title', 'Utilizadores')
@section('page-section', 'Gestão / Utilizadores')
@section('page-title', 'Utilizadores')
@section('page-icon', 'bi bi-people')
@section('page-description', 'Gestão das contas de acesso do BeIntern.')

@section('page-actions')

    @can('create', \App\Models\User::class)

        <div class="d-flex flex-wrap gap-2">

            @if (Route::has('users.import.create'))
                <a href="{{ route('users.import.create') }}"
                   class="btn btn-outline-light">

                    <i class="bi bi-file-earmark-excel me-2"></i>
                    Importar Excel

                </a>
            @endif

            <a href="{{ route('users.create') }}"
               class="btn btn-light">

                <i class="bi bi-person-plus me-2"></i>
                Novo utilizador

            </a>

        </div>

    @endcan

@endsection

@section('admin-content')

@php
    $viewMode = request('view') === 'cards' ? 'cards' : 'table';

    $indicators = [
        [
            'label' => 'Total de utilizadores',
            'value' => $statistics['total'],
            'icon' => 'bi-people',
            'variant' => 'primary',
        ],
        [
            'label' => 'Contas activas',
            'value' => $statistics['active'],
            'icon' => 'bi-person-check',
            'variant' => 'success',
        ],
        [
            'label' => 'Contas inactivas',
            'value' => $statistics['inactive'],
            'icon' => 'bi-person-x',
            'variant' => 'warning',
        ],
    ];
@endphp

<div class="beintern-directory">

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Indicadores --}}

    <div class="row g-3 mb-4">

        @foreach ($indicators as $indicator)

            <div class="col-12 col-md-4">

                <div class="bu-stat bu-stat--{{ $indicator['variant'] }}">

                    <div class="bu-stat-icon">
                        <i class="bi {{ $indicator['icon'] }}"></i>
                    </div>

                    <div>
                        <div class="bu-stat-label">
                            {{ $indicator['label'] }}
                        </div>

                        <div class="bu-stat-value">
                            {{ number_format($indicator['value'], 0, ',', '.') }}
                        </div>
                    </div>

                </div>

            </div>

        @endforeach

    </div>

    {{-- Listagem e pesquisa automática --}}

    <section id="beintern-users-search"
             class="bu-panel"
             data-live-search>

        <div class="bu-panel-header">

            <div class="d-flex align-items-center gap-3">

                <div class="bu-heading-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <h2>Lista de utilizadores</h2>
                    <p>Directório de contas institucionais</p>
                </div>

            </div>

        </div>

        {{-- Pesquisa e filtros --}}

        <div class="bu-filters">

            <form method="GET"
                  action="{{ route('users.index') }}"
                  data-search-form>

                <input type="hidden"
                       name="view"
                       value="{{ $viewMode }}">

                <div class="row g-3 align-items-end">

                    <div class="col-12 col-xl-5">

                        <label for="search" class="form-label">
                            Pesquisar utilizador
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-search"></i>
                            </span>

                            <input
                                type="search"
                                name="search"
                                id="search"
                                class="form-control"
                                value="{{ request('search') }}"
                                placeholder="Nome, e-mail, número ou telefone"
                                maxlength="150"
                                autocomplete="off"
                                data-search-input>

                        </div>

                    </div>

                    <div class="col-12 col-md-6 col-xl-3">

                        <label for="department_id" class="form-label">
                            Departamento
                        </label>

                        <select name="department_id"
                                id="department_id"
                                class="form-select"
                                data-search-filter>

                            <option value="">Todos os departamentos</option>

                            @foreach ($departments as $department)

                                <option value="{{ $department->id }}"
                                    @selected(
                                        (string) request('department_id')
                                        === (string) $department->id
                                    )>

                                    {{ $department->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-12 col-md-6 col-xl-2">

                        <label for="status" class="form-label">
                            Estado
                        </label>

                        <select name="status"
                                id="status"
                                class="form-select"
                                data-search-filter>

                            <option value="">Todos</option>

                            <option value="active"
                                @selected(request('status') === 'active')>
                                Activo
                            </option>

                            <option value="inactive"
                                @selected(request('status') === 'inactive')>
                                Inactivo
                            </option>

                        </select>

                    </div>

                    <div class="col-12 col-xl-2">

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn beinhtern-btn-primary bu-filter-button flex-fill">

                                <i class="bi bi-search me-1"></i>
                                Filtrar

                            </button>

                            <a href="{{ route('users.index', ['view' => $viewMode]) }}"
                               class="btn btn-outline-secondary bu-reset-button"
                               title="Limpar filtros"
                               aria-label="Limpar filtros"
                               data-search-reset>

                                <i class="bi bi-arrow-counterclockwise"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

        {{-- Estado da pesquisa --}}

        <div class="beintern-search-indicator d-none mx-3 my-2"
             role="status"
             aria-live="polite"
             data-search-loading>

            <span class="spinner-border spinner-border-sm"></span>
            A actualizar resultados...

        </div>

        <div class="alert alert-danger d-none mx-3"
             role="alert"
             data-search-error>
        </div>

        {{-- Resultados --}}

        <div data-search-results aria-busy="false">

            <div class="bu-results-toolbar">

                <div class="bu-result-count" role="status">

                    <strong>{{ number_format($users->total(), 0, ',', '.') }}</strong>

                    {{ $users->total() === 1 ? 'utilizador encontrado' : 'utilizadores encontrados' }}

                </div>

                <div class="bu-view-switch"
                     role="group"
                     aria-label="Modo de visualização">

                    <a href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}"
                       class="{{ $viewMode === 'table' ? 'is-active' : '' }}"
                       aria-current="{{ $viewMode === 'table' ? 'true' : 'false' }}">

                        <i class="bi bi-list-ul"></i>
                        <span>Tabela</span>

                    </a>

                    <a href="{{ request()->fullUrlWithQuery(['view' => 'cards']) }}"
                       class="{{ $viewMode === 'cards' ? 'is-active' : '' }}"
                       aria-current="{{ $viewMode === 'cards' ? 'true' : 'false' }}">

                        <i class="bi bi-grid"></i>
                        <span>Cartões</span>

                    </a>

                </div>

            </div>

            @if ($viewMode === 'cards')

                <div class="p-3 p-xl-4">
                    @include('users._cards')
                </div>

            @else

                <div class="table-responsive">

                    <table class="table bu-table align-middle mb-0">

                        <thead>
                            <tr>
                                <th scope="col">Utilizador</th>
                                <th scope="col">Enquadramento</th>
                                <th scope="col">Perfil de acesso</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Último acesso</th>
                                <th scope="col" class="text-end">Acções</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse ($users as $user)

                            @php
                                $initials = collect(
                                    preg_split('/\s+/u', trim($user->name))
                                )
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($name) => mb_strtoupper(mb_substr($name, 0, 1)))
                                    ->implode('');
                            @endphp

                            <tr>

                                {{-- Identificação --}}

                                <td>

                                    <div class="bu-identity">

                                        <div class="bu-avatar">

                                            @if ($user->avatar)

                                                <img src="{{ Storage::disk('public')->url($user->avatar) }}"
                                                     alt="">

                                            @else

                                                <span aria-hidden="true">
                                                    {{ $initials }}
                                                </span>

                                            @endif

                                        </div>

                                        <div class="bu-identity-info">

                                            @can('view', $user)
                                                <a href="{{ route('users.show', $user) }}"
                                                   class="bu-name">
                                                    {{ $user->name }}
                                                </a>
                                            @else
                                                <span class="bu-name">
                                                    {{ $user->name }}
                                                </span>
                                            @endcan

                                            <span class="bu-email">
                                                {{ $user->email }}
                                            </span>

                                            @if ($user->id === auth()->id())

                                                <span class="bu-own-account">
                                                    <i class="bi bi-person-circle"></i>
                                                    Minha conta
                                                </span>

                                            @endif

                                        </div>

                                    </div>

                                </td>

                                {{-- Enquadramento profissional --}}

                                <td>

                                    <div class="bu-cell-primary">
                                        {{ $user->department?->name ?? 'Sem departamento' }}
                                    </div>

                                    <div class="bu-cell-secondary">
                                        N.º funcionário:
                                        {{ $user->employee_number ?: '—' }}
                                    </div>

                                </td>

                                {{-- Perfis --}}

                                <td>

                                    <div class="d-flex flex-wrap gap-1">

                                        @forelse ($user->roles as $role)

                                            <span class="bu-role">

                                                <i class="bi bi-shield-check"></i>

                                                {{ $role->display_name ?: $role->name }}

                                            </span>

                                        @empty

                                            <span class="bu-cell-secondary">
                                                Sem perfil atribuído
                                            </span>

                                        @endforelse

                                    </div>

                                </td>

                                {{-- Estado --}}

                                <td>

                                    <span class="bu-status {{ $user->is_active ? 'is-active' : 'is-inactive' }}">

                                        <span class="bu-status-dot"></span>

                                        {{ $user->is_active ? 'Activo' : 'Inactivo' }}

                                    </span>

                                </td>

                                {{-- Último acesso --}}

                                <td class="text-nowrap">

                                    @if ($user->last_login_at)

                                        <div class="bu-cell-primary">
                                            {{ $user->last_login_at->format('d/m/Y') }}
                                        </div>

                                        <div class="bu-cell-secondary">

                                            <i class="bi bi-clock me-1"></i>

                                            {{ $user->last_login_at->format('H:i') }}

                                        </div>

                                    @else

                                        <span class="bu-cell-secondary">
                                            Sem registo
                                        </span>

                                    @endif

                                </td>

                                {{-- Acções protegidas --}}

                                <td>

                                    <div class="bu-actions">

                                        @can('view', $user)

                                            <a href="{{ route('users.show', $user) }}"
                                               class="bu-action"
                                               title="Ver detalhes"
                                               aria-label="Ver detalhes de {{ $user->name }}">

                                                <i class="bi bi-eye"></i>

                                            </a>

                                        @endcan

                                        @can('update', $user)

                                            <a href="{{ route('users.edit', $user) }}"
                                               class="bu-action"
                                               title="Editar utilizador"
                                               aria-label="Editar {{ $user->name }}">

                                                <i class="bi bi-pencil-square"></i>

                                            </a>

                                        @endcan

                                        @if (Route::has('users.roles.edit'))

                                            @can('assignRoles', $user)

                                                <a href="{{ route('users.roles.edit', $user) }}"
                                                   class="bu-action"
                                                   title="Gerir perfis"
                                                   aria-label="Gerir perfis de {{ $user->name }}">

                                                    <i class="bi bi-shield-check"></i>

                                                </a>

                                            @endcan

                                        @endif

                                        @php
                                            $ability = $user->is_active
                                                ? 'deactivate'
                                                : 'activate';

                                            $actionLabel = $user->is_active
                                                ? 'Desactivar'
                                                : 'Activar';

                                            $actionIcon = $user->is_active
                                                ? 'bi-person-dash'
                                                : 'bi-person-check';
                                        @endphp

                                        @if (Route::has('users.' . $ability))

                                            @can($ability, $user)

                                                <form method="POST"
                                                      action="{{ route('users.' . $ability, $user) }}"
                                                      data-confirm
                                                      data-confirm-variant="{{ $user->is_active ? 'warning' : 'success' }}"
                                                      data-confirm-title="{{ $actionLabel }} utilizador"
                                                      data-confirm-message="Confirma esta alteração do estado da conta?"
                                                      data-confirm-record="{{ $user->name }}"
                                                      data-confirm-details="{{ $user->email }}"
                                                      data-confirm-button="Sim, {{ mb_strtolower($actionLabel) }}">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="bu-action {{ $user->is_active ? 'bu-action-warning' : 'bu-action-success' }}"
                                                            title="{{ $actionLabel }} utilizador"
                                                            aria-label="{{ $actionLabel }} {{ $user->name }}">

                                                        <i class="bi {{ $actionIcon }}"></i>

                                                    </button>

                                                </form>

                                            @endcan

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6">

                                    <div class="bu-empty">

                                        <i class="bi bi-person-search"></i>

                                        <h3>Nenhum utilizador encontrado</h3>

                                        <p>Tente alterar os critérios de pesquisa.</p>

                                        <a href="{{ route('users.index', ['view' => $viewMode]) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           data-search-reset>

                                            Limpar filtros

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            @endif

            {{-- Paginação --}}

            <div class="bu-pagination">

                <span>
                    @if ($users->count())
                        A apresentar {{ $users->firstItem() }}–{{ $users->lastItem() }}
                        de {{ $users->total() }} utilizadores
                    @else
                        Nenhum resultado
                    @endif
                </span>

                @if ($users->hasPages())

                    {{ $users->withQueryString()->links('pagination::bootstrap-5') }}

                @endif

            </div>

        </div>

    </section>

</div>

@endsection
