<header class="lp-header">
    <div class="lp-container lp-header__inner">
        <a class="lp-brand" href="{{ route('index') }}">
            <img src="{{ asset('images/logo pd.png') }}" alt="Logo PD Stefanus" width="46" height="46">
            <span>PD Stefanus</span>
        </a>

        <input class="lp-nav-toggle" id="lp-nav-toggle" type="checkbox" aria-hidden="true" tabindex="-1">

        <nav class="lp-nav" aria-label="Menu utama">
            <a href="#jadwal">Jadwal</a>
            <a href="#tema">Tema PD</a>
            <a href="#kegiatan">Kegiatan</a>

            @guest
                <a href="{{ route('register.show') }}">Daftar umat</a>
                <a href="{{ route('login.show') }}">Login</a>
                <a class="lp-btn lp-btn--primary lp-btn--sm" href="{{ route('attendance.show') }}">Isi kehadiran</a>
            @endguest

            @auth
                @if (auth()->user()->isTeam())
                    <a href="{{ route('users.show') }}">Umat</a>
                    <a href="{{ route('attendance.index') }}">Kehadiran</a>
                    <a href="{{ route('temapd.show') }}">Tema PD (admin)</a>
                    <a href="{{ route('events.show') }}">Kegiatan PD (admin)</a>
                    <a href="{{ route('aba.show') }}">ABA</a>
                    <a href="{{ route('team-events.show') }}">Absensi PD</a>
                    <a href="{{ route('users.changepassword') }}">Password</a>
                @endif
                @if (auth()->user()->isMember())
                    <a href="{{ route('users.selfedit') }}">Update data</a>
                @endif
                <a href="{{ route('notification.index') }}">
                    Notifikasi
                    @if (auth()->user()->hasNotification())
                        <span class="lp-dot" aria-label="ada notifikasi baru"></span>
                    @endif
                </a>
                <a class="lp-btn lp-btn--outline lp-btn--sm" href="{{ route('logout.perform') }}">Logout</a>
            @endauth
        </nav>

        <label class="lp-nav-button" for="lp-nav-toggle" aria-label="Buka menu">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16"></path>
            </svg>
        </label>
    </div>
</header>
