<section class="lp-hero lp-container" id="top">
    <div class="lp-hero__text">
        <span class="lp-eyebrow">We Are Stefaners</span>
        <h1>Ruang aman untuk <em>bertumbuh</em> bersama dalam Tuhan.</h1>
        <p class="lp-lead">
            Siapa pun kamu dan apa pun ceritamu, ada tempat untukmu di sini. Tidak perlu daftar, langsung datang
            saja. Mari berdoa, mendengarkan Firman, dan saling menguatkan setiap Kamis malam.
        </p>
        <div class="lp-actions">
            <a class="lp-btn lp-btn--primary" href="#jadwal">Datang Kamis ini</a>
            <a class="lp-btn lp-btn--outline" href="{{ route('attendance.show') }}">Isi kehadiran</a>
        </div>
    </div>

    <div class="lp-hero__media">
        <span class="lp-hero__shape" aria-hidden="true"></span>
        <picture>
            <source srcset="{{ asset('images/hero.webp') }}" type="image/webp">
            <img src="{{ asset('images/hero.jpg') }}" alt="Umat PD Stefanus berfoto bersama di kapel"
                width="1600" height="1067" fetchpriority="high">
        </picture>
    </div>
</section>
