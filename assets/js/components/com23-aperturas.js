document.addEventListener("DOMContentLoaded", () => {
  const carousels = document.querySelectorAll(".js-com23-aperturas");
  if (!carousels.length) return;

  carousels.forEach((carousel) => {
    const track = carousel.querySelector(".js-com23-track");
    const prev = carousel.querySelector(".js-com23-prev");
    const next = carousel.querySelector(".js-com23-next");
    const dotsContainer = carousel.parentElement?.querySelector(".js-com23-dots");
    let dots = [];
    const cards = Array.from(track?.querySelectorAll(".js-com23-card") || []);

    if (!track || !cards.length) return;

    let rafId = null;
    let pageCount = 1;
    let cardsPerPage = 1;

    const getGap = () => {
      const styles = window.getComputedStyle(track);
      const gapValue = styles.columnGap || styles.gap || "0";
      return Number.parseFloat(gapValue) || 0;
    };

    const getStep = () => {
      const firstCard = cards[0];
      if (!firstCard) return 1;
      return firstCard.getBoundingClientRect().width + getGap();
    };

    const getMaxScrollLeft = () =>
      Math.max(0, track.scrollWidth - track.clientWidth);

    const getCardsPerPage = () => {
      const step = getStep();
      if (step <= 0) return 1;
      const visible = Math.round((track.clientWidth + getGap()) / step);
      return Math.max(1, visible);
    };

    const getPageStep = () => {
      const step = getStep();
      return step * cardsPerPage;
    };

    const getCurrentIndex = () => {
      const pageStep = getPageStep();
      if (pageStep <= 0) return 0;
      const raw = Math.round(track.scrollLeft / pageStep);
      return Math.max(0, Math.min(pageCount - 1, raw));
    };

    const getPageCount = () => {
      cardsPerPage = getCardsPerPage();
      const pages = Math.ceil(cards.length / cardsPerPage);
      return Math.max(1, pages);
    };

    const bindDotEvents = () => {
      dots.forEach((dot) => {
        dot.addEventListener("click", () => {
          const index = Number.parseInt(dot.getAttribute("data-index") || "0", 10);
          goToIndex(index);
        });
      });
    };

    const renderDots = (count) => {
      if (!dotsContainer) return;

      if (count <= 1) {
        dotsContainer.innerHTML = "";
        dotsContainer.hidden = true;
        dots = [];
        return;
      }

      dotsContainer.hidden = false;
      dotsContainer.innerHTML = "";

      for (let i = 0; i < count; i += 1) {
        const dot = document.createElement("button");
        dot.type = "button";
        dot.className = "COM23-Aperturas__dot js-com23-dot";
        dot.setAttribute("data-index", String(i));
        dot.setAttribute("aria-label", `Ir a página ${i + 1}`);
        dot.setAttribute("aria-pressed", i === 0 ? "true" : "false");

        const progress = document.createElement("span");
        progress.className = "COM23-Aperturas__dot-progress";
        dot.appendChild(progress);

        dotsContainer.appendChild(dot);
      }

      dots = Array.from(dotsContainer.querySelectorAll(".js-com23-dot"));
      bindDotEvents();
    };

    const setDotState = (activeIndex) => {
      dots.forEach((dot, index) => {
        const isActive = index === activeIndex;
        dot.classList.toggle("is-active", isActive);
        dot.setAttribute("aria-pressed", isActive ? "true" : "false");
      });
    };

    const updateControls = () => {
      const nextPageCount = getPageCount();
      if (nextPageCount !== pageCount) {
        pageCount = nextPageCount;
        renderDots(pageCount);
      }

      const currentIndex = getCurrentIndex();
      const showPrev = pageCount > 1 && currentIndex > 0;
      const showNext = pageCount > 1 && currentIndex < pageCount - 1;

      if (prev) {
        prev.disabled = !showPrev;
        prev.hidden = !showPrev;
        prev.style.display = showPrev ? "inline-flex" : "none";
        prev.setAttribute("aria-hidden", showPrev ? "false" : "true");
      }
      if (next) {
        next.disabled = !showNext;
        next.hidden = !showNext;
        next.style.display = showNext ? "inline-flex" : "none";
        next.setAttribute("aria-hidden", showNext ? "false" : "true");
      }

      setDotState(currentIndex);
    };

    const goToIndex = (index) => {
      const pageStep = getPageStep();
      const maxScrollLeft = getMaxScrollLeft();
      const boundedIndex = Math.max(0, Math.min(pageCount - 1, index));
      track.scrollTo({
        left: Math.min(boundedIndex * pageStep, maxScrollLeft),
        behavior: "smooth",
      });
    };

    prev?.addEventListener("click", () => {
      goToIndex(getCurrentIndex() - 1);
    });

    next?.addEventListener("click", () => {
      goToIndex(getCurrentIndex() + 1);
    });

    track.addEventListener(
      "scroll",
      () => {
        if (rafId) window.cancelAnimationFrame(rafId);
        rafId = window.requestAnimationFrame(updateControls);
      },
      { passive: true }
    );

    track.addEventListener("keydown", (event) => {
      if (event.key === "ArrowRight") {
        event.preventDefault();
        goToIndex(getCurrentIndex() + 1);
      } else if (event.key === "ArrowLeft") {
        event.preventDefault();
        goToIndex(getCurrentIndex() - 1);
      }
    });

    window.addEventListener("resize", updateControls);
    pageCount = getPageCount();
    renderDots(pageCount);
    updateControls();
  });
});
