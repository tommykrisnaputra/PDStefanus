@if ($events->isNotEmpty())
    <section class="lp-section lp-container" id="kegiatan">
        <h2 class="lp-h2">Kegiatan PD</h2>
        <div class="lp-grid lp-grid--events">
            @foreach ($events as $event)
                <article class="lp-event">
                    @if (!empty($event->media))
                        <img src="{{ $event->media }}" alt="{{ $event->title }}" loading="lazy">
                    @else
                        <div class="lp-event__placeholder" aria-hidden="true">
                            <img src="{{ asset('images/logo pd.png') }}" alt="" width="72" height="72" loading="lazy">
                        </div>
                    @endif
                    <h3>{{ $event->title }}</h3>
                    @if (!empty($event->description))
                        <p>{!! nl2br(e($event->description)) !!}</p>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
