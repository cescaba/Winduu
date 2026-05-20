(() => {
  // ========= Helpers =========
  const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));
  const $ = (sel, ctx = document) => ctx.querySelector(sel);

  const getHeaderOffset = () => {
    return 120; // Extra offset to account for sticky header and nav
  };

  const smoothScrollTo = (id) => {
    const el = document.getElementById(id);
    if (!el) return;

    const y =
      el.getBoundingClientRect().top + window.scrollY - getHeaderOffset();
    window.scrollTo({ top: y, behavior: "smooth" });
  };

  // ========= NAV pills =========
  const pills = $$(".solar-pill");
  const sections = $$(".solar-section[data-section]");

  const setActivePill = (sectionName) => {
    pills.forEach((p) => {
      const isActive = p.dataset.target === sectionName;
      p.classList.toggle("is-active", isActive);
      if (isActive) {
        p.setAttribute("aria-current", "true");
      } else {
        p.removeAttribute("aria-current");
      }
    });
  };

  pills.forEach((pill) => {
    pill.addEventListener("click", (e) => {
      e.preventDefault();
      const target = pill.dataset.target;
      if (!target) return;

      setActivePill(target);
      smoothScrollTo(target);
    });
  });

  const headers = $$('.solar-section__header');
  if (headers.length) {
    const navContainer = document.querySelector('.solar-nav-sticky-container');
    const stickyTop = 50;

    const getTriggerLine = () => {
      const navHeight = navContainer ? navContainer.offsetHeight : 60;
      return stickyTop + navHeight;
    };

    const updateActivePill = () => {
      const triggerLine = getTriggerLine();
      let activeSection = null;

      headers.forEach(header => {
        const rect = header.getBoundingClientRect();
        if (rect.top <= triggerLine) {
          activeSection = header.closest('[data-section]');
        }
      });

      const name = activeSection
        ? activeSection.getAttribute('data-section')
        : sections[0]?.getAttribute('data-section');

      if (name) setActivePill(name);
    };

    window.addEventListener('scroll', updateActivePill, { passive: true });
    updateActivePill();
  }

  // ========= Tabs Mosquiteras =========
  const mosqImg = $("[data-mosq-image]");
  const mosqTabs = $$("[data-mosq-tab]");

  const setActiveTab = (btn) => {
    mosqTabs.forEach((t) => {
      const active = t === btn;
      t.classList.toggle("is-active", active);
      t.setAttribute("aria-selected", active ? "true" : "false");
    });
  };

  const swapImageWithFade = (newSrc) => {
    if (!mosqImg || !newSrc) return;

    mosqImg.classList.add("is-fading");

    window.setTimeout(() => {
      mosqImg.src = newSrc;

      const done = () => {
        mosqImg.classList.remove("is-fading");
        mosqImg.removeEventListener("load", done);
      };
      mosqImg.addEventListener("load", done);

      window.setTimeout(() => mosqImg.classList.remove("is-fading"), 250);
    }, 140);
  };

  mosqTabs.forEach((btn) => {
    btn.addEventListener("click", () => {
      setActiveTab(btn);
      const img = btn.getAttribute("data-img");
      swapImageWithFade(img);
    });
  });
})();


// ========= Solar Hero View Toggle (mobile only) =========
function initSolarHeroToggle() {
  const hero = document.querySelector('.solar-hero');
  if (!hero) return;

  const toggleBtn = hero.querySelector('.js-solar-hero-view-toggle');
  const heroBox = hero.querySelector('.solar-hero__box');
  const mediaDuplicate = hero.querySelector('.solar-hero__media-duplicate');
  if (!toggleBtn || !heroBox || !mediaDuplicate) return;

  let isMediaMode = false;

  function syncMode() {
    hero.classList.toggle('is-media-mode', isMediaMode);
    toggleBtn.setAttribute('aria-pressed', isMediaMode ? 'true' : 'false');
    toggleBtn.setAttribute(
      'aria-label',
      isMediaMode ? 'Mostrar texto' : 'Mostrar vista de imagen'
    );
    heroBox.setAttribute('aria-hidden', isMediaMode ? 'true' : 'false');
    mediaDuplicate.setAttribute('aria-hidden', isMediaMode ? 'false' : 'true');
  }

  toggleBtn.addEventListener('click', (event) => {
    event.preventDefault();
    isMediaMode = !isMediaMode;
    syncMode();
  });

  syncMode();
}

document.addEventListener('DOMContentLoaded', function () {
  initSolarHeroToggle();
});

document.addEventListener('DOMContentLoaded', function () {
  const pills = Array.from(document.querySelectorAll('.domotica-nav .solar-pill'));

  // Update active state and remove explicit colors using CSS
  const setActivePill = function (targetId) {
    pills.forEach(function (a) {
      if (a.dataset.target === targetId) {
        a.classList.add('is-active');
      } else {
        a.classList.remove('is-active');
      }
    });
  };

  pills.forEach(function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();

      const targetId = a.getAttribute('data-target');
      const targetSection = document.getElementById(targetId);

      if (!targetSection) return;

      // Smooth scroll to the section
      const offset = 120; // Extra offset to account for sticky header and nav
      const top = targetSection.getBoundingClientRect().top + window.scrollY - offset;

      window.scrollTo({ top: top, behavior: 'smooth' });

      // We let the observer handle the active pill update
    });
  });

  // Observer setup for scrollspy behaviour
  const sections = document.querySelectorAll('.solar-sections-wrapper .solar-section');
  if (sections.length > 0) {
    let isScrolling = false;
    let timeout = null;

    // Listen to scroll to disable observer during manual clicking? No, we can just let observer do its work.
    // It updates fast enough in most recent browsers.

    const observerOptions = {
      root: null,
      // Trigger when the section reaches the upper 50% line of the viewport
      rootMargin: '-120px 0px -80% 0px',
      threshold: 0
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          setActivePill(entry.target.id);
        }
      });
    }, observerOptions);

    sections.forEach(sec => observer.observe(sec));
  }

  // Observer to hide sticky nav at the end of FAQ
  const faqSection = document.querySelector('.solar-faq');
  const stickyContainer = document.querySelector('.solar-nav-sticky-container');

  if (faqSection && stickyContainer) {
    const hideNavObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        // If the FAQ section is intersecting or we are below it
        if (entry.isIntersecting) {
          stickyContainer.classList.add('is-hidden');
        } else {
          // If it is not intersecting, we could be above or below it.
          // If the bottom of the bounding rect is below the window top, it means the element is below us (we are scrolling down towards it)
          if (entry.boundingClientRect.top > 0) {
            stickyContainer.classList.remove('is-hidden');
          } else {
            stickyContainer.classList.add('is-hidden');
          }
        }
      });
    }, {
      root: null,
      rootMargin: '0px 0px -750px 0px', // Shrinks viewport bottom by 350px so it triggers later
      threshold: [0, 0.1]
    });

    hideNavObserver.observe(faqSection);
  }
});