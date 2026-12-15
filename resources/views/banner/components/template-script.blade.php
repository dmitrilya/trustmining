<script>
    function highlightBannerGroup(groupId) {
        document.querySelectorAll('[data-banner-group]').forEach(element => {
            element.classList.toggle(
                'ring-2',
                groupId !== null && element.dataset.bannerGroup === String(groupId)
            );
        });
    }

    window.addEventListener('message', event => {
        if (event.origin !== window.location.origin) return;
        if (event.source !== window.parent) return;
        if (event.data?.type !== 'select-banner-group') return;

        highlightBannerGroup(event.data.groupId);
    });

    document.addEventListener('click', event => {
        const banner = event.target.closest('[data-banner-group]');
        if (!banner) return;

        const groupId = banner.dataset.bannerGroup;

        highlightBannerGroup(groupId);

        window.parent.postMessage({
            type: 'banner-group-select',
            groupId
        }, window.location.origin);
    });

    // Сообщаем родительской странице, что обработчик готов.
    window.parent.postMessage({
        type: 'banner-group-ready'
    }, window.location.origin);

    document.addEventListener('DOMContentLoaded', () => {
        document.body.addEventListener('click', e => {
            const link = e.target.closest('a');
            if (link) {
                e.preventDefault();
                e.stopPropagation();
            }
        }, true);

        document.body.addEventListener('submit', e => {
            e.preventDefault();
        }, true);
    });
</script>

<style>
    a {
        pointer-events: none !important;
        cursor: default !important;
    }

    a * {
        pointer-events: none !important;
    }
</style>
