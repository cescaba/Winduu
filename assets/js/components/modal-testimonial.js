document.addEventListener('DOMContentLoaded', function () {
  var modal = document.getElementById('modal-testimonial');
  if (!modal) return;
  var openModalSelector = '.modal-plus-control.is-open, .com14-modal-solicitar-catalogo.is-open, .modal-prestaciones.is-open, .modal-testimonial.is-open, .com08-store-locator__compare-modal.is-open';

  function syncGlobalModalState() {
    var hasOpenModal = !!document.querySelector(openModalSelector);
    document.body.classList.toggle('has-site-modal-open', hasOpenModal);
    document.body.style.overflow = hasOpenModal ? 'hidden' : '';
  }

  function openModal() {
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    syncGlobalModalState();
  }

  function closeModal() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    syncGlobalModalState();
  }

  document.querySelectorAll('.COM04-testimonial-card__button').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      var card = btn.closest('.COM04-testimonial-card');
      var ratingRaw = card ? card.getAttribute('data-rating') : null;
      var rating = ratingRaw ? parseFloat(ratingRaw) : null;

      if (rating !== null && !isNaN(rating)) {
        populateModalRating(rating);
      }
      populateModalContent(card);
      openModal();
    });
  });

  function populateModalContent(card) {
    if (!card) return;
    var title = card.querySelector('.COM04-testimonial-card__title');
    var desc = card.querySelector('.COM04-testimonial-card__description');
    var longDesc = card.getAttribute('data-long-description');
    var author = card.querySelector('.COM04-testimonial-card__footer-left .COM04-testimonial-card__author');
    var date = card.querySelector('.COM04-testimonial-card__footer-left .COM04-testimonial-card__date');

    var titleEl = modal.querySelector('.modal-testimonial__title');
    var textEl = modal.querySelector('.modal-testimonial__text');
    var authorEl = modal.querySelector('.modal-testimonial__author');
    var dateEl = modal.querySelector('.modal-testimonial__date');

    if (titleEl) titleEl.textContent = title ? title.textContent.trim() : '';
    if (textEl) textEl.textContent = longDesc ? longDesc.trim() : (desc ? desc.textContent.trim() : '');
    if (authorEl) authorEl.textContent = author ? author.textContent.trim() : '';
    if (dateEl) dateEl.textContent = date ? date.textContent.trim() : '';
  }

  function populateModalRating(rating) {
    var pill = modal.querySelector('.modal-testimonial__rating-value');
    if (pill) pill.textContent = parseFloat(rating).toFixed(1).replace(/\.0$/, '');

    var starsBox = modal.querySelector('.modal-testimonial__stars-box');
    if (!starsBox) return;
    var full = Math.floor(rating);
    var half = (rating - full) >= 0.5 ? 1 : 0;
    var empty = 5 - full - half;

    var html = '';
    for (var i = 0; i < full; i++) {
      html += '<span class="star star--filled"><svg width="16" height="16" viewBox="0 0 22 22" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M11 0L13.4697 8.14322H22L15.2651 13.1716L17.7349 21.3148L11 16.2864L4.26512 21.3148L6.73488 13.1716L0 8.14322H8.53035L11 0Z"/></svg></span>';
    }
    if (half) {
      html += '<span class="star star--half">';
      html += '<span class="star__empty"><svg width="16" height="16" viewBox="0 0 22 22" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M11 0L13.4697 8.14322H22L15.2651 13.1716L17.7349 21.3148L11 16.2864L4.26512 21.3148L6.73488 13.1716L0 8.14322H8.53035L11 0Z"/></svg></span>';
      html += '<span class="star__fill"><svg width="16" height="16" viewBox="0 0 22 22" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M11 0L13.4697 8.14322H22L15.2651 13.1716L17.7349 21.3148L11 16.2864L4.26512 21.3148L6.73488 13.1716L0 8.14322H8.53035L11 0Z"/></svg></span>';
      html += '</span>';
    }
    for (var j = 0; j < empty; j++) {
      html += '<span class="star star--empty"><svg width="16" height="16" viewBox="0 0 22 22" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M11 0L13.4697 8.14322H22L15.2651 13.1716L17.7349 21.3148L11 16.2864L4.26512 21.3148L6.73488 13.1716L0 8.14322H8.53035L11 0Z"/></svg></span>';
    }

    starsBox.innerHTML = html;
  }

  modal.querySelectorAll('[data-modal-close]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      closeModal();
    });
  });

  window.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeModal();
  });

  var dialog = modal.querySelector('.modal-testimonial__dialog');
  if (dialog) dialog.addEventListener('click', function (e) { e.stopPropagation(); });

  var overlay = modal.querySelector('.modal-testimonial__overlay');
  if (overlay) overlay.addEventListener('click', closeModal);
});
