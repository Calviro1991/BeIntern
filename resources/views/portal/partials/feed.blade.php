<main class="social-feed" id="feed">
<div class="community-mobile-online">
@include('portal._community-online')
</div>


        @include('portal.partials.stories')

        {{-- ACESSO À COMUNIDADE --}}

        <section class="social-card social-composer">

            <div class="social-composer-top">

                <span class="social-avatar">
                    <i class="bi bi-person-fill"></i>
                </span>

                <a href="{{ $accessUrl }}" class="social-composer-input">
                    {{ auth()->check()
                        ? 'Aceda ao seu espaço'
                        : 'Já faz parte do programa?' }}
                </a>

                <a href="{{ $accessUrl }}" class="social-login-link">
                    {{ $accessLabel }}
                </a>

            </div>

            <div class="social-composer-actions">

                <a href="#actividades">
                    <i class="bi bi-camera"></i>
                    Actividades
                </a>

                <a href="#galeria">
                    <i class="bi bi-images"></i>
                    Galeria
                </a>

                <a href="#oportunidades">
                    <i class="bi bi-briefcase"></i>
                    Vagas
                </a>

            </div>

        </section>

        {{-- PUBLICAÇÕES --}}

        <div id="actividades"></div>

        <p id="socialSearchStatus" role="status" class="social-muted" hidden></p>

        @forelse ($publications as $publication)

            <article class="social-card social-post"
                     id="publicacao-{{ $loop->iteration }}"
                     data-social-record>

                <div class="social-post-header">

                    <span class="social-avatar">BI</span>

                    <div>
                        <strong>BeIntern · FAS-IDL</strong>
                        <small>{{ data_get($publication, 'published_on') }}</small>
                    </div>

                </div>

                <div class="social-post-content">

                    <h3>{{ data_get($publication, 'title') }}</h3>

                    <p>{{ data_get($publication, 'summary') }}</p>

                </div>

                @if (data_get($publication, 'image_url'))

                    <img class="social-post-image"
                         src="{{ data_get($publication, 'image_url') }}"
                         alt="{{ data_get($publication, 'image_alt', '') }}">

                @endif

                @if (data_get($publication, 'body'))

                    <details class="social-post-content">
                        <summary>Ler publicação</summary>
                        <p>{{ data_get($publication, 'body') }}</p>
                    </details>

                @endif

                <div class="social-post-actions">

                    <button type="button" disabled title="Funcionalidade em preparação">
                        <i class="bi bi-hand-thumbs-up"></i> Gostar
                    </button>

                    <button type="button" disabled title="Funcionalidade em preparação">
                        <i class="bi bi-chat"></i> Comentar
                    </button>

                    <button type="button"
                            data-share="publicacao-{{ $loop->iteration }}">
                        <i class="bi bi-share"></i> Partilhar
                    </button>

                </div>

            </article>

        @empty

            <p class="social-muted">
                As actividades autorizadas serão publicadas neste feed.
            </p>

        @endforelse

        {{-- APRESENTAÇÃO DO PROGRAMA --}}

        <article class="social-card social-post" id="programa" data-social-record>

            <div class="social-post-header">

                <span class="social-avatar">BI</span>

                <div>
                    <strong>BeIntern · FAS-IDL</strong>
                    <small>Apresentação do programa</small>
                </div>

            </div>

            <div class="social-post-content">

                <h3>O conhecimento ao serviço das comunidades.</h3>

                <p>
                    O Programa de Estágios Comunitários aproxima a
                    formação académica da experiência profissional
                    e do desenvolvimento local.
                </p>

            </div>

            @if ($image('estagios'))

                <img src="{{ $image('estagios') }}"
                     class="social-post-image"
                     alt="Imagem ilustrativa de estudantes em contexto comunitário">

                <small class="social-image-note">Imagem ilustrativa</small>

            @endif

            <div class="social-post-actions">

                <button type="button" disabled title="Funcionalidade em preparação">
                    <i class="bi bi-hand-thumbs-up"></i> Gostar
                </button>

                <button type="button" disabled title="Funcionalidade em preparação">
                    <i class="bi bi-chat"></i> Comentar
                </button>

                <button type="button" data-share="programa">
                    <i class="bi bi-share"></i> Partilhar
                </button>

            </div>

        </article>

        {{-- OPORTUNIDADES --}}

        <section class="social-card social-content-section" id="oportunidades">

            <h2><i class="bi bi-briefcase"></i> Oportunidades</h2>

            @forelse ($opportunities as $opportunity)

                <div class="social-list-item" data-social-record>
                    <strong>{{ data_get($opportunity, 'title') }}</strong>
                    <p>{{ data_get($opportunity, 'summary') }}</p>

                    @if (data_get($opportunity, 'how_to_apply'))
                        <details>
                            <summary>Como candidatar-se</summary>
                            <p>{{ data_get($opportunity, 'how_to_apply') }}</p>
                        </details>
                    @endif
                </div>

            @empty

                <p>Não existem vagas publicadas neste momento.</p>

            @endforelse

        </section>

        {{-- INSTITUIÇÕES PARCEIRAS --}}

        <section class="social-card social-content-section" id="convenios">

            <h2><i class="bi bi-bank"></i> Instituições parceiras</h2>

            @forelse ($partners as $partner)

                <div class="social-list-item" data-social-record>
                    <strong>{{ data_get($partner, 'name') }}</strong>
                    <p>{{ data_get($partner, 'type') }}</p>
                    <small>{{ data_get($partner, 'province') }}</small>
                </div>

            @empty

                <p>Os convénios autorizados serão apresentados nesta secção.</p>

            @endforelse

        </section>

        {{-- EVENTOS --}}

        <section class="social-card social-content-section" id="agenda">

            <h2><i class="bi bi-calendar-event"></i> Eventos e formação</h2>

            @forelse (collect($publications)->filter(fn ($item) =>
                in_array(data_get($item, 'type'), ['event', 'training'], true)
            ) as $event)

                <div class="social-list-item" data-social-record>
                    <strong>{{ data_get($event, 'title') }}</strong>
                    <p>{{ data_get($event, 'summary') }}</p>
                </div>

            @empty

                <p>Não existem eventos publicados neste momento.</p>

            @endforelse

        </section>

        {{-- GALERIA --}}

        <section class="social-card social-content-section" id="galeria">

            <h2><i class="bi bi-images"></i> Galeria</h2>

            <div class="social-gallery">

                @foreach (['actividades', 'aprendizagem', 'estagios'] as $photo)

                    @if ($image($photo))

                        <a href="{{ $image($photo) }}" target="_blank" rel="noopener">
                            <img src="{{ $image($photo) }}" alt="Imagem ilustrativa">
                        </a>

                    @endif

                @endforeach

            </div>

            <p>As fotografias oficiais serão divulgadas após autorização.</p>

        </section>

        {{-- PERGUNTAS --}}

        <section class="social-card social-content-section" id="faq">

            <h2><i class="bi bi-question-circle"></i> Perguntas frequentes</h2>

            <details data-social-record>
                <summary>Quem pode participar?</summary>
                <p>Estudantes enquadrados nos requisitos e processos de selecção do programa.</p>
            </details>

            <details data-social-record>
                <summary>Como posso candidatar-me?</summary>
                <p>Consulte as oportunidades de estágio publicadas.</p>
            </details>

            <details data-social-record>
                <summary>Como obtenho uma conta?</summary>
                <p>As contas são atribuídas institucionalmente.</p>
            </details>

        </section>

    </main>
