<div class="card-body beintern-user-card-body">

    {{-- Identificação do utilizador --}}

    <div class="beintern-user-card-heading">

        <div class="beintern-user-card-avatar">

            @if ($user->avatar)

                <img src="{{ Storage::disk('public')->url($user->avatar) }}"
                     alt="">

            @else

                <span aria-hidden="true">
                    {{ $initials }}
                </span>

            @endif

        </div>

        <div class="beintern-user-card-identity">

            @can('view', $user)

                <a href="{{ route('users.show', $user) }}"
                   class="beintern-user-card-name">

                    {{ $user->name }}

                </a>

            @else

                <span class="beintern-user-card-name">
                    {{ $user->name }}
                </span>

            @endcan

            <div class="beintern-user-card-email">
                {{ $user->email }}
            </div>

            @if ($user->job_title)

                <div class="beintern-user-card-position">
                    {{ $user->job_title }}
                </div>

            @endif

            @if ($user->id === auth()->id())

                <span class="beintern-user-own-account">

                    <i class="bi bi-person-check me-1"></i>

                    Minha conta

                </span>

            @endif

        </div>

        {{-- Estado --}}

        <span @class([
            'beintern-user-status',
            'beintern-user-status-active' => $user->is_active,
            'beintern-user-status-inactive' => !$user->is_active,
        ])>

            <span class="beintern-user-status-dot"></span>

            {{ $user->is_active ? 'Activo' : 'Inactivo' }}

        </span>

    </div>

    {{-- Perfis de acesso --}}

    <div class="beintern-user-card-role">

        <div class="beintern-user-role-icon">
            <i class="bi bi-shield-check" aria-hidden="true"></i>
        </div>

        <div class="flex-grow-1">

            <div class="beintern-user-detail-label">
                Perfil de acesso
            </div>

            <div class="beintern-user-role-list">

                @forelse ($user->roles as $role)

                    <span class="beintern-user-role-name">

                        {{ $role->display_name ?: $role->name }}

                    </span>

                @empty

                    <span class="text-body-secondary">
                        Sem perfil atribuído
                    </span>

                @endforelse

            </div>

        </div>

    </div>

    {{-- Informações institucionais --}}

    <div class="row g-3 beintern-user-card-information">

        <div class="col-6">

            <div class="beintern-user-detail-label">

                <i class="bi bi-building me-1"></i>

                Departamento

            </div>

            <div class="beintern-user-detail-value">

                {{ $user->department?->name ?? 'Não atribuído' }}

            </div>

        </div>

        <div class="col-6">

            <div class="beintern-user-detail-label">

                <i class="bi bi-person-vcard me-1"></i>

                N.º funcionário

            </div>

            <div class="beintern-user-detail-value">

                {{ $user->employee_number ?: '—' }}

            </div>

        </div>

    </div>

    {{-- Último acesso --}}

    <div class="beintern-user-last-access">

        <div class="beintern-user-last-access-icon">
            <i class="bi bi-clock-history" aria-hidden="true"></i>
        </div>

        <div>

            <div class="beintern-user-detail-label">
                Último acesso
            </div>

            <div class="beintern-user-detail-value">

                {{ $user->last_login_at?->format('d/m/Y \à\s H:i') ?? 'Sem registo' }}

            </div>

        </div>

    </div>

</div>
