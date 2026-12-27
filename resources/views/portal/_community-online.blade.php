<section class="social-card community-online">

    <div class="community-online-header">

        <div class="community-online-icon">
            <i class="bi bi-people-fill"></i>
        </div>

        <div>
            <span class="community-online-label">
                Utilizadores online
            </span>

            <div class="community-online-value">

                <span data-community-online
                      data-online-url="{{ route('portal.community.online') }}"
                      aria-live="polite">
                    —
                </span>

                <span class="community-presence-dot"></span>

            </div>
        </div>

    </div>

    <div class="community-online-footer">
        <i class="bi bi-clock"></i>
        Actividade nos últimos 2 minutos
    </div>

    @guest
        <a href="{{ route('login') }}"
           class="community-login-button">
            <i class="bi bi-box-arrow-in-right"></i>
            Entrar na comunidade
        </a>
    @endguest

</section>
