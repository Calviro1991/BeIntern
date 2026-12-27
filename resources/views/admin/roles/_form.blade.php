@php
    $isEdit = isset($role) && $role->exists;

    $availableIds = $permissions->flatten(1)
        ->pluck('id')
        ->map(fn ($id) => (int) $id);

    $currentPermissions = collect(
        (array) (
            old('permissions_submitted')
                ? old('permissions', [])
                : ($selectedPermissions ?? [])
        )
    )
        ->filter(fn ($id) => is_numeric($id))
        ->map(fn ($id) => (int) $id)
        ->unique()
        ->intersect($availableIds)
        ->values()
        ->all();

    $totalPermissions = $availableIds->count();

    $selectedModules = $permissions->filter(
        fn ($items) => $items->contains(
            fn ($permission) => in_array(
                (int) $permission->id,
                $currentPermissions,
                true
            )
        )
    )->count();
@endphp

<div class="beintern-role-builder" data-rf-builder>

    <div class="row g-4 align-items-start">

        {{-- Identificação e resumo --}}

        <div class="col-12 col-xl-4">

            <section class="rf-card mb-4">

                <div class="rf-header">

                    <div class="rf-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>

                    <div>
                        <h2>Identificação do perfil</h2>
                        <p>Informações gerais de acesso.</p>
                    </div>

                </div>

                <div class="rf-body">

                    <div class="mb-4">

                        <label for="display_name" class="form-label">

                            Nome do perfil
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="display_name"
                            id="display_name"
                            class="form-control @error('display_name') is-invalid @enderror"
                            value="{{ old('display_name', $role->display_name ?? '') }}"
                            maxlength="150"
                            placeholder="Ex.: Coordenador Provincial"
                            required>

                        @error('display_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label for="name" class="form-label">

                            Identificador técnico
                            <span class="text-danger">*</span>

                        </label>

                        <div class="input-group has-validation">

                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $role->name ?? '') }}"
                                maxlength="100"
                                pattern="[a-z0-9]+(-[a-z0-9]+)*"
                                autocomplete="off"
                                spellcheck="false"
                                autocapitalize="none"
                                placeholder="coordenador-provincial"
                                required>

                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    title="Gerar identificador a partir do nome"
                                    data-rf-generate-slug>

                                <i class="bi bi-magic"></i>

                            </button>

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="form-text">

                            Letras minúsculas, números e hífenes.

                        </div>

                    </div>

                    <div class="mb-4">

                        <label for="description" class="form-label">
                            Descrição
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            maxlength="2000"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Finalidade e responsabilidades deste perfil...">{{ old('description', $role->description ?? '') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Máximo de 2.000 caracteres.
                        </div>

                    </div>

                    <div class="rf-meta">

                        <div>

                            <i class="bi bi-shield"></i>
                            <span>Perfil personalizado</span>

                        </div>

                        <div>

                            <i class="bi bi-globe"></i>
                            <span>Aplicação Web</span>

                        </div>

                    </div>

                </div>

            </section>

            {{-- Resumo da configuração --}}

            <section class="rf-card">

                <div class="rf-header">

                    <div class="rf-icon">
                        <i class="bi bi-pie-chart"></i>
                    </div>

                    <div>
                        <h2>Resumo de acesso</h2>
                    </div>

                </div>

                <div class="rf-body">

                    <div class="rf-metrics">

                        <div class="rf-metric rf-metric-selected">

                            <strong data-rf-selected aria-live="polite">
                                {{ count($currentPermissions) }}
                            </strong>

                            <span>Seleccionadas</span>

                        </div>

                        <div class="rf-metric">

                            <strong>{{ $totalPermissions }}</strong>

                            <span>Disponíveis</span>

                        </div>

                    </div>

                    <progress
                        class="rf-progress mt-3"
                        max="{{ max($totalPermissions, 1) }}"
                        value="{{ count($currentPermissions) }}"
                        aria-label="Permissões seleccionadas"
                        data-rf-progress>
                    </progress>

                    <div class="rf-summary-text mt-2">

                        <strong data-rf-modules-selected>
                            {{ $selectedModules }}
                        </strong>

                        de {{ $permissions->count() }} módulos seleccionados

                    </div>

                    <div class="rf-security-note mt-4">

                        <i class="bi bi-shield-check"></i>

                        <p>

                            @if ($isEdit)
                                As alterações terão impacto nos utilizadores
                                associados a este perfil.
                            @else
                                Atribua apenas os privilégios necessários
                                às responsabilidades do perfil.
                            @endif

                        </p>

                    </div>

                    <div class="alert alert-warning mt-3 mb-0 small"
                         data-rf-dependency-warning
                         role="status"
                         hidden>
                    </div>

                </div>

            </section>

        </div>

        {{-- Configuração das permissões --}}

        <div class="col-12 col-xl-8">

            @include('roles._permissions', [
                'permissions' => $permissions,
                'currentPermissions' => $currentPermissions,
            ])

        </div>

    </div>

    {{-- Acções --}}

    <div class="rf-actions mt-4">

        <small class="text-body-secondary">

            <span class="text-danger">*</span>
            Campos de preenchimento obrigatório.

        </small>

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('roles.index') }}"
               class="btn btn-outline-secondary">

                <i class="bi bi-x-lg me-1"></i>
                Cancelar

            </a>

            <button type="submit" class="btn beintern-btn-primary">

                <i class="bi bi-shield-check me-2"></i>

                {{ $isEdit ? 'Guardar alterações' : 'Registar perfil' }}

            </button>

        </div>

    </div>

</div>
