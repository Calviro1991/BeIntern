<aside class="social-sidebar">

        <div class="social-card social-welcome">

            <span class="social-logo">
                <i class="bi bi-mortarboard-fill"></i>
            </span>

            <h2>Bem-vindo ao BeIntern</h2>

            <p>Programa de Estágios Comunitários</p>

        </div>

        <nav class="social-menu">

            @foreach ($navigation as [$label, $icon, $target])

                <a href="#{{ $target }}"
                   @class(['active' => $loop->first])>

                    <i class="bi bi-{{ $icon }}"></i>

                    <span>{{ $label }}</span>

                </a>

            @endforeach

        </nav>

        @include('portal.partials.footer')

    </aside>
