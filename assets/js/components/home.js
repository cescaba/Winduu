document.addEventListener('DOMContentLoaded', function () {
  initSiteLoader();
  initHomeMetrics();
  initCajasVentajasHome();
  initCom04AislamientoToggle();
});

function initSiteLoader() {
  const loader = document.querySelector('.js-site-loader');
  if (!loader) return;

  if (sessionStorage.getItem('loaderShown')) {
    loader.style.display = 'none';
    return;
  }

  function hideLoader() {
    loader.classList.add('is-hidden');
    sessionStorage.setItem('loaderShown', 'true');
    setTimeout(() => {
      loader.style.display = 'none';
    }, 700);
  }

  if (document.readyState === 'complete') {
    hideLoader();
  } else {
    window.addEventListener('load', hideLoader);
  }
}

function initHomeMetrics() {
  const items = document.querySelectorAll('.com-metrics__value');
  if (!items.length) return;

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        const el = entry.target;
        if (entry.isIntersecting) {
          startCount(el);
        } else {
          resetCount(el);
        }
      });
    },
    { threshold: 0.3 }
  );

  items.forEach((el) => {
    setupMetricDisplay(el);
    resetCount(el);
    observer.observe(el);
  });
}

function startCount(el) {
  cancelCount(el);
  const { target, decimals } = getCountConfig(el);
  const numberEl = getMetricNumberElement(el);
  if (!numberEl) return;
  const duration = 720;
  const startTime = performance.now();

  function tick(now) {
    const progress = Math.min((now - startTime) / duration, 1);
    const rawValue = progress * target;
    const valueText = formatCountValue(rawValue, decimals, progress >= 1);
    numberEl.textContent = valueText;
    if (progress < 1) {
      el._countRaf = requestAnimationFrame(tick);
    } else {
      numberEl.textContent = formatCountValue(target, decimals, true);
      el._countRaf = null;
    }
  }

  numberEl.textContent = formatCountValue(0, decimals, false);
  el._countRaf = requestAnimationFrame(tick);
}

function resetCount(el) {
  cancelCount(el);
  const numberEl = getMetricNumberElement(el);
  const { decimals } = getCountConfig(el);
  if (!numberEl) return;
  numberEl.textContent = formatCountValue(0, decimals, false);
}

function cancelCount(el) {
  if (el._countRaf) {
    cancelAnimationFrame(el._countRaf);
    el._countRaf = null;
  }
}

function getCountConfig(el) {
  const rawCount = String(el.dataset.count || '0').trim();
  const normalized = rawCount.replace(',', '.');
  const target = Number.parseFloat(normalized);
  const decimals = normalized.includes('.') ? (normalized.split('.')[1] || '').length : 0;

  return {
    target: Number.isFinite(target) ? target : 0,
    decimals: Math.max(0, decimals),
  };
}

function formatCountValue(value, decimals, isFinal) {
  if (decimals > 0) {
    const factor = Math.pow(10, decimals);
    const rounded = Math.round(value * factor) / factor;
    return rounded.toFixed(decimals);
  }

  if (isFinal) {
    return String(Math.round(value));
  }

  return String(Math.floor(value));
}

function setupMetricDisplay(el) {
  if (el.dataset.metricDisplayReady === 'true') return;

  const { target, decimals } = getCountConfig(el);
  const suffix = el.dataset.suffix || '';
  const finalValue = formatCountValue(target, decimals, true);
  const widthChars = Math.max(finalValue.length, 1);

  el.textContent = '';
  el.style.setProperty('--com-metrics-number-width', `${widthChars}ch`);

  const number = document.createElement('span');
  number.className = 'com-metrics__number';
  number.textContent = formatCountValue(0, decimals, false);
  el.appendChild(number);

  if (suffix) {
    const suffixEl = document.createElement('span');
    suffixEl.className = 'com-metrics__suffix';
    suffixEl.textContent = suffix;
    el.appendChild(suffixEl);
  }

  el.dataset.metricDisplayReady = 'true';
}

function getMetricNumberElement(el) {
  return el.querySelector('.com-metrics__number');
}

function initCajasVentajasHome() {
  const section = document.querySelector('.cajas-ventajas-home');
  if (!section) return;

  const detailBlock = section.querySelector('.cajas-ventajas-home__detail');
  const detailTag = detailBlock ? detailBlock.querySelector('.cajas-ventajas-home__detail-tag') : null;
  const detailText = detailBlock ? detailBlock.querySelector('.cajas-ventajas-home__detail-text') : null;
  const detailIcon = detailBlock ? detailBlock.querySelector('.cajas-ventajas-home__detail-icon') : null;
  const mobileDetails = section.querySelectorAll('.cajas-ventajas-home__detail_movil');
  const cards = section.querySelectorAll('.cajas-ventajas-home__card');
  if (!cards.length || !detailTag || !detailText || !detailIcon) return;

  function setActive(card) {
    cards.forEach((item) => item.classList.remove('is-active'));
    card.classList.add('is-active');
    const activeTitle = card.dataset.title || '';
    const activeDetail = card.dataset.detail || card.dataset.text || '';

    detailTag.textContent = activeTitle;
    detailText.textContent = activeDetail;
    const cardIcon = card.querySelector('.cajas-ventajas-home__icon');
    detailIcon.innerHTML = cardIcon ? cardIcon.innerHTML : '';

    if (mobileDetails.length) {
      mobileDetails.forEach((detail) => {
        const textEl = detail.querySelector('.cajas-ventajas-home__detail-text');
        if (!textEl) return;
        if (detail.dataset.title === activeTitle) {
          detail.classList.add('is-active');
          textEl.textContent = activeDetail;
        } else {
          detail.classList.remove('is-active');
          textEl.textContent = '';
        }
      });
    }
  }

  cards.forEach((card) => {
    card.addEventListener('click', function () {
      setActive(card);
    });
  });

  const initial = section.querySelector('.cajas-ventajas-home__card.is-active') || cards[0];
  if (initial) setActive(initial);
}

function initCom04AislamientoToggle() {
  const sections = document.querySelectorAll('.com04-aislamiento-section');
  if (!sections.length) return;

  sections.forEach((section) => {
    const toggleBtn = section.querySelector('.js-com04-view-toggle');
    const mediaDuplicate = section.querySelector('.com04-aislamiento-section__media-duplicate');
    const contentContainer = section.querySelector('.container');
    if (!toggleBtn || !mediaDuplicate) return;

    let isMediaMode = false;

    function syncMode() {
      section.classList.toggle('is-media-mode', isMediaMode);
      toggleBtn.setAttribute('aria-pressed', isMediaMode ? 'true' : 'false');
      toggleBtn.setAttribute(
        'aria-label',
        isMediaMode ? 'Mostrar texto y botón' : 'Mostrar vista de imagen'
      );
      mediaDuplicate.setAttribute('aria-hidden', isMediaMode ? 'false' : 'true');
      if (contentContainer) {
        contentContainer.setAttribute('aria-hidden', isMediaMode ? 'true' : 'false');
      }
    }

    toggleBtn.addEventListener('click', function (event) {
      event.preventDefault();
      isMediaMode = !isMediaMode;
      syncMode();
    });

    syncMode();
  });
}
