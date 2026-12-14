(function () {
    const me = document.currentScript;

    function getParentTheme() {
        if (document.documentElement.classList.contains('dark') || document.body.classList.contains('dark')) return 'dark';
        else if (document.documentElement.classList.contains('light') || document.body.classList.contains('light')) return 'light';

        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) return 'dark';

        const attributeTheme = me.getAttribute('data-theme');
        if (attributeTheme === 'dark' || attributeTheme === 'light') return attributeTheme;

        return 'light';
    }

    function getParentLang() {
        let lang = document.documentElement.lang || 'ru';
        return lang.substring(0, 2).toLowerCase();
    }

    const theme = getParentTheme();
    const lang = getParentLang();
    const blocks = me.getAttribute('data-blocks') || 'difficulty-prediction,difficulty,hashrate';
    const coin = me.getAttribute('data-coin') || 'bitcoin';
    const parentUrl = window.location.href;
    const appUrl = import.meta.env.VITE_APP_URL;

    const widgetUrl = `${appUrl}/api/coin-stat-widjet/${coin.toLowerCase()}?blocks=${encodeURIComponent(blocks)}&theme=${theme}&lang=${lang}&parent_url=${encodeURIComponent(parentUrl)}`;

    const iframe = document.createElement('iframe');
    iframe.title = 'Trust Mining Coin Stat';
    iframe.src = widgetUrl;
    iframe.style.width = '100%';
    iframe.style.border = 'none';
    iframe.style.overflow = 'hidden';
    iframe.style.display = 'block';

    me.parentNode.insertBefore(iframe, me.nextSibling);

    const observer = new MutationObserver(() => {
        if (iframe.contentWindow) iframe.contentWindow.postMessage({ type: 'THEME_CHANGE', theme: getParentTheme() }, '*');
    });

    observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    observer.observe(document.body, { attributes: true, attributeFilter: ['class'] });

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        if (iframe.contentWindow) iframe.contentWindow.postMessage({ type: 'THEME_CHANGE', theme: getParentTheme() }, '*');
    });

    window.addEventListener('message', function (event) {
        if (event.data && event.data.type === 'resize-coin-stat') iframe.style.height = event.data.height + 'px';
    }, false);
})();