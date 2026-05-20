<?php
/**
 * Modal Newsletter - Suscripción
 *
 * Ubicación: template-parts/components/modal-newsletter.php
 *
 * Uso en footer.php:
 *   get_template_part('template-parts/components/modal-newsletter');
 */

//if (!defined('ABSPATH'))
// exit;
?>

<div class="modal-newsletter" id="modalNewsletter" role="dialog" aria-modal="true"
    aria-labelledby="modalNewsletterTitle" aria-hidden="true">
    <div class="modal-newsletter__overlay" id="modalNewsletterOverlay"></div>

    <div class="modal-newsletter__card">

        <button class="modal-newsletter__close" id="modalNewsletterClose" aria-label="Cerrar">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true">
                <path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
        </button>

        <p class="modal-newsletter__label" id="modalNewsletterTitle">
            Suscríbete a la newsletter a medida
        </p>

        <div class="modal-newsletter__tabs" role="tablist" aria-label="Tipo de usuario">
            <button class="modal-newsletter__tab modal-newsletter__tab--active" role="tab" aria-selected="true"
                data-tab="particular">
                Particular
            </button>
            <button class="modal-newsletter__tab" role="tab" aria-selected="false" data-tab="arquitecto">
                Arquitecto
            </button>
            <button class="modal-newsletter__tab" role="tab" aria-selected="false" data-tab="instalador">
                Instalador
            </button>
        </div>

        <div class="modal-newsletter__form">
            <?php wp_nonce_field('modal_newsletter_action', 'modal_newsletter_nonce'); ?>

            <div class="modal-newsletter__input-wrap">
                <input type="email" class="modal-newsletter__input" id="modalNewsletterEmail" name="newsletter_email"
                    placeholder="Correo electrónico" autocomplete="email" required />
                <button class="modal-newsletter__submit" type="button" id="modalNewsletterSubmit"
                    aria-label="Suscribirse">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true">
                        <path d="M4 11H18M18 11L12 5M18 11L12 17" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>

            <p class="modal-newsletter__legal">
                Al suscribirte, aceptas los términos y condiciones
            </p>

            <div class="modal-newsletter__status" id="modalNewsletterStatus" aria-live="polite"></div>
        </div>

    </div>
</div>