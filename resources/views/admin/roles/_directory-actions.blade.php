<div class="rd-actions">

    @can('view', $role)

        <a href="{{ route('roles.show', $role) }}"
           class="rd-details-link">

            <i class="bi bi-eye"></i>

            Ver detalhes

            <i class="bi bi-arrow-up-right ms-1"></i>

        </a>

    @endcan

    @unless ($role->isSystemRole())

        @can('update', $role)

            @can('assignPermissions', $role)

                <a href="{{ route('roles.edit', $role) }}"
                   class="rd-action-button"
                   aria-label="Editar {{ $role->display_name }}"
                   title="Editar perfil">

                    <i class="bi bi-pencil-square"></i>

                </a>

            @endcan

        @endcan

        @can('delete', $role)

            <form method="POST"
                  action="{{ route('roles.destroy', $role) }}"
                  data-confirm
                  data-confirm-variant="danger"
                  data-confirm-title="Eliminar perfil"
                  data-confirm-message="Confirma a eliminação deste perfil?"
                  data-confirm-record="{{ $role->display_name }}"
                  data-confirm-warning="Esta operação não pode ser revertida."
                  data-confirm-button="Sim, eliminar">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="rd-action-button rd-danger"
                        aria-label="Eliminar {{ $role->display_name }}"
                        title="Eliminar perfil">

                    <i class="bi bi-trash"></i>

                </button>

            </form>

        @endcan

    @endunless

</div>
