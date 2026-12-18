<footer class="lp-footer">
    <div class="lp-container lp-footer__inner">
        <div class="lp-footer__brand">
            <span class="lp-footer__logo">
                <img src="{{ asset('images/logo pd.png') }}" alt="Logo PD Stefanus" width="40" height="40" loading="lazy">
            </span>
            <div>
                <strong>PD OMPKK St. Stefanus</strong>
                <span>Aula St. Kristoforus, Grogol</span>
            </div>
        </div>
        <nav class="lp-footer__links" aria-label="Tautan footer">
            <a href="{{ route('register.show') }}">Pendaftaran</a>
            <a href="{{ route('attendance.show') }}">Kehadiran</a>
            <a href="{{ $instagramUrl }}" target="_blank" rel="noopener">Instagram</a>
            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener">Lokasi</a>
        </nav>
    </div>
</footer>
