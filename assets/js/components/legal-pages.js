// assets/js/components/legal-pages.js

document.addEventListener('DOMContentLoaded', () => {
    const textContainer = document.querySelector('.legal-page__text');
    if (!textContainer) return;

    const sidebarItems = document.querySelectorAll('.legal-page__sidebar-item, .legal-page__mobile-item');
    const mainTitle = document.querySelector('.legal-page__title');

    const loremText = `
        <p>Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de texto. Lorem Ipsum ha sido el texto de relleno estándar de las industrias desde el año 1500, cuando un impresor (N. del T. persona que se dedica a la imprenta) desconocido usó una galería de textos y los mezcló de tal manera que logró hacer un libro de textos especimen. No sólo sobrevivió 500 años, sino que también ingresó como texto de relleno en documentos electrónicos, quedando esencialmente igual al original. Fue popularizado en los 60s con la creación de las hojas "Letraset", las cuales contenían pasajes de Lorem Ipsum, y más recientemente con software de autoedición, como por ejemplo Aldus PageMaker, el cual incluye versiones de Lorem Ipsum.</p>
        <p>Al contrario del pensamiento popular, el texto de Lorem Ipsum no es simplemente texto aleatorio. Tiene sus raíces en una pieza clásica de la literatura del Latín, que data del año 45 antes de Cristo, haciendo que este adquiera mas de 2000 años de antigüedad. Richard McClintock, un profesor de Latín de la Universidad de Hampden-Sydney en Virginia, encontró una de las palabras más oscuras de la lengua del latín, "consectetur", en un pasaje de Lorem Ipsum, y al seguir leyendo distintos textos del latín, descubrió la fuente indudable. Lorem Ipsum viene de las secciones 1.10.32 y 1.10.33 de "de Finibus Bonorum et Malorum" (Los Extremos del Bien y El Mal) por Cicero, escrito en el año 45 antes de Cristo. Este libro es un tratado de teoría de éticas, muy popular durante el Renacimiento. La primera línea del Lorem Ipsum, "Lorem ipsum dolor sit amet..", viene de una línea en la sección 1.10.32</p>
        <p>El trozo de texto estándar de Lorem Ipsum usado desde el año 1500 es reproducido debajo para aquellos interesados. Las secciones 1.10.32 y 1.10.33 de "de Finibus Bonorum et Malorum" por Cicero son también reproducidas en su forma original exacta, acompañadas por versiones en Inglés de la traducción realizada en 1914 por H. Rackham.</p>
        <p>Es un hecho establecido hace demasiado tiempo que un lector se distraerá con el contenido del texto de un sitio mientras que mira su diseño. El punto de usar Lorem Ipsum es que tiene una distribución más o menos normal de las letras, al contrario de usar textos como por ejemplo "Contenido aquí, contenido aquí". Estos textos hacen parecerlo un español que se puede leer. Muchos paquetes de autoedición y editores de páginas web usan el Lorem Ipsum como su texto por defecto, y al hacer una búsqueda de "Lorem Ipsum" va a dar por resultado muchos sitios web que usan este texto si se encuentran en estado de desarrollo. Muchas versiones han evolucionado a través de los años, algunas veces por accidente, otras veces a propósito (por ejemplo insertándole humor y cosas por el estilo).</p>
        <p>Hay muchas variaciones de los pasajes de Lorem Ipsum disponibles, pero la mayoría sufrió alteraciones en alguna manera, ya sea porque se le agregó humor, o palabras aleatorias que no parecen ni un poco creíbles. Si vas a utilizar un pasaje de Lorem Ipsum, necesitás estar seguro de que no hay nada avergonzante escondido en el medio del texto. Todos los generadores de Lorem Ipsum que se encuentran en Internet tienden a repetir trozos predefinidos cuando sea necesario, haciendo a este el único generador verdadero (válido) en la Internet. Usa un diccionario de mas de 200 palabras provenientes del latín, combinadas con estructuras muy útiles de sentencias, para generar texto de Lorem Ipsum que parezca razonable. Este Lorem Ipsum generado siempre estará libre de repeticiones, humor agregado o palabras no características del lenguaje, etc.</p>
    `;

    const contents = {
        privacidad: { title: 'Política de privacidad', text: loremText },
        cookies: { title: 'Política de cookies', text: loremText },
        legal: { title: 'Aviso legal', text: loremText }
    };

    function updateContent(tabKey) {
        const content = contents[tabKey];
        if (!content) return;
        textContainer.style.opacity = '0';
        textContainer.style.transform = 'translateY(10px)';
        mainTitle.style.opacity = '0';
        setTimeout(() => {
            mainTitle.textContent = content.title;
            textContainer.innerHTML = content.text;
            mainTitle.style.opacity = '1';
            textContainer.style.opacity = '1';
            textContainer.style.transform = 'translateY(0)';
            const paragraphs = textContainer.querySelectorAll('p');
            paragraphs.forEach((p, index) => {
                p.style.opacity = '0';
                p.style.transform = 'translateY(10px)';
                p.style.transition = `all 0.5s ease-out ${index * 0.05}s`;
                setTimeout(() => { p.style.opacity = '1'; p.style.transform = 'translateY(0)'; }, 50);
            });
        }, 300);
    }

    function updateActiveTab(tabKey, isInitialLoad = false) {
        const allItems = document.querySelectorAll(`[data-tab="${tabKey}"]`);
        sidebarItems.forEach(c => {
            c.classList.remove('legal-page__sidebar-item--active');
            c.classList.remove('legal-page__mobile-item--active');
        });
        allItems.forEach(item => {
            if (item.classList.contains('legal-page__sidebar-item')) {
                item.classList.add('legal-page__sidebar-item--active');
            } else if (item.classList.contains('legal-page__mobile-item')) {
                item.classList.add('legal-page__mobile-item--active');
            }
        });
        updateContent(tabKey);
        if (isInitialLoad) { window.scrollTo(0, 0); }
        else { window.scrollTo({ top: 0, behavior: 'smooth' }); }
    }

    sidebarItems.forEach(card => {
        card.addEventListener('click', (e) => {
            e.preventDefault();
            const tabKey = card.getAttribute('data-tab');
            window.history.pushState(null, null, `#${tabKey}`);
            updateActiveTab(tabKey);
        });
    });

    function checkHash() {
        const hash = window.location.hash.substring(1);
        if (hash && contents[hash]) { updateActiveTab(hash, true); }
        else {
            const activeItem = document.querySelector('.legal-page__sidebar-item--active');
            if (activeItem) {
                const initialTab = activeItem.getAttribute('data-tab');
                if (initialTab) updateContent(initialTab);
            }
        }
    }
    checkHash();
    window.addEventListener('hashchange', checkHash);

    // --- SIDEBAR FIXED (ESCRITORIO / TABLET) ---
    // Mantenemos position: fixed siempre. En lugar de cambiar position (que
    // requiere callbacks asíncronos con desfase de timing), controlamos `top`
    // directamente en el scroll listener con la fórmula continua:
    //
    //   top = 180 - max(0, scrollY - freezePoint)
    //
    // Esta función no tiene discontinuidades → cero saltos posibles.
    const sidebar = document.querySelector('.legal-page__sidebar');
    const sidebarWrapper = document.querySelector('.legal-page__sidebar-wrapper');
    const contentEndMarker = document.querySelector('main > .espacio-arriba-page:last-child');

    if (sidebar && sidebarWrapper && contentEndMarker) {
        const DESKTOP_SIDEBAR_TOP = 160;
        let freezePoint = Infinity;

        function calcFreezePoint() {
            // scrollY exacto en que el borde superior del marker toca el borde inferior del viewport
            freezePoint = contentEndMarker.getBoundingClientRect().top + window.scrollY - window.innerHeight;
        }

        function syncSidebar() {
            const rect = sidebarWrapper.getBoundingClientRect();
            sidebar.style.width = rect.width + 'px';
            sidebar.style.left = rect.left + 'px';
            sidebarWrapper.style.minHeight = sidebar.offsetHeight + 'px';
        }

        function updateSidebarTop() {
            const scrolledPast = window.scrollY - freezePoint;
            sidebar.style.top = (DESKTOP_SIDEBAR_TOP - Math.max(0, scrolledPast)) + 'px';
        }

        calcFreezePoint();
        syncSidebar();
        updateSidebarTop();

        window.addEventListener('scroll', updateSidebarTop, { passive: true });

        new ResizeObserver(() => {
            calcFreezePoint();
            syncSidebar();
            updateSidebarTop();
        }).observe(document.documentElement);
    }

    // --- MOBILE NAV FIXED (MÓVIL) ---
    // Misma estrategia que el sidebar desktop: position: fixed siempre,
    // top controlado por fórmula continua sin discontinuidades → cero saltos.
    //
    //   top = 0 - max(0, scrollY - mobileFreeze)
    //
    // mobileFreeze = scrollY en que .site-footer__main entra desde el borde inferior del viewport.
    // El spacer ocupa navHeight (incluye 56px padding-bottom que es la separación al contenido).
    // Cuando el footer aparece, el nav empieza a subir (deja de ser flotante visualmente).
    // Cuando el footer desaparece al subir el scroll, el nav vuelve a top: 0 automáticamente.
    const mobileNav = document.querySelector('.legal-page__mobile-nav');
    const mobileNavSpacer = document.querySelector('.legal-page__mobile-nav-spacer');
    const footerMain = document.querySelector('.site-footer__main');

    if (mobileNav && mobileNavSpacer && footerMain) {
        const MOBILE_NAV_TOP = 0; // Nav desde top: 0 para cubrir el hueco cuando el header se oculta
        const espacioArribaPage = document.querySelector('main > .espacio-arriba-page:first-child');
        let mobileFreeze = Infinity;

        function calcMobileFreeze() {
            // scrollY exacto en que el borde superior del footer toca el borde inferior del viewport
            mobileFreeze = footerMain.getBoundingClientRect().top + window.scrollY - window.innerHeight;
        }

        function syncMobileNavSpacer() {
            // Altura del spacer: desde donde comienza (document position del espacio-arriba)
            // hasta donde termina el nav visualmente (100px top + altura del nav)
            // = (MOBILE_NAV_TOP - espacioArribaHeight) + navHeight
            const espacioArribaHeight = espacioArribaPage ? espacioArribaPage.offsetHeight : 48;
            const spacerHeight = (MOBILE_NAV_TOP - espacioArribaHeight) + mobileNav.offsetHeight;
            mobileNavSpacer.style.height = spacerHeight + 'px';
        }

        function updateMobileNavTop() {
            const scrolledPast = window.scrollY - mobileFreeze;
            mobileNav.style.top = (MOBILE_NAV_TOP - Math.max(0, scrolledPast)) + 'px';
            mobileNav.classList.toggle('is-scrolled', window.scrollY > 0);
        }

        calcMobileFreeze();
        syncMobileNavSpacer();
        updateMobileNavTop();

        window.addEventListener('scroll', updateMobileNavTop, { passive: true });

        new ResizeObserver(() => {
            calcMobileFreeze();
            syncMobileNavSpacer();
            updateMobileNavTop();
        }).observe(document.documentElement);
    }
});
