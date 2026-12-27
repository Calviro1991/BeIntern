<header class="social-navbar">

    <div class="social-navbar-inner">

        <a href="{{ route('home') }}" class="social-brand">
            <span class="social-logo">
                <i class="bi bi-mortarboard-fill"></i>
            </span>
            Be<span>Intern</span>
        </a>

        <div class="social-search">
            <i class="bi bi-search"></i>
            <input type="search"
                   id="socialSearch"
                   placeholder="Pesquisar no BeIntern"
                   aria-label="Pesquisar no portal">
        </div>

        <nav class="social-navigation">

            <a href="#feed" class="active">
                <i class="bi bi-house-door"></i>
                Início
            </a>

            <a href="#actividades">
                <i class="bi bi-people"></i>
                Comunidade
            </a>

            <a href="#agenda">
                <i class="bi bi-calendar-event"></i>
                Eventos
            </a>

        </nav>

        <div class="social-navbar-actions">

            <button type="button"
                    class="social-theme"
                    data-theme-toggle
                    aria-label="Alternar tema">
                <i class="bi bi-moon-stars" data-theme-icon></i>
            </button>

            <a href="{{ $accessUrl }}" class="social-button">
                {{ $accessLabel }}
            </a>

        </div>

    </div>

</header>
