<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/header.css') }}">

<header class="site-nav">
    @unless (request()->routeIs('core.home'))
    <a href="{{ route('core.home') }}" class="site-logo" aria-label="Inicio / Home">
        <img src="{{ $site_settings->url('home_logo') ?: asset('dessign/logo.jpeg') }}" alt="Logo">
    </a>
    @endunless

    <button type="button" class="lang-toggle" id="langToggle" aria-label="Cambiar idioma / Change language">EN</button>

    @auth
    <a href="{{ route('user_profile.profile') }}" class="profile-toggle" id="profileToggle" aria-label="Perfil / Profile">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="8" r="4"></circle>
            <path d="M4 20c0-3.6 3.6-6 8-6s8 2.4 8 6"></path>
        </svg>
    </a>
    @endauth

    <button type="button" class="menu-toggle" id="menuToggle" aria-label="Menú" aria-expanded="false" aria-controls="siteMenu">
        <span></span><span></span><span></span>
    </button>

    <nav class="site-menu" id="siteMenu" aria-hidden="true">
        <video class="menu-video" id="menuVideo" muted loop playsinline preload="auto">
            <source src="{{ $site_settings->url('hero_video') ?: asset('dessign/exilium-video.mp4') }}" type="video/mp4">
        </video>
        <div class="menu-video-overlay"></div>
        <a href="{{ route('core.home') }}" class="menu-logo site-logo" aria-label="Inicio / Home">
            <img src="{{ $site_settings->url('home_logo') ?: asset('dessign/logo.jpeg') }}" alt="Logo">
        </a>
        <ul>
            <li><a href="{{ route('gallery.gallery_list') }}" data-en="Gallery" data-es="Galería">Gallery</a></li>
            <li><a href="{{ route('user_profile.exhibitions') }}" data-en="Exhibitions" data-es="Exhibiciones">Exhibitions</a></li>
            <li><a href="{{ route('products.product_list') }}" data-en="Products" data-es="Productos">Products</a></li>
            <li><a href="{{ route('miscellany.miscellany_list') }}" data-en="Miscellany" data-es="Miscelánea">Miscellany</a></li>
            <li><a href="{{ route('core.biografia') }}" data-en="Biography" data-es="Biografía">Biography</a></li>
            @guest
            <li><a href="{{ route('user_profile.login') }}" data-en="Login" data-es="Acceder">Login</a></li>
            @endguest
        </ul>
    </nav>
</header>

<script>
(function () {
    var toggle = document.getElementById('menuToggle');
    var menu = document.getElementById('siteMenu');
    var video = document.getElementById('menuVideo');
    if (!toggle || !menu) return;

    function setOpen(open) {
        menu.classList.toggle('open', open);
        toggle.classList.toggle('is-active', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        menu.setAttribute('aria-hidden', open ? 'false' : 'true');
        document.body.classList.toggle('menu-open', open);
        if (video) {
            if (open) { video.play().catch(function () {}); }
            else { video.pause(); }
        }
    }

    toggle.addEventListener('click', function () {
        setOpen(!menu.classList.contains('open'));
    });
    menu.addEventListener('click', function (e) {
        if (!e.target.closest('a')) setOpen(false);
    });
    menu.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var href = a.getAttribute('href');
            if (!href || href.charAt(0) === '#' || a.target === '_blank' ||
                e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                setOpen(false);
                return;
            }
            e.preventDefault();
            document.body.classList.add('page-leaving');
            setTimeout(function () { window.location.href = href; }, 550);
        });
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setOpen(false);
    });
})();
</script>
