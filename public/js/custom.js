(function () {
        const section = document.getElementById('luxury-services');
        if (!section) return;

        if ('IntersectionObserver' in window) {
            section.classList.add('lx-js');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.15 });
            section.querySelectorAll('.lx-reveal').forEach((el) => observer.observe(el));
        }

        // 3D tilt and spotlight, only for mouse users
        const canTilt = window.matchMedia('(hover: hover) and (prefers-reduced-motion: no-preference)').matches;
        if (!canTilt) return;

        section.querySelectorAll('.lx-card').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const r = card.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width;
                const y = (e.clientY - r.top) / r.height;
                card.style.setProperty('--ry', ((x - 0.5) * 10) + 'deg');
                card.style.setProperty('--rx', ((0.5 - y) * 10) + 'deg');
                card.style.setProperty('--mx', (x * 100) + '%');
                card.style.setProperty('--my', (y * 100) + '%');
            });
            card.addEventListener('mouseleave', () => {
                ['--rx', '--ry', '--mx', '--my'].forEach((p) => card.style.removeProperty(p));
            });
        });
    })();

(function () {
            const section = document.getElementById('services-page');
            if (!section) return;

            // Category filter
            const buttons = section.querySelectorAll('.sv-filter');
            const items = section.querySelectorAll('.sv-item');

            buttons.forEach((button) => {
                button.addEventListener('click', () => {
                    buttons.forEach((b) => {
                        b.classList.toggle('active', b === button);
                        b.setAttribute('aria-pressed', b === button);
                    });
                    items.forEach((item) => {
                        const show = button.dataset.filter === 'all' || item.dataset.category === button.dataset.filter;
                        item.classList.toggle('d-none', !show);
                        if (show) item.classList.add('is-visible');
                    });
                });
            });

            // Scroll animation
            if (!('IntersectionObserver' in window)) return;
            section.classList.add('sv-js');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.1 });
            section.querySelectorAll('.sv-reveal').forEach((el) => observer.observe(el));
        })();

/* Amazon / Myntra Style Medicine Image Zoom */
(function () {
    const stage = document.getElementById('pdpZoomStage');
    const img = document.getElementById('pdpZoomImage');
    const lens = document.getElementById('pdpZoomLens');
    const result = document.getElementById('pdpZoomResult');
    if (!stage || !img || !lens || !result) return;

    const isDesktop = () => window.matchMedia('(min-width: 992px) and (hover: hover)').matches;
    const zoomFactor = 2.4;

    function moveZoom(e) {
        if (!isDesktop()) return;

        const rect = stage.getBoundingClientRect();
        const lensW = lens.offsetWidth;
        const lensH = lens.offsetHeight;

        let x = e.clientX - rect.left - lensW / 2;
        let y = e.clientY - rect.top - lensH / 2;

        x = Math.max(0, Math.min(x, rect.width - lensW));
        y = Math.max(0, Math.min(y, rect.height - lensH));

        lens.style.left = x + 'px';
        lens.style.top = y + 'px';

        result.style.backgroundImage = `url("${img.currentSrc || img.src}")`;
        result.style.backgroundSize = `${rect.width * zoomFactor}px ${rect.height * zoomFactor}px`;

        const rx = (x / (rect.width - lensW || 1)) * 100;
        const ry = (y / (rect.height - lensH || 1)) * 100;
        result.style.backgroundPosition = `${rx}% ${ry}%`;
    }

    stage.addEventListener('mouseenter', function (e) {
        if (!isDesktop()) return;
        lens.style.display = 'block';
        result.style.display = 'block';
        moveZoom(e);
    });

    stage.addEventListener('mousemove', moveZoom);

    stage.addEventListener('mouseleave', function () {
        lens.style.display = 'none';
        result.style.display = 'none';
    });
})();

/* Share Link Button on Medicine Detail Page */
(function () {
    const shareBtn = document.getElementById('pdpShareBtn');
    if (!shareBtn) return;

    shareBtn.addEventListener('click', function () {
        const url = window.location.href;
        const icon = shareBtn.querySelector('i');
        const copyText = (navigator.clipboard && navigator.clipboard.writeText)
            ? navigator.clipboard.writeText(url)
            : Promise.reject();

        copyText.catch(function () {
            const ta = document.createElement('textarea');
            ta.value = url;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
        }).finally(function () {
            if (icon) {
                icon.className = 'fa fa-check text-success';
                setTimeout(function () { icon.className = 'fa fa-share-alt'; }, 1600);
            }
        });
    });
})();
