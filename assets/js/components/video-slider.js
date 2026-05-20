(function () {
    const section = document.querySelector('.prof-video-slider');
    if (!section) return;

    const items   = Array.from(section.querySelectorAll('.video-item'));
    const btns    = Array.from(section.querySelectorAll('.btn-video'));
    const btnPrev = section.querySelector('.video-nav--left');
    const btnNext = section.querySelector('.video-nav--right');
    const track   = section.querySelector('.video-track');
    const trackWrap = section.querySelector('.video-track-wrap');
    const stage = section.querySelector('.video-stage');

    let current = 0;
    let updateVersion = 0;
    let touchStartX = 0;
    let touchStartY = 0;
    let touchDeltaX = 0;
    let touchDeltaY = 0;
    let touchAxisLocked = null;
    const total = items.length;

    const GAP      = 20;
    const DESKTOP_ITEM_WIDTH_RATIO = 0.66;
    const TABLET_ITEM_WIDTH_RATIO = 0.76;

    const GAP_M = 12;
    const MOBILE_ITEM_WIDTH_RATIO = 0.82;
    const MOBILE_EDGE_PADDING = 20;

    function isMobile() {
        return window.matchMedia('(max-width: 768px)').matches;
    }

    function isTablet() {
        return window.matchMedia('(max-width: 1194px) and (min-width: 769px)').matches;
    }

    function getItemWidth() {
        const wrapWidth = trackWrap ? trackWrap.clientWidth : window.innerWidth;

        if (isMobile()) {
            return wrapWidth * MOBILE_ITEM_WIDTH_RATIO;
        }

        if (isTablet()) {
            return wrapWidth * TABLET_ITEM_WIDTH_RATIO;
        }

        return wrapWidth * DESKTOP_ITEM_WIDTH_RATIO;
    }

    function getContainerSideGap() {
        if (!trackWrap) return 0;

        const viewportWidth = trackWrap.clientWidth;
        const containerWidth = section ? section.getBoundingClientRect().width : viewportWidth;
        return Math.max((viewportWidth - containerWidth) / 2, 0);
    }

    function getEdgeGap() {
        if (isMobile()) return MOBILE_EDGE_PADDING;
        return getContainerSideGap();
    }

    function getOffset(idx, itemWidth) {
        const wrapWidth = trackWrap ? trackWrap.clientWidth : itemWidth;
        const gap = isMobile() ? GAP_M : GAP;
        const edgeGap = getEdgeGap();
        const leadingPadding = edgeGap;
        const trailingPadding = edgeGap;

        const desiredOffset = leadingPadding + (idx * (itemWidth + gap)) - ((wrapWidth - itemWidth) / 2);
        const totalTrackWidth = leadingPadding + (total * itemWidth) + ((total - 1) * gap) + trailingPadding;
        const maxOffset = Math.max(totalTrackWidth - wrapWidth, 0);

        return Math.max(0, Math.min(desiredOffset, maxOffset));
    }

    function update(idx) {
        const thisUpdateVersion = ++updateVersion;
        current = (idx + total) % total;

        const isFirst = current === 0;
        const isLast  = current === total - 1;
        const mobile  = isMobile();
        const itemWidth = getItemWidth();

        items.forEach(item => {
            item.classList.remove('is-active', 'is-adjacent-single', 'is-adjacent-double', 'is-hidden');
            item.style.display = 'flex';
            item.style.width = `${itemWidth}px`;
            item.style.height = 'auto';
            item.style.overflow = 'visible';
            item.style.visibility = 'hidden';
            item.style.opacity = '0';
            item.style.pointerEvents = 'none';
        });

        items.forEach((item, i) => {
            const video = item.querySelector('video');
                if (i === current) {
                    item.classList.add('is-active');
                    item.style.visibility = 'visible';
                    item.style.opacity = '1';
                    item.style.pointerEvents = 'auto';
                } else if (i === current - 1 && !isFirst) {
                    item.classList.add('is-adjacent-single');
                    item.style.visibility = 'visible';
                    item.style.opacity = '0.5';
                    item.style.pointerEvents = 'none';
                    video.removeAttribute('controls');
                    video.pause();
                } else if (i === current + 1 && !isLast) {
                    item.classList.add('is-adjacent-single');
                    item.style.visibility = 'visible';
                    item.style.opacity = '0.5';
                    item.style.pointerEvents = 'none';
                    video.removeAttribute('controls');
                    video.pause();
                } else {
                    item.classList.add('is-hidden');
                    item.style.height = '0px';
                    item.style.overflow = 'hidden';
                    video.removeAttribute('controls');
                    video.pause();
                }
        });

        const edgeGap = getEdgeGap();
        track.style.paddingLeft = `${edgeGap}px`;
        track.style.paddingRight = `${edgeGap}px`;

        const activeItem = items[current];
        const activeVideo = activeItem ? activeItem.querySelector('video') : null;
        const offset = getOffset(current, itemWidth);
        track.style.transform = `translateX(-${offset}px)`;

        if (activeVideo) {
            activeVideo.removeAttribute('controls');
        }

        const activateControlsWhenSettled = () => {
            if (thisUpdateVersion !== updateVersion) return;
            if (!activeVideo) return;
            activeVideo.setAttribute('controls', '');
        };

        if (track.__videoSliderTransitionEndHandler) {
            track.removeEventListener('transitionend', track.__videoSliderTransitionEndHandler);
        }

        track.__videoSliderTransitionEndHandler = activateControlsWhenSettled;
        track.addEventListener('transitionend', activateControlsWhenSettled, { once: true });

        if (current === 0 && track.getBoundingClientRect().left === track.getBoundingClientRect().left) {
            requestAnimationFrame(() => {
                if (thisUpdateVersion === updateVersion && activeVideo) {
                    activeVideo.setAttribute('controls', '');
                }
            });
        }

        btns.forEach((btn, i) => btn.classList.toggle('is-active', i === current));
    }

    update(0);

    if (btnPrev) btnPrev.addEventListener('click', () => update(current - 1));
    if (btnNext) btnNext.addEventListener('click', () => update(current + 1));

    window.addEventListener('resize', () => update(current), { passive: true });

    btns.forEach((btn, i) => {
        btn.addEventListener('click', () => update(i));
    });

    if (stage) {
        stage.addEventListener('touchstart', (event) => {
            if (!isMobile()) return;
            if (!event.touches || event.touches.length !== 1) return;

            const touch = event.touches[0];
            touchStartX = touch.clientX;
            touchStartY = touch.clientY;
            touchDeltaX = 0;
            touchDeltaY = 0;
            touchAxisLocked = null;
        }, { passive: true });

        stage.addEventListener('touchmove', (event) => {
            if (!isMobile()) return;
            if (!event.touches || event.touches.length !== 1) return;

            const touch = event.touches[0];
            touchDeltaX = touch.clientX - touchStartX;
            touchDeltaY = touch.clientY - touchStartY;

            if (!touchAxisLocked) {
                const absX = Math.abs(touchDeltaX);
                const absY = Math.abs(touchDeltaY);
                if (absX < 8 && absY < 8) return;
                touchAxisLocked = absX > absY ? 'x' : 'y';
            }

            if (touchAxisLocked === 'x') {
                event.preventDefault();
            }
        }, { passive: false });

        stage.addEventListener('touchend', () => {
            if (!isMobile()) return;

            const absX = Math.abs(touchDeltaX);
            const absY = Math.abs(touchDeltaY);
            const swipeThreshold = 42;

            if (absX >= swipeThreshold && absX > absY * 1.15) {
                if (touchDeltaX < 0) {
                    update(current + 1);
                } else {
                    update(current - 1);
                }
            }

            touchAxisLocked = null;
            touchDeltaX = 0;
            touchDeltaY = 0;
        }, { passive: true });
    }

    items.forEach((item, i) => {
        item.addEventListener('click', () => {
            if (item.classList.contains('is-adjacent-single') ||
                item.classList.contains('is-adjacent-double')) {
                update(i);
            }
        });
    });




})();