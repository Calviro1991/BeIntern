<section class="social-stories">

            <h2 class="social-section-title">Destaques</h2>

            <div class="social-stories-grid">

                @foreach ($stories as [$label, $photo, $icon, $target])

                    <a href="#{{ $target }}" class="social-story">

                        @if ($image($photo))

                            <img src="{{ $image($photo) }}" alt="">

                        @else

                            <div class="social-story-placeholder">
                                <i class="bi bi-{{ $icon }}"></i>
                            </div>

                        @endif

                        <span>{{ $label }}</span>

                    </a>

                @endforeach

            </div>

            <small class="social-muted">Imagens ilustrativas, quando disponíveis.</small>

        </section>
