// assets/js/components/ventanas-aluminio-nav.js
(function () {
    'use strict';

    var nav = document.querySelector('.js-ventanas-nav');
    if (!nav) return;

    var buttons = Array.from(nav.querySelectorAll('.ventanas-seccion-nav__btn[data-target]'));
    var sections = document.querySelectorAll('.ventanas-sections-wrapper .ventanas-section');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = document.getElementById(btn.dataset.target);
            if (target) {
                var offset = window.innerWidth <= 768 ? 120 : 140;
                var top = target.getBoundingClientRect().top + window.scrollY - offset;

                window.scrollTo({ top: top, behavior: 'smooth' });
            }
        });
    });

    function setActive(id) {
        buttons.forEach(function (btn) {
            btn.classList.toggle('is-active', btn.dataset.target === id);
        });
    }

    if (sections.length > 0) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    setActive(entry.target.id);
                }
            });
        }, {
            root: null,
            rootMargin: '-30% 0px -70% 0px',
            threshold: 0
        });

        sections.forEach(function (section) {
            observer.observe(section);
        });
    }
})();
