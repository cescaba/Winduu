// assets/js/components/modal-video.js

document.addEventListener('DOMContentLoaded', function () {
    var modal    = document.getElementById('modalVideo');
    var triggers = document.querySelectorAll('.js-modal-video-trigger');
    if (!modal) return;

    var overlay   = modal.querySelector('.modal-video__overlay');
    var closeBtn  = modal.querySelector('.modal-video__close');
    var player    = modal.querySelector('.modal-video__player');
    var videoWrap = modal.querySelector('.modal-video__video');
    var titleEl   = modal.querySelector('.modal-video__title');
    var descEl    = modal.querySelector('.modal-video__desc');
    var fill      = modal.querySelector('.modal-video__progress-fill');
    var progress  = modal.querySelector('.modal-video__progress');
    var timeEl    = modal.querySelector('.modal-video__time');
    var playBtn   = modal.querySelector('.modal-video__btn--play');
    var muteBtn   = modal.querySelector('.modal-video__btn--mute');
    var fsBtn     = modal.querySelector('.modal-video__btn--fullscreen');

    // ── Helpers ──────────────────────────────────────────
    function formatTime(s) {
        var m   = Math.floor(s / 60);
        var sec = Math.floor(s % 60);
        return m + ':' + (sec < 10 ? '0' : '') + sec;
    }

    function resetControls() {
        if (fill)      fill.style.width = '0%';
        if (timeEl)    timeEl.textContent = '0:00 / 0:00';
        if (videoWrap) videoWrap.classList.remove('is-playing', 'is-muted');
        if (playBtn)   playBtn.setAttribute('aria-label', 'Reproducir');
        if (muteBtn)   muteBtn.setAttribute('aria-label', 'Silenciar');
    }

    // ── Player events ─────────────────────────────────────
    if (player) {
        player.addEventListener('play', function () {
            if (videoWrap) videoWrap.classList.add('is-playing');
            if (playBtn)   playBtn.setAttribute('aria-label', 'Pausar');
        });

        player.addEventListener('pause', function () {
            if (videoWrap) videoWrap.classList.remove('is-playing');
            if (playBtn)   playBtn.setAttribute('aria-label', 'Reproducir');
        });

        player.addEventListener('ended', function () {
            if (videoWrap) videoWrap.classList.remove('is-playing');
        });

        player.addEventListener('loadedmetadata', function () {
            if (timeEl) timeEl.textContent = '0:00 / ' + formatTime(player.duration);
        });

        player.addEventListener('timeupdate', function () {
            if (!player.duration) return;
            var pct = (player.currentTime / player.duration) * 100;
            if (fill)   fill.style.width = pct + '%';
            if (timeEl) timeEl.textContent = formatTime(player.currentTime) + ' / ' + formatTime(player.duration);
        });
    }

    // ── Controls ──────────────────────────────────────────
    if (playBtn && player) {
        playBtn.addEventListener('click', function () {
            if (player.paused) player.play();
            else               player.pause();
        });
    }

    if (muteBtn && player) {
        muteBtn.addEventListener('click', function () {
            player.muted = !player.muted;
            if (videoWrap) videoWrap.classList.toggle('is-muted', player.muted);
            muteBtn.setAttribute('aria-label', player.muted ? 'Activar sonido' : 'Silenciar');
        });
    }

    if (fsBtn && player) {
        fsBtn.addEventListener('click', function () {
            if (player.requestFullscreen)       player.requestFullscreen();
            else if (player.webkitRequestFullscreen) player.webkitRequestFullscreen();
        });
    }

    // ── Progress seek (drag + click) ──────────────────────
    if (progress && player) {
        var seeking = false;

        function seekTo(e) {
            var rect = progress.getBoundingClientRect();
            var pct  = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
            if (player.duration) player.currentTime = pct * player.duration;
        }

        progress.addEventListener('pointerdown', function (e) {
            seeking = true;
            progress.setPointerCapture(e.pointerId);
            seekTo(e);
        });

        progress.addEventListener('pointermove', function (e) {
            if (seeking) seekTo(e);
        });

        progress.addEventListener('pointerup', function () {
            seeking = false;
        });
    }

    // ── Open / Close ──────────────────────────────────────
    function openModal(title, desc, videoSrc) {
        if (titleEl) titleEl.textContent = title;
        if (descEl)  descEl.textContent  = desc;
        if (player)  { player.src = videoSrc; player.load(); }
        resetControls();
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        if (player) { player.pause(); player.src = ''; }
        resetControls();
        document.body.style.overflow = '';
    }

    triggers.forEach(function (card) {
        card.addEventListener('click', function () {
            var title    = card.dataset.modalTitle || '';
            var desc     = card.dataset.modalDesc  || '';
            var videoSrc = card.dataset.modalVideo || '';
            if (!videoSrc) return;
            openModal(title, desc, videoSrc);
        });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (overlay)  overlay.addEventListener('click', closeModal);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });

    window.openVideoModal = function (title, desc, videoSrc) {
        openModal(title, desc, videoSrc);
    };
});
