@php
    $moduleCatalog = config('beintern_access.modules', []);
@endphp

<section class="rf-card">

    <div class="rf-header">

        <div class="rf-icon">
            <i class="bi bi-key"></i>
        </div>

        <div>

            <h2>Configurar permissões</h2>

            <p>{{ $permissions->count() }} módulos disponíveis</p>

        </div>

    </div>

    <div class="rf-body">

        <input type="hidden" name="permissions_submitted" value="1">

        {{-- Pesquisa --}}

        <div class="input-group mb-3">

            <span class="input-group-text">

                <i class="bi bi-search"></i>

            </span>

            <input
                type="search"
                class="form-control"
                placeholder="Pesquisar módulo, permissão ou identificador..."
                aria-label="Pesquisar permissões"
                autocomplete="off"
                data-rf-search>

        </div>

        {{-- Ferramentas --}}

        <div class="rf-filter-toolbar mb-3">

            <label class="form-check mb-0">

                <input type="checkbox"
                       class="form-check-input"
                       data-rf-selected-only>

                <span class="form-check-label">
                    Apenas seleccionadas
                </span>

            </label>

            <div class="d-flex gap-2">

                <button type="button"
                        class="btn btn-sm btn-outline-secondary"
                        data-rf-expand>

                    <i class="bi bi-arrows-expand"></i>

                    Expandir

                </button>

                <button type="button"
                        class="btn btn-sm btn-outline-secondary"
                        data-rf-collapse>

                    <i class="bi bi-arrows-collapse"></i>

                    Recolher

                </button>

            </div>

        </div>

        <div class="rf-filter-hint mb-3" data-rf-filter-hint hidden>

            <i class="bi bi-info-circle me-1"></i>

            Limpe os filtros para utilizar a selecção colectiva por módulo.

        </div>

        {{-- Erros de validação --}}

        @if ($errors->has('permissions') || $errors->has('permissions.*'))

            <div class="alert alert-danger">

                @foreach ($errors->get('permissions') as $message)
                    <div>{{ $message }}</div>
                @endforeach

                @foreach ($errors->get('permissions.*') as $messages)
                    @foreach ($messages as $message)
                        <div>{{ $message }}</div>
                    @endforeach
                @endforeach

            </div>

        @endif

        {{-- Módulos recolhíveis --}}

        <div class="rf-modules">

            @foreach ($permissions as $module => $items)

                @php
                    $metadata = $moduleCatalog[$module] ?? [];

                    $moduleLabel = $metadata['label']
                        ?? \Illuminate\Support\Str::headline($module ?: 'Outros');

                    $moduleIcon = $metadata['icon'] ?? 'bi-grid';

                    $moduleSelected = $items->filter(
                        fn ($permission) => in_array(
                            (int) $permission->id,
                            $currentPermissions,
                            true
                        )
                    )->count();
                @endphp

                <details
                    class="rf-module"
                    data-rf-module
                    data-module-label="{{ $moduleLabel }} {{ $module }}"
                    @if ($loop->first || $moduleSelected > 0) open @endif>

                    <summary class="rf-module-header">

                        <div class="rf-module-icon">
                            <i class="bi {{ $moduleIcon }}"></i>
                        </div>

                        <span class="rf-module-name">
                            {{ $moduleLabel }}
                        </span>

                        <span class="rf-module-count"
                              data-rf-module-count>

                            {{ $moduleSelected }} / {{ $items->count() }}

                        </span>

                        <i class="bi bi-chevron-down rf-module-chevron"></i>

                    </summary>

                    <div class="rf-module-body">

                        {{-- Selecção colectiva do módulo --}}

                        <label class="rf-module-select">

                            <input
                                type="checkbox"
                                class="form-check-input"
                                data-rf-module-toggle
                                @checked($moduleSelected > 0 && $moduleSelected === $items->count())>

                            <span>Seleccionar todas neste módulo</span>

                        </label>

                        {{-- Permissões individuais --}}

                        @foreach ($items as $permission)

                            <label class="rf-permission" data-rf-permission>

                                <input
                                    type="checkbox"
                                    name="permissions[]"
                                    value="{{ $permission->id }}"
                                    class="form-check-input"
                                    data-rf-checkbox
                                    data-permission-name="{{ $permission->name }}"
                                    @checked(in_array((int) $permission->id, $currentPermissions, true))>

                                <span class="rf-permission-info">

                                    <strong>

                                        {{ $permission->display_name ?: $permission->name }}

                                    </strong>

                                    <code>{{ $permission->name }}</code>

                                    @if (
                                        filled($permission->description)
                                        && trim($permission->description) !== trim(
                                            $permission->display_name ?: $permission->name
                                        )
                                    )

                                        <small>{{ $permission->description }}</small>

                                    @endif

                                </span>

                            </label>

                        @endforeach

                    </div>

                </details>

            @endforeach

        </div>

        {{-- Pesquisa sem resultados --}}

        <div class="rf-empty"
             data-rf-empty
             @if ($permissions->isNotEmpty()) hidden @endif>

            <i class="bi bi-search"></i>

            <h3>Nenhuma permissão encontrada</h3>

            <p>Experimente outro termo ou altere os filtros.</p>

        </div>

        <div class="rf-dependencies mt-4">

            <i class="bi bi-info-circle"></i>

            <div>

                <strong>Dependências de acesso</strong>

                <p>

                    As operações de gestão de utilizadores exigem
                    <code>users.view</code>. A gestão de perfis exige
                    <code>roles.view</code> e o cumprimento das
                    restrições administrativas existentes.

                </p>

            </div>

        </div>

    </div>

</section>
