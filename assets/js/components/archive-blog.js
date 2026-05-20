function initBlogArchiveStickyHeader() {
  const header = document.querySelector('.blog-archive__header');
  const siteContent = document.querySelector('.site-content');

  if (!header || !siteContent) return;

  let ticking = false;

  function update() {
    const siteContentBottom = siteContent.getBoundingClientRect().bottom;
    const revealDistance = window.innerHeight - siteContentBottom;

    if (revealDistance > 0) {
      const headerHeight = header.offsetHeight;
      const offset = Math.min(revealDistance, headerHeight);
      header.style.transform = `translateY(-${offset}px)`;
    } else {
      header.style.transform = '';
    }

    ticking = false;
  }

  window.addEventListener('scroll', function () {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(update);
  }, { passive: true });

  update();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initBlogArchiveStickyHeader);
} else {
  initBlogArchiveStickyHeader();
}
