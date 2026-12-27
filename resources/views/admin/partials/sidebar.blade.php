@php
    $user = auth()->user();

    $initials = collect(preg_split('/\s+/u', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($name) => mb_strtoupper(mb_substr($name, 0, 1)))
        ->implode('');

    $roles = method_exists($user, 'getRoleNames')
        ? $user->getRoleNames()->implode(', ')
        : '';
@endphp

<aside class="beintern-sidebar" id="beintern-sidebar">

    {{-- Fechar menu móvel --}}

    <button type="button"
            class="beintern-sidebar-close"
            id="beintern-sidebar-close"
            aria-label="Fechar menu de navegação">

        <i class="bi bi-x-lg" aria-hidden="true"></i>

    </button>

    {{-- Perfil do utilizador --}}

    <div class="beintern-sidebar-profile">

        <div class="beintern-sidebar-avatar">
            {{ $initials }}
        </div>

        <div class="beintern-sidebar-user-name">
            {{ $user->name }}
        </div>

        <div class="beintern-sidebar-user-role">
            {{ $roles ?: 'Perfil por configurar' }}
        </div>

    </div>

    <div class="beintern-sidebar-divider"></div>

    {{-- Navegação principal --}}

    <nav class="beintern-sidebar-navigation"
         aria-label="Menu principal">

        @foreach (config('navigation', []) as $group => $items)

            <div class="beintern-sidebar-group">

                <div class="beintern-sidebar-group-title">
                    {{ $group }}
                </div>

                <ul class="beintern-sidebar-menu">

                    @foreach ($items as [$label, $icon, $route, $permission])

                        @php
                            $available = Route::has($route);

                            $allowed = ! $permission
                                || $user->can($permission);

                            $pattern = str_contains($route, '.')
                                ? \Illuminate\Support\Str::beforeLast($route, '.') . '.*'
                                : $route;

                            $active = request()->routeIs($pattern);
                        @endphp

                        @if ($available && $allowed)

                            <li class="beintern-sidebar-menu-item">

                                <a href="{{ route($route) }}"
                                   @class([
                                       'beintern-sidebar-link',
                                       'active' => $active
                                   ])
                                   @if ($active)
                                       aria-current="page"
                                   @endif>

                                    <i class="bi {{ $icon }}"
                                       aria-hidden="true"></i>

                                    <span>{{ $label }}</span>

                                </a>

                            </li>

                        @elseif (! $available)

                            <li class="beintern-sidebar-menu-item">

                                <span class="beintern-sidebar-link disabled"
                                      aria-disabled="true"
                                      title="Módulo ainda não implementado">

                                    <i class="bi {{ $icon }}"
                                       aria-hidden="true"></i>

                                    <span>{{ $label }}</span>

                                </span>

                            </li>

                        @endif

                    @endforeach

                </ul>

            </div>

        @endforeach

    </nav>

</aside>
