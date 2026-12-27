<aside class="social-right">
@include('portal._community-online')


        <div class="social-card social-right-card">

            <a href="#oportunidades" class="social-right-item">

                <i class="bi bi-briefcase"></i>

                <div>
                    <h3>Oportunidades</h3>
                    <p>Consultar vagas de estágio</p>
                </div>

                <i class="bi bi-chevron-right"></i>

            </a>

            <a href="#convenios" class="social-right-item">

                <i class="bi bi-bank"></i>

                <div>
                    <h3>Instituições parceiras</h3>
                    <p>Ver convénios autorizados</p>
                </div>

                <i class="bi bi-chevron-right"></i>

            </a>

            <a href="#agenda" class="social-right-item">

                <i class="bi bi-calendar-event"></i>

                <div>
                    <h3>Eventos e formação</h3>
                    <p>Acompanhe as novidades</p>
                </div>

                <i class="bi bi-chevron-right"></i>

            </a>

        </div>

        <div class="social-card social-join">

            <h3>
                <i class="bi bi-people"></i>
                Faça parte da comunidade
            </h3>

            <p>
                Aceda a oportunidades, formação e experiências
                através da sua conta BeIntern.
            </p>

            <a href="{{ $accessUrl }}" class="social-button">
                {{ auth()->check() ? 'Abrir painel' : 'Iniciar sessão' }}
            </a>

        </div>

    </aside>
