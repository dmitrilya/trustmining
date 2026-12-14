<script>
    function highlightBannerGroup(groupId) {
        document.querySelectorAll('[data-banner-group]').forEach(element => {
            element.classList.toggle('ring-2', element.dataset.bannerGroup === String(groupId));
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
</script>
