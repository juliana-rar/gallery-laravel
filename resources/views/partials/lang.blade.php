<script>
/*
 * Global language controller (client-side, no reload).
 *   A) Attribute swap  — labels carry data-es / data-en; textContent swapped.
 *   B) Block show/hide — long content rendered twice in .lang-es / .lang-en.
 * Default language is English; the choice is remembered in localStorage.
 */
(function () {
    if (window.SiteLang) return;

    function getLang() {
        try {
            return localStorage.getItem('site-lang') === 'es' ? 'es' : 'en';
        } catch (e) {
            return 'en';
        }
    }

    function applyLang(lang) {
        document.documentElement.setAttribute('lang', lang);

        document.querySelectorAll('[data-es], [data-en]').forEach(function (el) {
            var text = el.getAttribute('data-' + lang);
            if (text === null) return;
            if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
                if (el.hasAttribute('placeholder')) el.placeholder = text;
                else el.value = text;
            } else {
                el.textContent = text;
            }
        });

        var btn = document.getElementById('langToggle');
        if (btn) btn.textContent = lang.toUpperCase();
    }

    window.SiteLang = { get: getLang, apply: applyLang };

    function init() {
        applyLang(getLang());
        var btn = document.getElementById('langToggle');
        if (btn && !btn.dataset.langBound) {
            btn.dataset.langBound = '1';
            btn.addEventListener('click', function () {
                var next = getLang() === 'es' ? 'en' : 'es';
                try { localStorage.setItem('site-lang', next); } catch (e) {}
                applyLang(next);
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>
