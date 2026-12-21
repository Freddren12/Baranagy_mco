<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#10372c">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Tambongan">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icons/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icons/icon-192.png') }}">
    <title>{{ $title ?? 'Barangay Tambongan' }}</title>
    <style>
        :root { --pine:#174c3b; --pine-dark:#10372c; --lime:#d9a441; --paper:#f7f5ef; --line:#e3e0d7; --ink:#26332e; --muted:#718078; --white:#fff; }
        * { box-sizing:border-box; } body { margin:0; font:15px/1.6 Inter,"Segoe UI",system-ui,sans-serif; background:var(--paper); color:var(--ink); }
        a { color:var(--pine); text-underline-offset:3px; } header { background:var(--pine-dark); color:#fff; font-size:13px; padding:calc(.55rem + env(safe-area-inset-top)) max(1.2rem,calc((100% - 1160px)/2)) .55rem; }
        .masthead { display:flex;align-items:center;gap:13px;min-height:90px;padding:.55rem max(1.2rem,calc((100% - 1160px)/2));color:#fff;background-color:var(--pine-dark);background-position:center;background-size:cover;background-repeat:no-repeat; }
        .seal { width:44px;height:44px;border:1px solid #ffffff77;border-radius:50%;display:grid;place-items:center;color:#f2d286;font-weight:800;font-size:19px; }
        .brand { font-size:18px;font-weight:750;letter-spacing:.01em;text-shadow:0 2px 8px #10251dcc; }.brand small { display:block;font-size:11px;font-weight:500;opacity:.95;letter-spacing:.08em;text-transform:uppercase; }
        nav { display:flex; gap:.35rem; flex-wrap:wrap; max-width:1160px; margin:auto; padding:.65rem 1.2rem; align-items:center; border-bottom:1px solid var(--line); }
        .nav-links { display:flex;align-items:center;gap:.35rem;flex:1;flex-wrap:wrap; }
        .mobile-menu-toggle,.mobile-menu-close,.nav-backdrop { display:none; }
        nav a { color:var(--ink); text-decoration:none;padding:.45rem .65rem;border-radius:7px;font-size:13px;font-weight:600; } nav a:hover { background:#e9eee8;color:var(--pine); }
        nav .spacer { flex:1; } nav form { margin:0; } nav .who { color:var(--muted);font-size:12px;padding:0 .4rem; }
        main { max-width:1160px; margin:auto; padding:1.6rem 1.2rem 3rem; min-height:66vh; } h1,h2,h3 { color:var(--pine-dark);line-height:1.25; } h1 {font-size:clamp(1.7rem,3vw,2.4rem);letter-spacing:-.035em} h2 {font-size:1.18rem} h3 {font-size:1rem}
        .panel,.hero { background:var(--white); border:1px solid var(--line); border-radius:13px; padding:1.25rem; margin:1rem 0; box-shadow:0 5px 18px #26332e08; }
        .hero { padding:clamp(1.5rem,4vw,3rem);background:linear-gradient(125deg,#174c3b,#27634d);color:white;border:0;position:relative;overflow:hidden; }.hero h1 { color:white;font-size:clamp(2rem,4vw,3.2rem);max-width:640px;margin:.2rem 0 .7rem; }.hero p {max-width:650px;color:#e1ece6;font-size:16px}.hero .eyebrow { color:#e8c579;text-transform:uppercase;letter-spacing:.12em;font-weight:700;font-size:11px }
        .grid { display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,280px),1fr));gap:1rem;align-items:start; }.btn,button { display:inline-flex;align-items:center;justify-content:center;background:var(--pine);color:white;padding:.62rem 1rem;border:1px solid var(--pine);border-radius:7px;cursor:pointer;text-decoration:none;font:inherit;font-size:13px;font-weight:700;transition:.15s ease; }.btn:hover,button:hover {background:var(--pine-dark);color:white;transform:translateY(-1px)} .alt {background:var(--lime);border-color:var(--lime);color:#282818}.ghost {background:transparent;color:var(--pine)} .danger {background:#a34135;border-color:#a34135}.small {padding:.4rem .65rem;font-size:12px}
        input,select,textarea { width:100%;padding:.68rem .75rem;margin:.25rem 0 .85rem;border:1px solid #d5d8d0;border-radius:7px;background:#fff;color:var(--ink);font:inherit; } textarea { min-height:110px;resize:vertical } label {display:block;font-size:13px;font-weight:700;color:#3e5147;margin:.3rem 0}.flash {background:#e7f2e9;border:1px solid #c9e0cc;color:#225a37;padding:.85rem 1rem;border-radius:8px;margin:.8rem 0}.error {color:#963c30}.muted {color:var(--muted);font-size:13px}.badge {display:inline-block;background:#edf1eb;color:#355449;border-radius:999px;padding:.18rem .62rem;font-size:11px;font-weight:750;white-space:nowrap}.photo {max-width:100%;max-height:440px;border-radius:10px;object-fit:cover}form.inline {display:inline}table {width:100%;border-collapse:collapse}td,th {text-align:left;padding:.65rem .55rem;border-bottom:1px solid var(--line);vertical-align:top}th {color:var(--muted);font-size:11px;text-transform:uppercase;letter-spacing:.07em}footer {background:#eae8df;color:#59635c;padding:1.1rem max(1.2rem,calc((100% - 1160px)/2));font-size:12px;margin-top:2rem}.stat {display:flex;gap:1rem;flex-wrap:wrap;margin:1.3rem 0}.stat div {padding:.7rem 1rem;border:1px solid #ffffff45;border-radius:9px;background:#ffffff0d;font-size:12px}.stat b {display:block;font-size:22px;color:#f3d386}.stack {display:flex;align-items:center;gap:.5rem;flex-wrap:wrap}.empty {padding:1.2rem;color:var(--muted);text-align:center;background:#fbfaf7;border-radius:8px}
        @media(max-width:620px){main{padding:1rem .85rem 2rem}.masthead{padding:.9rem 1rem}nav{padding:.6rem .7rem;gap:.1rem}nav a{padding:.4rem .48rem;font-size:12px}.panel{padding:1rem}table{display:block;overflow-x:auto;white-space:nowrap}}
        :root { --focus:#d9a441; --shadow-card:0 12px 30px #17382b12; }
        html { scroll-behavior:smooth; }
        body { min-height:100vh; }
        main { animation:portal-enter .28s ease-out both; }
        .panel { transition:box-shadow .2s ease,border-color .2s ease,transform .2s ease; }
        .announcement-card:hover,.request-card:hover { border-color:#d5ded7;box-shadow:var(--shadow-card); }
        .btn,button { min-height:42px;gap:.45rem;box-shadow:0 2px 5px #10372c12;transition:background-color .18s ease,border-color .18s ease,color .18s ease,box-shadow .18s ease,transform .18s ease; }
        .btn:hover,button:hover { box-shadow:0 7px 16px #10372c1c; }
        .btn:active,button:active { transform:translateY(1px) scale(.985);box-shadow:none; }
        .btn:focus-visible,button:focus-visible,a:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible { outline:3px solid #d9a44199;outline-offset:2px; }
        button:disabled,.btn[aria-disabled="true"] { cursor:not-allowed;opacity:.55;transform:none;box-shadow:none; }
        .btn-secondary { background:#fff;color:var(--pine);border-color:#cfd8d0; }
        .btn-secondary:hover { background:#f0f4ef;color:var(--pine-dark); }
        .btn-outline { background:transparent;color:var(--pine);border-color:#bdc9bf;box-shadow:none; }
        .btn-outline:hover { background:#edf2ee;color:var(--pine-dark); }
        .btn-small { min-height:36px;padding:.4rem .7rem;font-size:12px; }
        .section-heading { display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;margin:0 0 1.4rem; }
        .section-heading h1 { margin:.1rem 0 .35rem; }
        .section-heading p { margin:.2rem 0; }
        .eyebrow { color:#728178;font-size:11px;font-weight:800;letter-spacing:.12em;margin:.15rem 0;text-transform:uppercase; }
        .form-panel { max-width:720px;margin:1rem auto; }
        .form-grid { grid-template-columns:repeat(2,minmax(0,1fr));gap:.8rem; }
        .form-actions,.card-actions { margin-top:.8rem; }
        .card-actions form,.archive-action { margin:0; }
        .announcement-list,.request-list { display:grid;gap:.7rem; }
        .announcement-card,.request-card { margin:0; }
        .announcement-card h2,.request-card h2 { margin:.35rem 0 .6rem; }
        .announcement-card h2 a { text-decoration:none; }
        .announcement-card h2 a:hover { text-decoration:underline; }
        .announcement-meta,.card-topline { justify-content:space-between;align-items:flex-start; }
        .badge-gold { background:#fbf1d9;color:#6c5017; }
        .status-badge { border:1px solid transparent; }
        .status-pending { background:#fff4d9;color:#765317; }
        .status-processing { background:#eaf0fb;color:#36547f; }
        .status-ready-for-pickup { background:#e4f3e9;color:#23623c; }
        .status-stand-by { background:#fff0d6;color:#755119; }
        .status-released { background:#e9eeeb;color:#45564d; }
        .status-rejected { background:#fae9e6;color:#8b3d31; }
        .resident-details { display:flex;gap:.45rem 1rem;flex-wrap:wrap;padding:.75rem;background:#f7f8f5;border-radius:9px;font-size:13px; }
        .resident-details a { font-weight:650; }
        .office-note { padding:.75rem 1rem;border-left:3px solid var(--lime);background:#fbf8ee;border-radius:0 8px 8px 0; }
        .office-note p { margin:.2rem 0 0;white-space:pre-line; }
        .status-history { margin-bottom:0; }
        .attachment-link { display:inline-flex;align-items:center;gap:.4rem;font-weight:700; }
        .filter-bar { display:flex;align-items:center;gap:.7rem;margin:0 0 1rem;padding:.8rem 1rem;background:#fff;border:1px solid var(--line);border-radius:10px; }
        .filter-bar label { margin:0; }
        .filter-bar select { width:auto;min-width:220px;margin:0; }
        .live-update-notice:not([hidden]) { display:flex;align-items:center;justify-content:space-between;gap:1rem;margin:0 0 1rem;padding:.75rem 1rem;border:1px solid #d7e4d8;border-radius:10px;background:#edf6ee;color:#28553a;animation:portal-enter .22s ease-out both; }
        .request-notification { display:flex;align-items:center;gap:.9rem;margin:1rem 0;padding:1rem 1.15rem;border:1px solid #ead9a8;border-radius:12px;background:#fff8e7;color:#453613;box-shadow:0 5px 18px #26332e08; }
        .request-notification-count { display:grid;flex:none;width:48px;height:48px;place-items:center;border-radius:50%;background:#f1d27f;color:#49380f;font-size:1.3rem;font-weight:850; }
        .request-notification-copy { display:grid;gap:.1rem;flex:1; }
        .request-notification-copy strong { color:#49380f;font-size:1rem; }
        .request-notification-copy span { color:#76643a;font-size:13px; }
        .announcement-detail { padding:clamp(1.2rem,4vw,2.5rem); }
        .announcement-detail h1 { margin:.65rem 0; }
        .announcement-photo { display:block;width:100%;max-height:520px;margin:1.5rem 0; }
        .announcement-body { white-space:pre-line;line-height:1.8;font-size:16px; }
        .stack > .spacer { flex:1; }
        input,select,textarea { transition:border-color .16s ease,box-shadow .16s ease; }
        input:focus,select:focus,textarea:focus { border-color:#749785;box-shadow:0 0 0 3px #174c3b14;outline:none; }
        .flash { animation:portal-enter .25s ease-out both; }
        @keyframes portal-enter { from { opacity:0;transform:translateY(6px); } to { opacity:1;transform:translateY(0); } }
        @view-transition { navigation:auto; }
        ::view-transition-old(root) { animation:portal-fade-out .14s ease-in both; }
        ::view-transition-new(root) { animation:portal-enter .22s ease-out both; }
        @keyframes portal-fade-out { to { opacity:0; } }
        .archive-type-links { margin:0 0 1rem; }
        .archive-resident-list { display:grid;gap:.65rem;max-width:760px; }
        .archive-resident-option { display:flex;align-items:center;gap:.85rem;margin:0;color:var(--ink);text-decoration:none; }
        .archive-resident-option:hover { border-color:#aabdaf;box-shadow:var(--shadow-card); }
        .archive-resident-avatar { display:grid;flex:none;width:44px;height:44px;place-items:center;border-radius:50%;background:#e8efe9;color:var(--pine);font-size:18px;font-weight:800; }
        .archive-resident-name { display:grid;flex:1;font-weight:750; }
        .archive-new-request-dot { display:inline-block;width:9px;height:9px;margin-left:.5rem;border-radius:50%;background:#d82929;box-shadow:0 0 0 3px #d8292920;vertical-align:middle; }
        .archive-resident-name small { color:var(--muted);font-size:12px;font-weight:500; }
        .archive-search-form { display:grid;grid-template-columns:minmax(180px,2fr) repeat(3,minmax(130px,1fr)) auto;align-items:end; }
        .archive-search-form > div { min-width:0; }
        .archive-search-form input,.archive-search-form select,.archive-resident-search input { margin:0; }
        .archive-resident-search { max-width:760px; }
        .archive-resident-search > div { flex:1; }
        .archive-pagination { justify-content:center;margin:1.2rem 0; }
        .archive-record { padding:1rem 0;border-bottom:1px solid var(--line); }
        .archive-record:last-child { border-bottom:0; }
        .desktop-nav-backdrop { display:none; }
        @media(min-width:681px) {
            nav#site-nav { position:fixed;inset:0 auto 0 0;z-index:1002;display:block;width:250px;max-width:none;height:100vh;margin:0;padding:1rem .8rem;overflow-y:auto;background:transparent;border-right:1px solid #ffffff30;box-shadow:none;transform:translateX(-105%);visibility:hidden;transition:transform .22s ease,visibility .22s ease; }
            body.desktop-nav-open nav#site-nav { transform:translateX(0);visibility:visible; }
            #mobile-nav { display:flex;align-items:stretch;flex-direction:column;flex-wrap:nowrap;gap:.4rem; }
            #mobile-nav a { display:flex;align-items:center;gap:.5rem;width:100%;min-height:44px;padding:.65rem .75rem;border-radius:8px;font-size:14px; }
            #mobile-nav .mobile-menu-close,#mobile-menu-toggle,#mobile-nav-backdrop { display:none!important; }
            #mobile-nav .spacer { display:block;min-height:.5rem; }
            #mobile-nav .who { display:block;padding:.6rem .75rem;border-top:1px solid var(--line); }
            #mobile-nav form { display:block;width:100%; }
            #mobile-nav form button { width:100%; }
            .desktop-nav-backdrop { position:fixed;inset:0;z-index:1001;display:block;width:100%;height:100%;padding:0;border:0;border-radius:0;background:transparent;box-shadow:none; }
            button.desktop-nav-backdrop:hover,button.desktop-nav-backdrop:active { background:transparent;color:transparent;box-shadow:none;transform:none; }
            .desktop-nav-backdrop[hidden] { display:none; }
            .archive-search-form { grid-template-columns:minmax(180px,2fr) repeat(3,minmax(130px,1fr)) auto; }
        }
        @media(max-width:680px) {
            .desktop-nav-backdrop { display:none!important; }
            .masthead { min-height:70px;padding:.45rem .8rem; }
            .section-heading { align-items:flex-start;flex-direction:column; }
            .section-heading > .stack { width:100%; }
            .form-grid { grid-template-columns:1fr;gap:0; }
            .card-topline { flex-direction:column; }
            .card-actions { display:grid;grid-template-columns:1fr;align-items:stretch; }
            .card-actions form { width:100%; }
            .card-actions .btn,.card-actions button { width:100%; }
            .form-actions { align-items:stretch;flex-direction:column; }
            .form-actions .btn,.form-actions button { width:100%; }
            .filter-bar { align-items:stretch;flex-direction:column; }
            .archive-search-form { display:flex; }
            .archive-search-form > div { width:100%; }
            .archive-search-form .stack { flex-direction:row; }
            .filter-bar select { width:100%; }
            .live-update-notice:not([hidden]) { align-items:flex-start;flex-direction:column; }
            .request-notification { align-items:flex-start;flex-wrap:wrap; }
            .request-notification-copy { min-width:calc(100% - 64px); }
            .request-notification > .btn { width:100%; }
            nav { display:block;padding:.6rem .85rem;border-bottom:1px solid var(--line); }
            .mobile-menu-toggle { display:flex;align-items:center;justify-content:space-between;width:100%;min-height:46px;padding:.55rem .8rem; }
            .nav-backdrop { position:fixed;inset:0;z-index:1001;width:100%;height:100%;padding:0;border:0;border-radius:0;background:#10251db3; }
            .nav-links { position:fixed;top:0;bottom:0;left:0;z-index:1002;display:flex;width:min(84vw,320px);padding:1rem;flex-direction:column;flex-wrap:nowrap;align-items:stretch;gap:.45rem;overflow-y:auto;background:#fff;box-shadow:12px 0 32px #10251d30;transform:translateX(-105%);visibility:hidden;transition:transform .22s ease,visibility .22s ease; }
            .mobile-nav-open .nav-links { transform:translateX(0);visibility:visible; }
            .mobile-nav-open .nav-backdrop { display:block; }
            .mobile-menu-close { display:flex;justify-content:flex-end;align-items:center;width:100%;min-height:44px;margin:0 0 .4rem;padding:.45rem .65rem;background:#f0f3ef;color:var(--pine);border-color:#e1e7e0; }
            .nav-links a { display:flex;align-items:center;width:100%;min-height:44px;padding:.55rem .7rem;background:#f0f3ef;border:1px solid #e1e7e0;border-radius:7px;text-align:left; }
            .nav-links .spacer { display:none; }
            .nav-links .who { display:block;padding:.5rem .65rem;color:var(--muted);font-size:12px; }
            .nav-links form { display:block;width:100%; }
            .nav-links form button { width:100%;min-height:44px; }
            .hero .btn { width:100%;margin:.3rem 0; }
        }
        @media(prefers-reduced-motion:reduce) {
            html { scroll-behavior:auto; }
            *,*::before,*::after { animation-duration:.01ms!important;animation-iteration-count:1!important;scroll-behavior:auto!important;transition-duration:.01ms!important; }
        }
    </style>
</head>
<body data-community-updates-url="{{ route('community.updates') }}" data-community-version="{{ $webUpdateVersion }}" data-idle-redirect-url="{{ request()->routeIs('home') ? route('welcome') : '' }}">
<header>Republic of the Philippines <span style="opacity:.45">/</span> Province of Samar <span style="opacity:.45">/</span> Municipality of Gandara</header>
<div class="masthead" role="img" aria-label="Barangay Tambongan community mural" style="background-image:linear-gradient(90deg,#10372ce8 0%,#10372c9c 48%,#10372c24 100%),url('{{ asset('images/tambongan-header.jpg') }}')"><div class="seal" aria-hidden="true">T</div><div class="brand">Barangay Tambongan<small>Community services portal · Gandara, Samar</small></div></div>
<button id="desktop-nav-backdrop" class="desktop-nav-backdrop" type="button" aria-label="Close navigation" hidden></button>
<nav id="site-nav" aria-label="Main navigation">
    <button id="mobile-menu-toggle" class="mobile-menu-toggle" type="button" aria-controls="mobile-nav" aria-expanded="false"><span>☰ Menu</span><span aria-hidden="true">⌄</span></button>
    <button id="mobile-nav-backdrop" class="nav-backdrop" type="button" aria-label="Close navigation menu" hidden></button>
    <div id="mobile-nav" class="nav-links" inert>
    <button id="mobile-menu-close" class="mobile-menu-close" type="button">Close menu ×</button>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('announcements') }}">Announcements</a>
    <a href="{{ route('feedback') }}">Feedback</a>
    <a href="{{ route('availability') }}">Officials' schedule</a>

    @auth
        @if(auth()->user()->role === 'resident')
            <a href="{{ route('requests') }}">My requests</a>
        @else
            <a href="{{ route('queue') }}">Requests</a>
            <a href="{{ route('archives','requests') }}">Archives</a>
            <a href="{{ route('resident-request-notifications') }}">Resident archive alerts @if($residentArchiveNotificationCount > 0)<span class="badge">{{ $residentArchiveNotificationCount }}</span>@endif</a>
            @if(auth()->user()->isCaptain())<a href="{{ route('officials') }}">Officials</a><a href="{{ route('reset') }}">System reset</a>@endif
            <a href="{{ route('residents.approvals') }}">Resident approvals @if($pendingResidentCount > 0)<span class="badge">{{ $pendingResidentCount }}</span>@endif</a>
        @endif
        <span class="spacer"></span><span class="who">{{ auth()->user()->name }}</span>
        <a href="{{ route('account') }}">Account</a>
        <form class="inline" method="post" action="{{ route('logout') }}">
            @csrf
            <button>Log out</button>
        </form>
    @endauth

    @guest
        <a href="{{ route('login') }}">Log in</a>
        <a href="{{ route('register') }}">Register</a>
    @endguest
    </div>
</nav>
<main>
    <div id="community-update-notice" class="live-update-notice" role="status" aria-live="polite" hidden></div>
    @if(session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="panel error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')
</main>
<footer><strong>Barangay Tambongan</strong> · Office hours: Monday–Friday, 8:00 AM–5:00 PM · (055) 000-0000</footer>
<script>
(() => {
    const idleRedirectUrl = document.body.dataset.idleRedirectUrl;
    if (idleRedirectUrl) {
        let idleTimer;
        const resetIdleTimer = () => {
            window.clearTimeout(idleTimer);
            idleTimer = window.setTimeout(() => window.location.assign(idleRedirectUrl), 60_000);
        };
        ['pointerdown', 'pointermove', 'keydown', 'touchstart', 'scroll', 'wheel', 'click'].forEach((eventName) => {
            document.addEventListener(eventName, resetIdleTimer, { passive:true });
        });
        resetIdleTimer();
    }

    const siteNav = document.getElementById('site-nav');
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const desktopBackdrop = document.getElementById('desktop-nav-backdrop');
    const menuPanel = document.getElementById('mobile-nav');
    const menuClose = document.getElementById('mobile-menu-close');
    const menuBackdrop = document.getElementById('mobile-nav-backdrop');
    const mobileNavBreakpoint = window.matchMedia('(max-width: 680px)');
    menuPanel.inert = mobileNavBreakpoint.matches;

    const setDesktopMenuOpen = (isOpen) => {
        document.body.classList.toggle('desktop-nav-open', isOpen);
        desktopBackdrop.hidden = !isOpen;
        menuPanel.inert = mobileNavBreakpoint.matches || !isOpen;
    };

    desktopBackdrop.addEventListener('click', () => setDesktopMenuOpen(false));
    siteNav.addEventListener('pointerleave', (event) => {
        if (event.pointerType === 'mouse' && !mobileNavBreakpoint.matches && document.body.classList.contains('desktop-nav-open')) {
            setDesktopMenuOpen(false);
        }
    });
    document.addEventListener('pointermove', (event) => {
        if (event.pointerType === 'mouse' && !mobileNavBreakpoint.matches && event.clientX <= 6 && !document.body.classList.contains('desktop-nav-open')) {
            setDesktopMenuOpen(true);
        }
    });

    const setMobileMenuOpen = (isOpen) => {
        siteNav.classList.toggle('mobile-nav-open', isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuPanel.inert = !isOpen;
        menuBackdrop.hidden = !isOpen;
        document.body.style.overflow = isOpen ? 'hidden' : '';
    };

    menuToggle.addEventListener('click', () => {
        const isOpening = menuToggle.getAttribute('aria-expanded') !== 'true';
        setMobileMenuOpen(isOpening);
        if (isOpening) menuClose.focus();
    });
    menuClose.addEventListener('click', () => {
        setMobileMenuOpen(false);
        menuToggle.focus();
    });
    menuBackdrop.addEventListener('click', () => {
        setMobileMenuOpen(false);
        menuToggle.focus();
    });
    menuPanel.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            setMobileMenuOpen(false);
            setDesktopMenuOpen(false);
        });
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
            setMobileMenuOpen(false);
            menuToggle.focus();
        } else if (event.key === 'Escape' && document.body.classList.contains('desktop-nav-open')) {
            setDesktopMenuOpen(false);
        }
    });
    const navIsOpen = () => mobileNavBreakpoint.matches
        ? menuToggle.getAttribute('aria-expanded') === 'true'
        : document.body.classList.contains('desktop-nav-open');
    const setNavOpen = (isOpen) => mobileNavBreakpoint.matches
        ? setMobileMenuOpen(isOpen)
        : setDesktopMenuOpen(isOpen);
    let swipeStart = null;
    document.addEventListener('touchstart', (event) => {
        if (event.touches.length !== 1) return;
        swipeStart = { x:event.touches[0].clientX, y:event.touches[0].clientY };
    }, { passive:true });
    document.addEventListener('touchend', (event) => {
        if (!swipeStart || event.changedTouches.length !== 1) return;
        const dx = event.changedTouches[0].clientX - swipeStart.x;
        const dy = Math.abs(event.changedTouches[0].clientY - swipeStart.y);
        if (dy < 90 && !navIsOpen() && swipeStart.x < 48 && dx > 45) setNavOpen(true);
        else if (dy < 90 && navIsOpen() && swipeStart.x < 340 && dx < -55) setNavOpen(false);
        swipeStart = null;
    }, { passive:true });
    let dragStart = null;
    document.addEventListener('pointerdown', (event) => {
        if (event.pointerType === 'mouse' && event.button === 0) {
            dragStart = { x:event.clientX, y:event.clientY };
        }
    });
    document.addEventListener('pointerup', (event) => {
        if (event.pointerType !== 'mouse' || !dragStart) return;
        const dx = event.clientX - dragStart.x;
        const dy = Math.abs(event.clientY - dragStart.y);
        if (dy < 90 && !navIsOpen() && dragStart.x < 48 && dx > 45) setNavOpen(true);
        else if (dy < 90 && navIsOpen() && dragStart.x < 340 && dx < -55) setNavOpen(false);
        dragStart = null;
    });
    document.addEventListener('pointercancel', () => { dragStart = null; });
    window.addEventListener('resize', () => {
        if (mobileNavBreakpoint.matches) {
            setDesktopMenuOpen(false);
            menuPanel.inert = menuToggle.getAttribute('aria-expanded') !== 'true';
        } else {
            setMobileMenuOpen(false);
            menuPanel.inert = !document.body.classList.contains('desktop-nav-open');
        }
    });

    const communityNotice = document.getElementById('community-update-notice');
    let communityVersion = document.body.dataset.communityVersion || '';
    let checkingCommunityUpdates = false;
    let communityUpdatePending = false;

    const hasCommunityUnsavedChanges = () => {
        return [...document.querySelectorAll('form')].some((form) => {
            if (form.dataset.trackUnsaved !== undefined) {
                return [...form.elements].some((field) => {
                    if (!field.name || ['button', 'submit', 'reset', 'hidden'].includes(field.type)) return false;
                    if (field.type === 'file') return field.files.length > 0;
                    if (field instanceof HTMLSelectElement) {
                        const initial = [...field.options].find((option) => option.defaultSelected)?.value ?? field.options[0]?.value ?? '';
                        return field.value !== initial;
                    }
                    if (field.type === 'checkbox' || field.type === 'radio') return field.checked !== field.defaultChecked;
                    return field.value !== field.defaultValue;
                });
            }

            return [...form.elements].some((field) => {
                if (!field.name || ['button', 'submit', 'reset', 'hidden'].includes(field.type)) return false;
                if (field.type === 'file') return field.files.length > 0;
                if (field.type === 'checkbox' || field.type === 'radio') return field.checked !== field.defaultChecked;
                return field.value !== field.defaultValue;
            });
        });
    };

    const showCommunityUpdateNotice = () => {
        communityNotice.replaceChildren();
        const message = document.createElement('span');
        message.textContent = 'New or updated information is available. Your unsaved changes are safe.';
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn-small btn-secondary';
        button.textContent = 'Refresh page';
        button.addEventListener('click', () => window.location.reload());
        communityNotice.append(message, button);
        communityNotice.hidden = false;
    };

    const checkCommunityUpdates = async () => {
        if (checkingCommunityUpdates || communityUpdatePending || document.visibilityState !== 'visible') return;
        checkingCommunityUpdates = true;

        try {
            const response = await fetch(document.body.dataset.communityUpdatesUrl, {
                credentials: 'same-origin',
                cache: 'no-store',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            });
            if (!response.ok) return;

            const result = await response.json();
            if (!communityVersion) {
                communityVersion = result.version;
                return;
            }
            if (result.version === communityVersion) return;

            communityVersion = result.version;
            if (hasCommunityUnsavedChanges()) {
                communityUpdatePending = true;
                showCommunityUpdateNotice();
                return;
            }

            window.location.reload();
        } catch (error) {
            // Retry on the next interval after transient network failures.
        } finally {
            checkingCommunityUpdates = false;
        }
    };

    window.setInterval(checkCommunityUpdates, 5000);
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') checkCommunityUpdates();
    });

    const requestList = document.querySelector('[data-request-list]');
    const notice = document.getElementById('request-update-notice');

    if (!requestList || !notice) {
        return;
    }

    const endpoint = requestList.dataset.updateUrl;
    let latestUpdatedAt = requestList.dataset.latest || '';
    let latestRequestCount = Number(requestList.dataset.count || 0);
    let pendingUpdate = false;
    let checkingForUpdates = false;

    const hasUnsavedChanges = () => {
        return [...document.querySelectorAll('[data-track-unsaved]')].some((form) => {
            return [...form.elements].some((field) => {
                if (!field.name || ['button', 'submit', 'reset', 'hidden'].includes(field.type)) {
                    return false;
                }

                if (field.type === 'file') {
                    return field.files.length > 0;
                }

                if (field instanceof HTMLSelectElement) {
                    const initial = [...field.options].find((option) => option.defaultSelected)?.value ?? field.options[0]?.value ?? '';
                    return field.value !== initial;
                }

                if (field.type === 'checkbox' || field.type === 'radio') {
                    return field.checked !== field.defaultChecked;
                }

                return field.value !== field.defaultValue;
            });
        });
    };

    const showNotice = (message, showRefreshButton = false) => {
        notice.replaceChildren();
        const text = document.createElement('span');
        text.textContent = message;
        notice.append(text);

        if (showRefreshButton) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn-small btn-secondary';
            button.textContent = 'Refresh list';
            button.addEventListener('click', refreshList);
            notice.append(button);
        }

        notice.hidden = false;
    };

    const refreshList = async () => {
        if (hasUnsavedChanges()) {
            showNotice('Updates are waiting. Save or discard your draft before refreshing this list.', true);
            return;
        }

        try {
            const response = await fetch(window.location.href, {
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
            });

            if (!response.ok) {
                throw new Error('The request list could not be refreshed.');
            }

            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const replacement = page.querySelector('[data-request-list]');

            if (!replacement) {
                throw new Error('The refreshed request list was not found.');
            }

            requestList.replaceChildren(...[...replacement.childNodes].map((node) => document.importNode(node, true)));
            latestUpdatedAt = replacement.dataset.latest || latestUpdatedAt;
            latestRequestCount = Number(replacement.dataset.count || latestRequestCount);
            requestList.dataset.latest = latestUpdatedAt;
            requestList.dataset.count = String(latestRequestCount);
            pendingUpdate = false;
            showNotice('Request activity updated automatically.');
            window.setTimeout(() => { notice.hidden = true; }, 3500);
        } catch (error) {
            showNotice('Could not refresh automatically. Check your connection and try again.', true);
        }
    };

    const checkForUpdates = async () => {
        if (checkingForUpdates || pendingUpdate || document.visibilityState !== 'visible') {
            return;
        }

        checkingForUpdates = true;

        try {
            const url = new URL(endpoint, window.location.href);
            if (latestUpdatedAt) {
                url.searchParams.set('since', latestUpdatedAt);
            }
            url.searchParams.set('count', String(latestRequestCount));

            const response = await fetch(url, {
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            });

            if (!response.ok) {
                return;
            }

            const result = await response.json();
            if (!result.has_updates) {
                return;
            }

            latestUpdatedAt = result.latest_updated_at || latestUpdatedAt;
            latestRequestCount = Number(result.count ?? latestRequestCount);
            requestList.dataset.latest = latestUpdatedAt;
            requestList.dataset.count = String(latestRequestCount);

            if (hasUnsavedChanges()) {
                pendingUpdate = true;
                showNotice('New request activity is available. Your unsaved draft is safe.', true);
                return;
            }

            await refreshList();
        } catch (error) {
            // Retry on the next interval; transient network failures do not interrupt form work.
        } finally {
            checkingForUpdates = false;
        }
    };

    window.setInterval(checkForUpdates, 5000);
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') {
            checkForUpdates();
        }
    });
})();
</script>
</body>
</html>
