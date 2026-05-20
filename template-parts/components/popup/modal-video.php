<?php
/**
 * Componente: Modal de vídeo genérico
 *
 * Se rellena dinámicamente por JS mediante data attributes en el trigger:
 *   data-modal-title   → título del modal
 *   data-modal-desc    → descripción del modal
 *   data-modal-video   → URL del archivo de vídeo
 *
 * El trigger debe tener la clase: js-modal-video-trigger
 *
 * @package winduu
 */
?>

<div class="modal-video" id="modalVideo" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="modal-video__overlay"></div>

    <div class="modal-video__wrapper">
        <button class="modal-video__close" aria-label="Cerrar modal">
            <svg width="15" height="15" viewBox="0 0 15 15" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                <path d="M14.0833 0.75L0.75 14.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M0.75 0.75L14.0833 14.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>

        <h2 class="modal-video__title"></h2>
        <p class="modal-video__desc"></p>

        <div class="modal-video__video">
            <video class="modal-video__player" playsinline></video>

            <div class="modal-video__controls">
                <div class="modal-video__progress" aria-label="Progreso del vídeo">
                    <div class="modal-video__progress-fill"></div>
                </div>
                <div class="modal-video__controls-row">
                    <button class="modal-video__btn modal-video__btn--play" aria-label="Reproducir">
                        <svg class="modal-video__icon modal-video__icon--play" viewBox="0 0 12 14" fill="currentColor" aria-hidden="true"><path d="M1 1L11 7L1 13V1Z"/></svg>
                        <svg class="modal-video__icon modal-video__icon--pause" viewBox="0 0 12 14" fill="currentColor" aria-hidden="true"><rect x="1" y="1" width="3.5" height="12" rx="1"/><rect x="7.5" y="1" width="3.5" height="12" rx="1"/></svg>
                    </button>
                    <button class="modal-video__btn modal-video__btn--mute" aria-label="Silenciar">
                        <svg class="modal-video__icon modal-video__icon--vol" viewBox="0 0 18 14" fill="currentColor" aria-hidden="true"><path d="M9 1L4 4.5H1V9.5H4L9 13V1Z"/><path d="M12 4.5C13.2 5.5 14 6.7 14 7.5C14 8.3 13.2 9.5 12 10.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" fill="none"/></svg>
                        <svg class="modal-video__icon modal-video__icon--muted" viewBox="0 0 18 14" fill="currentColor" aria-hidden="true"><path d="M9 1L4 4.5H1V9.5H4L9 13V1Z"/><line x1="12" y1="4" x2="17" y2="11" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><line x1="17" y1="4" x2="12" y2="11" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                    </button>
                    <span class="modal-video__time">0:00 / 0:00</span>
                    <button class="modal-video__btn modal-video__btn--fullscreen" aria-label="Pantalla completa">
                        <svg class="modal-video__icon" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" aria-hidden="true"><path d="M1 4.5V1H4.5M9.5 1H13V4.5M13 9.5V13H9.5M4.5 13H1V9.5"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
