document.addEventListener("DOMContentLoaded", () => {
  const hero = document.querySelector(".js-hero");
  if (!hero) return;

  const track = hero.querySelector(".hero-track");
  const originalSlides = Array.from(track?.querySelectorAll(".hero-slide") || []);
  if (!track) return;
  if (originalSlides.length < 2) return;

  const AUTO_PLAY_MS = 6000;
  const segments = Array.from(hero.querySelectorAll(".hero-slider__segment"));
  const btnPrev = hero.querySelector(".hero-nav--right");
  const btnNext = hero.querySelector(".hero-nav--left");

  const total = originalSlides.length;
  const firstClone = originalSlides[0].cloneNode(true);
  const lastClone = originalSlides[total - 1].cloneNode(true);
  firstClone.classList.add("is-clone");
  lastClone.classList.add("is-clone");
  firstClone.setAttribute("aria-hidden", "true");
  lastClone.setAttribute("aria-hidden", "true");
  track.insertBefore(lastClone, originalSlides[0]);
  track.appendChild(firstClone);

  let index = 1; // primer slide real (después del clon inicial)
  let isAnimating = false;
  let autoTimer = null;
  const transitionValue = "transform 0.55s cubic-bezier(0.4, 0, 0.2, 1)";

  const getRealIndex = () => {
    if (index === 0) return total - 1;
    if (index === total + 1) return 0;
    return index - 1;
  };

  const setAriaState = () => {
    const realIndex = getRealIndex();
    originalSlides.forEach((slide, i) => {
      const isActive = i === realIndex;
      slide.classList.toggle("is-active", isActive);
      slide.setAttribute("aria-hidden", isActive ? "false" : "true");
    });
  };

  const goTo = (nextIndex, immediate = false) => {
    index = nextIndex;
    track.style.transition = immediate ? "none" : transitionValue;
    track.style.transform = `translateX(-${index * 100}%)`;
    setAriaState();
  };

  const slideBy = (delta) => {
    if (isAnimating) return;
    isAnimating = true;
    goTo(index + delta);
  };

  const resetProgress = () => {
    segments.forEach((seg) => {
      const fill = seg.querySelector(".hero-slider__segment-fill");
      if (!fill) return;
      fill.style.transition = "none";
      fill.style.width = "0%";
      seg.classList.remove("is-active");
    });
  };

  const animateProgress = (activeIndex) => {
    resetProgress();
    segments.forEach((seg) => {
      const indexValue = parseInt(seg.dataset.index || "-1", 10);
      const fill = seg.querySelector(".hero-slider__segment-fill");
      if (!fill) return;
      if (indexValue !== activeIndex) return;

      seg.classList.add("is-active");
      void fill.offsetWidth;
      fill.style.transition = `width ${AUTO_PLAY_MS}ms linear`;
      fill.style.width = "100%";
    });
  };

  const scheduleAutoNext = () => {
    if (autoTimer) clearTimeout(autoTimer);
    autoTimer = setTimeout(() => {
      slideBy(1);
    }, AUTO_PLAY_MS);
  };

  const restartCycle = () => {
    animateProgress(getRealIndex());
    scheduleAutoNext();
  };

  const handleManualSlide = (delta) => {
    if (isAnimating) return;
    if (autoTimer) clearTimeout(autoTimer);
    slideBy(delta);
  };

  // Flecha derecha: desplazamiento visual de izquierda -> derecha
  btnNext?.addEventListener("click", () => {
    handleManualSlide(1);
  });

  btnPrev?.addEventListener("click", () => {
    handleManualSlide(-1);
  });

  segments.forEach((seg) => {
    seg.addEventListener("click", () => {
      const targetRealIndex = parseInt(seg.dataset.index || "-1", 10);
      if (targetRealIndex < 0 || targetRealIndex >= total) return;
      if (isAnimating) return;

      const currentRealIndex = getRealIndex();
      if (targetRealIndex === currentRealIndex) {
        restartCycle();
        return;
      }

      if (autoTimer) clearTimeout(autoTimer);
      const delta = targetRealIndex > currentRealIndex ? 1 : -1;
      slideBy(delta);
    });
  });

  track.addEventListener("transitionend", () => {
    if (index === 0) {
      goTo(total, true);
    } else if (index === total + 1) {
      goTo(1, true);
    }
    isAnimating = false;
    restartCycle();
  });

  goTo(index, true);
  restartCycle();

  document.addEventListener("visibilitychange", () => {
    if (document.hidden) {
      if (autoTimer) clearTimeout(autoTimer);
      return;
    }
    restartCycle();
  });
});
