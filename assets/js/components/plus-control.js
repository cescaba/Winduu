/**
 * Plus Control - Componente con botón que abre modal
 * El botón + abre un pop-up con más información
 */

document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.COM03-plus-control__button');
    const clickableCards = document.querySelectorAll('.COM03-plus-control[data-open-on-card-click="true"]');
    if (buttons.length === 0 && clickableCards.length === 0) return;

    function inferTabFromTitle(title) {
        if (!title) return 'control';
        if (title.includes('Urban')) return 'urban';
        if (title.includes('Secure')) return 'secure';
        return 'control';
    }

    function openFromElement(element) {
        const card = element.closest('.COM03-plus-control');
        const title = card ? card.querySelector('.COM03-plus-control__title')?.textContent : '';
        const modalTarget = element.getAttribute('data-modal-target') || card?.getAttribute('data-modal-target') || 'modalPlusControl';
        const explicitTab = element.getAttribute('data-modal-tab') || card?.getAttribute('data-modal-tab');
        const tabName = explicitTab || inferTabFromTitle(title);

        if (typeof window.openPlusControlModal === 'function') {
            window.openPlusControlModal(tabName, modalTarget);
        }
    }

    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            openFromElement(this);
            return false;
        });
    });

    clickableCards.forEach(card => {
        card.addEventListener('click', function(e) {
            if (e.target.closest('a, button')) return;
            e.preventDefault();
            openFromElement(this);
        });
    });
});
