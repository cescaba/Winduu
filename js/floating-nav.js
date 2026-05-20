/**
 * REUSABLE FLOATING NAVIGATION COMPONENT
 * 
 * Uso:
 * 1. Envuelve todas tus secciones en un contenedor: <div class="floating-nav-wrapper">
 * 2. Añade el menú nav:
 *    <div class="floating-nav-sticky-container container">
 *      <nav class="floating-nav">
 *        <div class="floating-nav__inner">
 *          <a class="floating-nav-pill is-active" href="#section-1" data-target="section-1">Sección 1</a>
 *          <a class="floating-nav-pill" href="#section-2" data-target="section-2">Sección 2</a>
 *        </div>
 *      </nav>
 *    </div>
 * 3. Añade la clase `floating-nav-section` a las secciones junto con su ID correspondiente al data-target.
 */
document.addEventListener('DOMContentLoaded', function () {
    const pills = Array.from(document.querySelectorAll('.floating-nav .floating-nav-pill'));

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

    // Scrollspy: trigger pill change when section's h2 reaches the nav bottom edge
    const sections = Array.from(document.querySelectorAll('.floating-nav-wrapper .floating-nav-section'));
    if (sections.length > 0) {
        const navContainer = document.querySelector('.floating-nav-sticky-container');
        const stickyTop = 50;

        const getTriggerLine = () => {
            const navHeight = navContainer ? navContainer.offsetHeight : 60;
            return stickyTop + navHeight;
        };

        // Map each section
        const sectionItems = sections.map(sec => ({
            id: sec.id,
            el: sec
        }));

        const updateActivePill = () => {
            const triggerLine = getTriggerLine() + 50; // Increased tolerance to account for offset=120 and section paddings
            let activeId = null;

            sectionItems.forEach(({ id, el }) => {
                if (el.getBoundingClientRect().top <= triggerLine) {
                    activeId = id;
                }
            });

            // Check if user scrolled to the bottom of the page
            if ((window.innerHeight + Math.round(window.scrollY)) >= document.body.offsetHeight - 50) {
                if (sectionItems.length > 0) {
                    activeId = sectionItems[sectionItems.length - 1].id;
                }
            }

            if (activeId) setActivePill(activeId);
        };

        window.addEventListener('scroll', updateActivePill, { passive: true });
        updateActivePill();
    }
});
