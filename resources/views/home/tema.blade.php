@if ($featuredTema)
    @php
        $temaDate = \Carbon\Carbon::parse($featuredTema->date)->locale('id');
        $isUpcoming = $temaDate->copy()->startOfDay()->gte(\Carbon\Carbon::today());
    @endphp
    <section class="lp-section lp-container" id="tema">
        <div class="lp-tema">
            @if (!empty($featuredTema->media))
                <img class="lp-tema__poster" src="{{ $featuredTema->media }}" alt="Poster tema {{ $featuredTema->title }}"
                    loading="lazy">
            @endif

            <div class="lp-tema__body">
                <span class="lp-tema__eyebrow">
                    {{ $isUpcoming ? 'Tema berikutnya' : 'Tema terakhir' }} · {{ $temaDate->translatedFormat('l, j F Y') }}
                </span>
                <h2 class="lp-h2">{{ $featuredTema->title }}</h2>
                @if (!empty($featuredTema->description))
                    <p>{!! nl2br(e($featuredTema->description)) !!}</p>
                @endif

                @if (!empty($featuredTema->links))
                    <div class="lp-actions">
                        <a class="lp-btn lp-btn--light" href="{{ $featuredTema->links }}" target="_blank"
                            rel="noopener">Lihat detail</a>
                    </div>
                @endif

                @if ($upcomingTema->isNotEmpty())
                    <div class="lp-tema__next">
                        <h3>Tema minggu-minggu berikutnya</h3>
                        <ul>
                            @foreach ($upcomingTema as $tema)
                                <li>
                                    <span>{{ \Carbon\Carbon::parse($tema->date)->locale('id')->translatedFormat('j M') }}</span>
                                    @if (!empty($tema->links))
                                        <a href="{{ $tema->links }}" target="_blank" rel="noopener">{{ $tema->title }}</a>
                                    @else
                                        {{ $tema->title }}
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
