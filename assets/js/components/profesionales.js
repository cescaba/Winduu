const section = document.querySelector('.prof-interaccion');

if (section) {
  const clamp = (value, min, max) => Math.min(Math.max(value, min), max);
  let scrollRaf = null;
  let maxReachedStage = Number.parseInt(section.dataset.stage || '0', 10) || 0;
  let paintProgress = maxReachedStage >= 3 ? 1 : maxReachedStage / 3;
  let isSectionLocked = false;
  let lockScrollY = 0;
  let touchStartY = null;
  let bodySnapshot = null;

  function getStageFromProgress(progress) {
    if (progress >= 0.72) return 3;
    if (progress >= 0.42) return 2;
    if (progress >= 0.16) return 1;
    return 0;
  }

  function isFullyVisible(rect, viewportHeight) {
    return rect.top >= 0 && rect.bottom <= viewportHeight;
  }

  function lockSection() {
    if (isSectionLocked) return;

    lockScrollY = window.scrollY;
    paintProgress = maxReachedStage / 3;
    bodySnapshot = {
      overflowY: document.body.style.overflowY,
      touchAction: document.body.style.touchAction,
      overscrollBehaviorY: document.documentElement.style.overscrollBehaviorY,
    };

    document.body.style.overflowY = 'hidden';
    document.body.style.touchAction = 'none';
    document.documentElement.style.overscrollBehaviorY = 'none';
    isSectionLocked = true;
  }

  function unlockSection() {
    if (!isSectionLocked) return;

    const snapshot = bodySnapshot;
    isSectionLocked = false;
    touchStartY = null;

    if (snapshot) {
      document.body.style.overflowY = snapshot.overflowY;
      document.body.style.touchAction = snapshot.touchAction;
      document.documentElement.style.overscrollBehaviorY = snapshot.overscrollBehaviorY;
      bodySnapshot = null;
    }
  }

  function updateStageFromScroll() {
    const rect = section.getBoundingClientRect();
    const viewportHeight = window.innerHeight;
    const progress = clamp((viewportHeight - rect.top) / (viewportHeight + rect.height), 0, 1);
    const currentStage = getStageFromProgress(progress);

    maxReachedStage = Math.max(maxReachedStage, currentStage);
    section.dataset.stage = String(maxReachedStage);

    if (!isSectionLocked && maxReachedStage < 3 && isFullyVisible(rect, viewportHeight)) {
      lockSection();
    }

    if (isSectionLocked) {
      if (maxReachedStage >= 3) {
        unlockSection();
        return;
      }
    }
  }

  function scheduleUpdate() {
    if (scrollRaf) return;
    scrollRaf = requestAnimationFrame(() => {
      scrollRaf = null;
      updateStageFromScroll();
    });
  }

  function paintFromInput(delta) {
    if (!isSectionLocked || maxReachedStage >= 3) return;
    if (delta <= 0) return;

    paintProgress = clamp(paintProgress + (delta / 900), 0, 1);
    const currentStage = getStageFromProgress(paintProgress);
    maxReachedStage = Math.max(maxReachedStage, currentStage);
    section.dataset.stage = String(maxReachedStage);

    if (maxReachedStage >= 3) {
      unlockSection();
    }
  }

  window.addEventListener('scroll', scheduleUpdate, { passive: true });
  window.addEventListener('resize', scheduleUpdate, { passive: true });
  window.addEventListener('orientationchange', scheduleUpdate, { passive: true });

  window.addEventListener('wheel', (event) => {
    if (!isSectionLocked) return;

    if (event.deltaY < 0) {
      unlockSection();
      return;
    }

    event.preventDefault();

    if (event.deltaY > 0) {
      paintFromInput(event.deltaY);
    }
  }, { passive: false });

  window.addEventListener('touchstart', (event) => {
    if (!event.touches || !event.touches.length) return;
    touchStartY = event.touches[0].clientY;
  }, { passive: true });

  window.addEventListener('touchmove', (event) => {
    if (!isSectionLocked || maxReachedStage >= 3) return;
    if (!event.touches || !event.touches.length) return;

    const currentY = event.touches[0].clientY;
    const deltaY = touchStartY == null ? 0 : touchStartY - currentY;

    if (deltaY < 0) {
      unlockSection();
      touchStartY = currentY;
      return;
    }

    event.preventDefault();

    if (deltaY > 0) {
      paintFromInput(deltaY);
    }

    touchStartY = currentY;
  }, { passive: false });

  window.addEventListener('touchend', () => {
    touchStartY = null;
  }, { passive: true });

  updateStageFromScroll();
}


(function () {

    const statsSection = document.querySelector('.stats-slider');
    const mock = document.querySelector('.stats-mock');
    const cardsEl = document.querySelector('.stats-cards');
    const dotEls = Array.from(document.querySelectorAll('.stats-pagination span'));
    const btnLeft = document.querySelector('.stats-arrow--left');
    const btnRight = document.querySelector('.stats-arrow--right');

    if (!statsSection || !mock || !cardsEl || !dotEls.length) return;

    const AUTO_PLAY_MS = 6000;
    const COUNT_DURATION = 1400;

    const slides = dotEls.map((span) => ({
      tip: span.dataset.tip || '',
      solo: Number.parseInt(span.dataset.solo || '0', 10) || 0,
      winduu: Number.parseInt(span.dataset.winduu || '0', 10) || 0,
    }));

    let current   = 0;
    let animating = false;
    let autoplayTimer = null;
    let progressFrame = null;
    let isVisible = false;

    // Clip wrapper
    const clip = document.createElement('div');
    clip.className = 'stats-clip';
    cardsEl.parentNode.insertBefore(clip, cardsEl);
    clip.appendChild(cardsEl);

    function setBarTransition(container, value) {
      container.querySelectorAll('.stat-bar__fill, .stat-bar__dot').forEach((el) => {
        el.style.transition = value;
      });
    }

    function formatPercentage(value, isFinal) {
      return String(isFinal ? Math.round(value) : Math.floor(value));
    }

    function cancelCount(valueEl) {
      if (valueEl && valueEl._countRaf) {
        cancelAnimationFrame(valueEl._countRaf);
        valueEl._countRaf = null;
      }
    }

    function startCount(valueEl, target) {
      if (!valueEl) return;

      cancelCount(valueEl);

    const duration = COUNT_DURATION;
    const startTime = performance.now();

    valueEl.textContent = '0%';

    function tick(now) {
      const progress = Math.min((now - startTime) / duration, 1);
      const rawValue = progress * target;
      valueEl.textContent = `${formatPercentage(rawValue, progress >= 1)}%`;

      if (progress < 1) {
        valueEl._countRaf = requestAnimationFrame(tick);
      } else {
        valueEl.textContent = `${formatPercentage(target, true)}%`;
        valueEl._countRaf = null;
      }
    }

    valueEl._countRaf = requestAnimationFrame(tick);
  }

  function setCardState(container, data, mode) {
    const cards = [
      {
        card: container.querySelector('.stat-card--light'),
        target: data.solo,
      },
      {
        card: container.querySelector('.stat-card--dark'),
        target: data.winduu,
      },
    ];

    cards.forEach(({ card, target }) => {
      if (!card) return;

      const heading = card.querySelector('h3');
      const valueEl = card.querySelector('.stat-value');
      const fillEl = card.querySelector('.stat-bar__fill');
      const dotEl = card.querySelector('.stat-bar__dot');

      if (heading) {
        heading.textContent = data.tip;
      }

      cancelCount(valueEl);

      if (mode === 'zero') {
        if (valueEl) valueEl.textContent = '0%';
        if (fillEl) {
          fillEl.style.transition = 'none';
          fillEl.style.width = '0%';
        }
        if (dotEl) {
          dotEl.style.transition = 'none';
          dotEl.style.left = '0%';
        }
        return;
      }

      if (mode === 'final') {
        if (valueEl) valueEl.textContent = `${target}%`;
        if (fillEl) fillEl.style.width = `${target}%`;
        if (dotEl) dotEl.style.left = `${target}%`;
      }
    });
  }

  function animateCurrentValues(container, data) {
    setCardState(container, data, 'zero');
    container.getBoundingClientRect();

    requestAnimationFrame(() => {
      const cards = [
        {
          card: container.querySelector('.stat-card--light'),
          target: data.solo,
        },
        {
          card: container.querySelector('.stat-card--dark'),
          target: data.winduu,
        },
      ];

      cards.forEach(({ card, target }) => {
        if (!card) return;

        const valueEl = card.querySelector('.stat-value');
        const fillEl = card.querySelector('.stat-bar__fill');
        const dotEl = card.querySelector('.stat-bar__dot');

        if (fillEl) fillEl.style.transition = '';
        if (dotEl) dotEl.style.transition = '';

        startCount(valueEl, target);

        if (fillEl) fillEl.style.width = `${target}%`;
        if (dotEl) dotEl.style.left = `${target}%`;
      });
    });
  }

  function snapshot(data) {
    const el = cardsEl.cloneNode(true);
    setBarTransition(el, 'none');
    setCardState(el, data, 'final');
    return el;
  }

  function resetProgress() {
    if (progressFrame) {
      cancelAnimationFrame(progressFrame);
      progressFrame = null;
    }

    if (autoplayTimer) {
      clearTimeout(autoplayTimer);
      autoplayTimer = null;
    }

    dotEls.forEach((dot) => {
      dot.classList.remove('is-active');
      dot.style.setProperty('--stats-progress', '0');
    });
  }

  function playProgress(activeIndex) {
    resetProgress();

    const activeDot = dotEls[activeIndex];
    if (!activeDot) return;

    activeDot.classList.add('is-active');
    activeDot.style.setProperty('--stats-progress', '0');
    activeDot.getBoundingClientRect();

    progressFrame = requestAnimationFrame(() => {
      activeDot.style.setProperty('--stats-progress', '1');
      autoplayTimer = window.setTimeout(() => {
        autoplayTimer = null;
        if (!isVisible) return;
        slideTo((current + 1) % slides.length, 'right');
      }, AUTO_PLAY_MS);
    });
  }

  function slideTo(nextIndex, direction) {
    if (animating) return;
    animating = true;

    resetProgress();

    const nextData = slides[nextIndex];

    setBarTransition(cardsEl, 'none');

    const outgoing = snapshot(slides[current]);
    const incoming = snapshot(nextData);

    clip.style.height   = clip.offsetHeight + 'px';
    clip.style.overflow = 'hidden';

    const track = document.createElement('div');
    track.style.cssText = `
      position: absolute;
      top: 0; left: 0;
      display: flex;
      width: 200%;
      will-change: transform;
      pointer-events: none;
    `;

    if (direction === 'right') {
      track.appendChild(outgoing);
      track.appendChild(incoming);
      track.style.transform = 'translateX(0%)';
    } else {
      track.appendChild(incoming);
      track.appendChild(outgoing);
      track.style.transform = 'translateX(-50%)';
    }

    track.querySelectorAll('.stats-cards').forEach(c => {
      c.style.width        = '50%';
      c.style.flexShrink   = '0';
      c.style.marginBottom = '0';
    });

    cardsEl.style.visibility = 'hidden';
    clip.appendChild(track);

    track.getBoundingClientRect();

    track.style.transition = 'transform 0.52s cubic-bezier(0.4, 0, 0.2, 1)';
    track.style.transform  = direction === 'right' ? 'translateX(-50%)' : 'translateX(0%)';

    track.addEventListener('transitionend', () => {
      setCardState(cardsEl, nextData, 'zero');
      cardsEl.getBoundingClientRect();

      cardsEl.style.visibility = '';
      clip.style.overflow      = '';
      clip.style.height        = '';
      clip.removeChild(track);

      cardsEl.getBoundingClientRect();

      setBarTransition(cardsEl, '');

      animateCurrentValues(cardsEl, nextData);

      dotEls.forEach((d, i) => d.classList.toggle('is-active', i === nextIndex));
      current   = nextIndex;
      animating = false;

      if (isVisible) {
        playProgress(current);
      }

    }, { once: true });
  }

  btnRight.addEventListener('click', () => {
    slideTo((current + 1) % slides.length, 'right');
  });

  btnLeft.addEventListener('click', () => {
    slideTo((current - 1 + slides.length) % slides.length, 'left');
  });

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      isVisible = entry.isIntersecting;

      if (entry.isIntersecting) {
        if (cardsEl.dataset.statsReady !== 'true') {
          cardsEl.dataset.statsReady = 'true';
          setCardState(cardsEl, slides[current], 'zero');
          animateCurrentValues(cardsEl, slides[current]);
        }

        playProgress(current);
      } else {
        resetProgress();
      }
    });
  }, { threshold: 0.3 });

  observer.observe(statsSection);

  // Init
  (function init() {
    setBarTransition(cardsEl, 'none');
    setCardState(cardsEl, slides[current], 'zero');
    cardsEl.getBoundingClientRect();
    setBarTransition(cardsEl, '');
    dotEls.forEach((d, i) => d.classList.toggle('is-active', i === current));
  })();

})();

// --- Noticias interactivas ---
(function () {
    const grid = document.querySelector('.noticias-grid');
    if (!grid) return;

    const cards = Array.from(grid.querySelectorAll('.noticia-card'));
    const newsModal = document.querySelector('[data-news-modal]');
    const newsModalPanels = newsModal ? Array.from(newsModal.querySelectorAll('[data-news-modal-panel]')) : [];

    function setModalBodyState(isOpen) {
      document.body.classList.toggle('has-site-modal-open', isOpen);
      document.body.style.overflow = isOpen ? 'hidden' : '';
    }

    function openNewsModal(index) {
      if (!newsModal) return;

      const targetIndex = String(index);
      let hasActivePanel = false;

      newsModalPanels.forEach((panel) => {
        const isActive = panel.getAttribute('data-news-modal-panel') === targetIndex;
        panel.classList.toggle('is-active', isActive);
        if (isActive) hasActivePanel = true;
      });

      if (!hasActivePanel && newsModalPanels[0]) {
        newsModalPanels[0].classList.add('is-active');
      }

      newsModal.classList.add('is-open');
      newsModal.setAttribute('aria-hidden', 'false');
      setModalBodyState(true);
    }

    function closeNewsModal() {
      if (!newsModal) return;
      newsModal.classList.remove('is-open');
      newsModal.setAttribute('aria-hidden', 'true');
      newsModalPanels.forEach((panel) => panel.classList.remove('is-active'));
      setModalBodyState(false);
    }

    // Captura las posiciones actuales de todas las cards
    function snapRects() {
        return cards.map(c => c.getBoundingClientRect());
    }

    // FLIP: anima las cards desde sus posiciones anteriores hasta las nuevas
    function playFlip(prevRects) {
        requestAnimationFrame(() => {
            cards.forEach((c, i) => {
                const prev = prevRects[i];
                const next = c.getBoundingClientRect();
                const dx = prev.left - next.left;
                const dy = prev.top  - next.top;
                if (Math.abs(dx) < 1 && Math.abs(dy) < 1) return;

                c.style.transition = 'none';
                c.style.transform  = `translate(${dx}px, ${dy}px)`;
                c.getBoundingClientRect(); // fuerza reflow
                c.style.transition = 'transform 0.42s cubic-bezier(0.4, 0, 0.2, 1)';
                c.style.transform  = '';
                c.addEventListener('transitionend', () => {
                    c.style.transition = '';
                    c.style.transform  = '';
                }, { once: true });
            });
        });
    }

    function clearPanelInlineState(panel) {
      if (!panel) return;

      if (panel.__revealRafId) {
        cancelAnimationFrame(panel.__revealRafId);
        panel.__revealRafId = null;
      }

      if (panel.__revealTransitionEnd) {
        panel.removeEventListener('transitionend', panel.__revealTransitionEnd);
        panel.__revealTransitionEnd = null;
      }

      panel.style.transition = '';
      panel.style.opacity = '';
      panel.style.transform = '';
      panel.style.display = '';
    }

    function clearAllPanelsInlineState() {
      cards.forEach((card) => clearPanelInlineState(card.querySelector('.noticia-card__panel')));
    }

    // Muestra el panel con fade + slide desde la derecha
    function revealPanel(card) {
      const panel = card.querySelector('.noticia-card__panel');
      if (!panel) return;

      clearPanelInlineState(panel);

      panel.__revealRafId = requestAnimationFrame(() => {
        panel.__revealRafId = null;

        // El display lo controla CSS con .is-active; evitamos fijarlo por JS para no desincronizar estados.
        panel.style.opacity = '0';
        panel.style.transform = 'translateX(14px)';
        panel.style.transition = 'none';
        panel.getBoundingClientRect();

        panel.style.transition = 'opacity 0.32s ease 0.18s, transform 0.32s ease 0.18s';
        panel.style.opacity = '1';
        panel.style.transform = 'translateX(0)';

        const onTransitionEnd = () => {
          clearPanelInlineState(panel);
        };

        panel.__revealTransitionEnd = onTransitionEnd;
        panel.addEventListener('transitionend', onTransitionEnd, { once: true });
      });
    }

    function openCard(card) {
        const mobile = window.matchMedia('(max-width: 768px)').matches;

      clearAllPanelsInlineState();

        // Snapshot antes de cambiar el DOM
        const prev = snapRects();

        // Aplica cambios de clases y reordenación DOM
        grid.classList.add('is-open');
        cards.forEach(c => c.classList.remove('is-active'));
        card.classList.add('is-active');

        if (!mobile) {
            let secundarias = grid.querySelector('.noticias-secundarias');
            if (!secundarias) {
                secundarias = document.createElement('div');
                secundarias.classList.add('noticias-secundarias');
                grid.appendChild(secundarias);
            }
            cards.forEach(c => {
                if (!c.classList.contains('is-active')) secundarias.appendChild(c);
            });
            grid.insertBefore(card, secundarias);
        }

        playFlip(prev);
        revealPanel(card);
    }

    function closeGrid() {
      clearAllPanelsInlineState();

        const prev = snapRects();

        grid.classList.remove('is-open');
        cards.forEach(c => {
            c.classList.remove('is-active');
            grid.appendChild(c);
        });
        const sec = grid.querySelector('.noticias-secundarias');
        if (sec) sec.remove();

        playFlip(prev);
    }

    cards.forEach(card => {
        card.addEventListener('click', function (e) {
            if (e.target.closest('.noticia-card__close')) return;
            if (e.target.closest('[data-news-modal-open], .noticia-card__panel-link, .noticia-card__link')) return;
            if (this.classList.contains('is-active')) return;
            openCard(this);
        });
    });

    grid.addEventListener('click', e => {
      const modalTrigger = e.target.closest('[data-news-modal-open], .noticia-card__panel-link');
      if (modalTrigger) {
        e.preventDefault();

        const triggerCard = modalTrigger.closest('.noticia-card');
        if (triggerCard && !triggerCard.classList.contains('is-active')) {
          openCard(triggerCard);
        }

        const indexFromAttr = modalTrigger.getAttribute('data-news-modal-open');
        const fallbackIndex = triggerCard ? triggerCard.getAttribute('data-index') : '0';
        openNewsModal(indexFromAttr ?? fallbackIndex ?? '0');
        return;
      }

        if (e.target.closest('.noticia-card__close')) closeGrid();
    });

    if (newsModal) {
      newsModal.addEventListener('click', (e) => {
        if (e.target.closest('[data-news-modal-close]')) {
          e.preventDefault();
          closeNewsModal();
        }
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && newsModal.classList.contains('is-open')) {
          closeNewsModal();
        }
      });
    }
})();


