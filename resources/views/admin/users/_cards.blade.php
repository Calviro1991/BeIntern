<div class="p-3">

    <div class="row g-3">

        @forelse ($users as $user)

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
            @endphp

            <div class="col-12 col-md-6 col-xxl-4">

                <div class="card beintern-card beintern-user-card h-100">

                    {{-- Identificação do utilizador --}}

                    @include('users._card-content')

{{-- Acções --}}

                    <div class="card-footer bg-transparent">

                        <div class="d-flex flex-wrap justify-content-end gap-2">

                            @can('view', $user)

                                <a href="{{ route('users.show', $user) }}"
                                   class="btn btn-sm btn-outline-primary beintern-user-card-view"
                                   title="Visualizar"
                                   aria-label="Visualizar {{ $user->name }}">

                                    <i class="bi bi-eye me-1"></i> Ver detalhes

                                </a>

                            @endcan

                            @can('update', $user)

                                <a href="{{ route('users.edit', $user) }}"
                                   class="btn btn-sm btn-outline-secondary"
                                   title="Editar"
                                   aria-label="Editar {{ $user->name }}">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                            @endcan

                            @if (Route::has('users.roles.edit'))

                                @can('assignRoles', $user)

                                    <a href="{{ route('users.roles.edit', $user) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Gerir perfis"
                                       aria-label="Gerir perfis de {{ $user->name }}">

                                        <i class="bi bi-person-gear"></i>

                                    </a>

                                @endcan

                            @endif

                            @if (Route::has('users.deactivate'))

                                @can('deactivate', $user)

                                    <form method="POST"
                                          action="{{ route('users.deactivate', $user) }}"
                                          data-confirm
                                          data-confirm-variant="warning"
                                          data-confirm-title="Desactivar utilizador"
                                          data-confirm-message="Confirma a desactivação deste utilizador?"
                                          data-confirm-record="{{ $user->name }}"
                                          data-confirm-button="Sim, desactivar">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-warning"
                                                title="Desactivar"
                                                aria-label="Desactivar {{ $user->name }}">

                                            <i class="bi bi-person-dash"></i>

                                        </button>

                                    </form>

                                @endcan

                            @endif

                            @if (Route::has('users.activate'))

                                @can('activate', $user)

                                    <form method="POST"
                                          action="{{ route('users.activate', $user) }}"
                                          data-confirm
                                          data-confirm-variant="success"
                                          data-confirm-title="Activar utilizador"
                                          data-confirm-message="Confirma a activação deste utilizador?"
                                          data-confirm-record="{{ $user->name }}"
                                          data-confirm-button="Sim, activar">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-success"
                                                title="Activar"
                                                aria-label="Activar {{ $user->name }}">

                                            <i class="bi bi-person-check"></i>

                                        </button>

                                    </form>

                                @endcan

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="beintern-empty-state">

                    <i class="bi bi-people"></i>

                    <h3>Nenhum utilizador encontrado</h3>

                    <p>Não existem resultados para os filtros seleccionados.</p>

                    <a href="{{ route('users.index', ['view' => 'cards']) }}"
                       class="btn btn-outline-secondary btn-sm"
                       data-search-reset>

                        Limpar filtros

                    </a>

                </div>

            </div>

        @endforelse

    </div>

</div>
