<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#10372c">
    <title>Welcome · Barangay Tambongan</title>
    <style>
        :root { color-scheme:dark;--pine:#10372c;--gold:#e6bb62; }
        * { box-sizing:border-box; }
        html,body { width:100%;min-height:100%;margin:0; }
        body { min-height:100vh;min-height:100svh;background:#10251d;color:#fff;font:16px/1.6 Inter,"Segoe UI",system-ui,sans-serif; }
        .welcome { position:relative;display:grid;min-height:100vh;min-height:100svh;place-items:center;overflow:hidden;isolation:isolate;padding:2rem; }
        .welcome-slides,.welcome-slide,.welcome-slide img,.welcome-shade { position:absolute;inset:0;width:100%;height:100%; }
        .welcome-slide { opacity:0;transition:opacity 1s ease; }
        .welcome-slide.is-active { opacity:1; }
        .welcome-slide img { display:block;object-fit:cover;object-position:center;animation:slow-zoom 12s ease-in-out both; }
        .welcome-shade { z-index:1;background:linear-gradient(90deg,#071a14d9 0%,#0c2c20b8 48%,#0c2c2070 100%),linear-gradient(0deg,#071a1470,transparent 60%); }
        .welcome-content { position:relative;z-index:2;width:min(100%,980px);padding:clamp(1rem,5vw,3.5rem) 0; }
        .welcome-kicker { display:flex;align-items:center;gap:.7rem;margin:0 0 1.25rem;color:#f2d286;font-size:.8rem;font-weight:800;letter-spacing:.16em;text-transform:uppercase; }
        .welcome-kicker::before { width:34px;height:2px;background:var(--gold);content:""; }
        h1 { max-width:900px;margin:0;color:#fff;font-size:clamp(2.4rem,7vw,5.8rem);font-weight:850;letter-spacing:-.055em;line-height:1.02;text-wrap:balance;text-shadow:0 3px 24px #06150f70; }
        .welcome-copy { max-width:580px;margin:1.35rem 0 2rem;color:#edf4ef;font-size:clamp(1rem,2vw,1.2rem); }
        .welcome-actions { display:flex;align-items:center;gap:.8rem;flex-wrap:wrap; }
        .welcome-button { display:inline-flex;min-height:52px;align-items:center;justify-content:center;gap:.65rem;padding:.8rem 1.25rem;border:1px solid var(--gold);border-radius:9px;background:var(--gold);color:#19271f;font-size:.95rem;font-weight:800;text-decoration:none;box-shadow:0 8px 25px #06150f40;transition:transform .18s ease,background-color .18s ease; }
        .welcome-button:hover { transform:translateY(-2px);background:#f1ce7c; }
        .welcome-button:focus-visible,.slide-control:focus-visible,.slide-dot:focus-visible { outline:3px solid #fff;outline-offset:3px; }
        .button-arrow { font-size:1.15rem;line-height:1; }
        .welcome-register { color:#fff;text-decoration-color:#ffffff9c;text-underline-offset:4px;font-weight:650; }
        .slide-control { position:absolute;z-index:3;top:50%;display:grid;width:46px;height:46px;place-items:center;transform:translateY(-50%);border:1px solid #ffffff70;border-radius:50%;background:#071a1466;color:#fff;font-size:1.6rem;cursor:pointer;backdrop-filter:blur(8px); }
        .slide-control:hover { background:#ffffff35; }
        .slide-previous { left:clamp(.65rem,2.5vw,2rem); }
        .slide-next { right:clamp(.65rem,2.5vw,2rem); }
        .slide-dots { position:absolute;z-index:3;right:2rem;bottom:1.5rem;left:2rem;display:flex;justify-content:center;gap:.45rem; }
        .slide-dot { width:9px;height:9px;padding:0;border:0;border-radius:50%;background:#ffffff80;cursor:pointer;transition:width .2s ease,background-color .2s ease; }
        .slide-dot[aria-current="true"] { width:26px;border-radius:99px;background:var(--gold); }
        .slide-count { position:absolute;right:2rem;top:1.5rem;z-index:3;color:#fff;font-size:.78rem;font-weight:750;letter-spacing:.12em;text-shadow:0 1px 8px #06150f; }
        @keyframes slow-zoom { from { transform:scale(1); } to { transform:scale(1.07); } }
        @media(max-width:600px) {
            .welcome { padding:1.5rem; }
            .welcome-shade { background:linear-gradient(90deg,#071a14d9,#0c2c2099),linear-gradient(0deg,#071a1470,transparent 70%); }
            .welcome-content { padding:4rem 0; }
            .welcome-actions { align-items:stretch;flex-direction:column;max-width:330px; }
            .welcome-button { width:100%; }
            .welcome-register { align-self:center;padding:.3rem; }
            .slide-control { top:auto;bottom:1.25rem;width:40px;height:40px;transform:none; }
            .slide-previous { left:1rem; }
            .slide-next { right:1rem; }
            .slide-dots { right:4.5rem;bottom:1.8rem;left:4.5rem;gap:.35rem; }
            .slide-dot { width:7px;height:7px; }
            .slide-dot[aria-current="true"] { width:19px; }
            .slide-count { top:1rem;right:1rem; }
        }
        @media(prefers-reduced-motion:reduce) {
            *,*::before,*::after { scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important; }
        }
    </style>
</head>
<body>
<main class="welcome" aria-label="Barangay Tambongan welcome page">
    <div class="welcome-slides" aria-hidden="true">
        @for($number = 1; $number <= 9; $number++)
            <div class="welcome-slide{{ $number === 1 ? ' is-active' : '' }}">
                <img src="{{ asset(sprintf('images/welcome/slide-%02d.jpg', $number)) }}" alt="" @if($number === 1) fetchpriority="high" @else loading="lazy" @endif>
            </div>
        @endfor
    </div>
    <div class="welcome-shade" aria-hidden="true"></div>
    <div class="slide-count" id="slide-count" aria-live="polite">01 / 09</div>
    <button class="slide-control slide-previous" id="slide-previous" type="button" aria-label="Previous photo">‹</button>
    <button class="slide-control slide-next" id="slide-next" type="button" aria-label="Next photo">›</button>
    <div class="welcome-content">
        <p class="welcome-kicker">Barangay Tambongan · Gandara, Samar</p>
        <h1>WELCOME TO BARANGAY TAMBONGAN TRANSACTION SYSTEM</h1>
        <p class="welcome-copy">Access barangay services, submit document requests, and stay connected with your community.</p>
        <div class="welcome-actions">
            <a class="welcome-button" href="{{ auth()->check() ? route('home') : route('login') }}">Enter the system <span class="button-arrow" aria-hidden="true">→</span></a>
            @guest<a class="welcome-register" href="{{ route('register') }}">Create a resident account</a>@endguest
        </div>
    </div>
    <div class="slide-dots" id="slide-dots" aria-label="Choose a background photo"></div>
</main>
<script>
(() => {
    const slides = [...document.querySelectorAll('.welcome-slide')];
    const dots = document.getElementById('slide-dots');
    const count = document.getElementById('slide-count');
    let activeIndex = 0;
    let timer;

    const showSlide = (nextIndex) => {
        activeIndex = (nextIndex + slides.length) % slides.length;
        slides.forEach((slide, index) => slide.classList.toggle('is-active', index === activeIndex));
        [...dots.children].forEach((dot, index) => dot.setAttribute('aria-current', String(index === activeIndex)));
        count.textContent = `${String(activeIndex + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
    };

    slides.forEach((slide, index) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'slide-dot';
        dot.setAttribute('aria-label', `Show photo ${index + 1}`);
        dot.setAttribute('aria-current', String(index === 0));
        dot.addEventListener('click', () => {
            showSlide(index);
            restartTimer();
        });
        dots.append(dot);
    });

    const restartTimer = () => {
        window.clearInterval(timer);
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            timer = window.setInterval(() => showSlide(activeIndex + 1), 5000);
        }
    };

    document.getElementById('slide-previous').addEventListener('click', () => {
        showSlide(activeIndex - 1);
        restartTimer();
    });
    document.getElementById('slide-next').addEventListener('click', () => {
        showSlide(activeIndex + 1);
        restartTimer();
    });
    restartTimer();
})();
</script>
</body>
</html>
