<?php
/**
 * Template Name: Calculadora Energética
 *
 * @package winduu
 */
get_header(); 
?>

<div class="site-content" data-header-theme="dark">
    <main class="calculator-page">
        <div class="espacio-arriba-sin-slider-page" data-header-theme="dark"></div>
        <section class="contenedor-paddings">
            <div class="calculator-page__layout container">
            <!-- Content Area -->
            <div class="calculator-page__content">
                <header class="calculator-header">
                    <h1 class="calculator-page__title">Calculadora energética</h1>
                    <div class="calculator-page__intro">
                        <p>¿Tus ventanas son antiguas? Cambiarlas por ventanas Winduu marca la diferencia en el confort de tu casa y en tu consumo energético.</p>
                        <p>Descubre cuánto puedes ahorrar cada año con un sistema más eficiente.</p>
                    </div>
                </header>

                    <!-- Stepper -->
                    <nav class="calculator-stepper" id="mainStepper">
                        <h2 class="calculator-page__subtitle">Calcula tu ahorro energético con nuestras ventanas en menos de 1 minuto</h2>
                        <div class="calculator-stepper__steps">
                            <div class="step-indicator active" data-step="1" onclick="jumpTo(1)">
                                1. Material
                                <span class="error-msg">Por favor, rellena este campo</span>
                            </div>
                            <div class="step-indicator" data-step="2" onclick="jumpTo(2)">
                                2. Tipología
                                <span class="error-msg">Por favor, rellena este campo</span>
                            </div>
                            <div class="step-indicator" data-step="3" onclick="jumpTo(3)">
                                3. Medidas
                                <span class="error-msg">Por favor, rellena este campo</span>
                            </div>
                            <div class="step-indicator" data-step="4" onclick="jumpTo(4)">
                                4. Antigüedad
                                <span class="error-msg">Por favor, rellena este campo</span>
                            </div>
                            <div class="step-indicator" data-step="5" onclick="jumpTo(5)">
                                5. Cálculo energético
                                <span class="error-msg">Por favor, rellena este campo</span>
                            </div>
                        </div>
                    </nav>

                    <!-- Step 1: Material -->
                    <section id="step1" class="calculator-section enabled">
                        <h2 class="section-title">¿De qué material está compuesto tu ventana?</h2>
                        <div class="option-grid">
                            <button class="pill-btn" onclick="setMaterial('Aluminio', this)">Aluminio</button>
                            <button class="pill-btn" onclick="setMaterial('PVC', this)">PVC</button>
                            <button class="pill-btn" onclick="setMaterial('Madera', this)">Madera</button>
                        </div>
                    </section>

                    <!-- Step 2: Tipología -->
                    <section id="step2" class="calculator-section">
                        <h2 class="section-title">Selecciona la tipología de tu ventana</h2>
                        <div class="option-grid">
                            <button class="pill-btn" onclick="setTipologia('Practicable', this)">Practicable</button>
                            <button class="pill-btn" onclick="setTipologia('Corredera', this)">Corredera</button>
                        </div>
                    </section>

                    <!-- Step 3: Medidas -->
                    <section id="step3" class="calculator-section">
                        <h2 class="section-title title-surface">Superficie total acristalada</h2>
                        <span class="section-subtitle">Escribe la medida de tu ventana para saber la superficie total acristalada.<span class="subtitle-break"></span>La medida estándar de una ventana es de 1200 mm de anchura y 1500 mm de altura.</span>
                        <div class="input-group">
                            <div class="input-wrapper">
                                Anchura <input type="text" id="width" class="calc-input" placeholder="_ mm" oninput="updateSurface()">
                            </div>
                            <span class="input-separator">x</span>
                            <div class="input-wrapper">
                                Altura <input type="text" id="height" class="calc-input" placeholder="_ mm" oninput="updateSurface()">
                            </div>
                            <span class="input-separator">=</span>
                            <div id="surfaceResult" class="calc-result-pill">m²</div>
                        </div>
                    </section>

                    <!-- Step 4: Antigüedad -->
                    <section id="step4" class="calculator-section">
                        <h2 class="section-title title-surface">Aislamiento de tu ventana según el año de fabricación</h2>
                        <span class="section-subtitle">La transmitancia térmica (valor Uw) de una ventana mide cuánta energía (calor) se pierde a través de ella, expresada en W/m²K. <span class="subtitle-break"></span>Cuanto más bajo sea este valor, mejor será el aislamiento y mayor la eficiencia energética.</span>
                        <div class="option-grid isolation-grid">
                            <div class="option-item">
                                <button class="pill-btn" onclick="setUw(5.0, this)">Antes de 1980</button>
                                <div class="pill-label">UW = 5 W/m²K</div>
                            </div>
                            <div class="option-item">
                                <button class="pill-btn" onclick="setUw(4.0, this)">1980 - 1990</button>
                                <div class="pill-label">UW = 4 W/m²K</div>
                            </div>
                            <div class="option-item">
                                <button class="pill-btn" onclick="setUw(3.0, this)">1990 - 2000</button>
                                <div class="pill-label">UW = 3 W/m²K</div>
                            </div>
                            <div class="option-item">
                                <button class="pill-btn" onclick="setUw(2.1, this)">Después del 2000</button>
                                <div class="pill-label">UW = 2 W/m²K</div>
                            </div>
                        </div>
                    </section>

                    <!-- Step 5: Resultados -->
                    <section id="step5" class="calculator-section results-area">
                        <div id="summaryTitle" class="section-title title-surface">Ahorro energético de nuestra ventana...</div>
                        <span class="section-subtitle result-total">Todos los datos son aproximados y sin compromiso. El valor real depende del estado de la ventana actual.<span class="subtitle-break"></span>Calcula, tras los años que tu decidas, el ahorro energético que te supondría cambiar tu vieja ventana.</span>
                        
                        <div class="results-grid">
                            <!-- Header Column Labels -->
                            <div class="results-row">
                                <div></div>
                                <div class="results-label" style="text-align: center;">Anual</div>
                                <div class="projection-header">
                                    <input type="text" id="projectionYears" value="15" oninput="calculateResults()">
                                    <span>años</span>
                                </div>
                            </div>

                            <!-- Row: Savings -->
                            <div class="results-row">
                                <div class="results-label">Ahorro en calefacción y aire acondicionado</div>
                                <div id="annualSavings" class="result-value-box active">€</div>
                                <div id="totalSavings" class="result-value-box">€</div>
                            </div>

                            <!-- Row: CO2 -->
                            <div class="results-row">
                                <div class="results-label">Reducción de emisiones de CO₂</div>
                                <div id="annualCO2" class="result-value-box">kg</div>
                                <div id="totalCO2" class="result-value-box">kg</div>
                            </div>
                        </div>
                    </section>

                </div><!-- .calculator-page__content -->
            </div><!-- .calculator-page__layout -->
        </section><!-- .contenedor-paddings -->
        <div class="espacio-arriba-page" data-header-theme="dark"></div>
        </main>
</div><!-- .site-content -->

<script>
    const state = {
        material: null,
        tipologia: null,
        width: 1200,
        height: 1500,
        surface: 1.8,
        uw: null,
        projection: 15
    };

    // Constants for calculation
    const EFFICIENT_UW = 1.0;
    const SAVINGS_FACTOR = 16.5; // € per m2 per unit of Uw difference
    const CO2_FACTOR = 22.0;    // kg CO2 per m2 per unit of Uw difference

    function setMaterial(val, btn) {
        state.material = val;
        setActiveInGroup(btn);
        completeStep(1);
        enableSection(2);
        scrollToSection('step2');
        updateSummary();
    }

    function setTipologia(val, btn) {
        state.tipologia = val;
        setActiveInGroup(btn);
        completeStep(2);
        enableSection(3);
        scrollToSection('step3');
        updateSummary();
    }

    function parseMm(id) {
        return parseFloat(document.getElementById(id).value.replace(/\s*mm$/i, '')) || 0;
    }

    function formatMmInput(input) {
        const raw = input.value.replace(/\s*mm$/i, '').trim();
        const val = parseFloat(raw);
        if (val > 0) {
            const numStr = String(val);
            const cursorPos = Math.min(input.selectionStart, numStr.length);
            input.value = numStr + ' mm';
            input.setSelectionRange(cursorPos, cursorPos);
        }
    }

    let autoScrollTimeout;
    function updateSurface() {
        formatMmInput(document.getElementById('width'));
        formatMmInput(document.getElementById('height'));
        const w = parseMm('width');
        const h = parseMm('height');
        state.width = w;
        state.height = h;
        state.surface = (w * h) / 1000000;
        
        const res = document.getElementById('surfaceResult');

        if(w > 0 && h > 0) {
            res.innerText = state.surface.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + " m²";
        } else {
            res.innerText = "m²";
        }

        if(w > 0 && h > 0) {
            res.classList.add('active');
            completeStep(3);
            enableSection(4);
            calculateResults();

            // Auto-scroll after 1 second if the user stops typing
            clearTimeout(autoScrollTimeout);
            autoScrollTimeout = setTimeout(() => {
                if (state.width > 0 && state.height > 0) {
                    jumpTo(4);
                }
            }, 1000);
        } else {
            res.classList.remove('active');
            clearTimeout(autoScrollTimeout);
        }
    }

    function setUw(val, btn) {
        state.uw = val;
        setActiveInGroup(btn);
        completeStep(4);
        enableSection(5);
        scrollToSection('step5');
        calculateResults();
    }

    function calculateResults() {
        if(!state.uw) return;

        state.projection = parseInt(document.getElementById('projectionYears').value) || 1;
        
        const uwDiff = state.uw - EFFICIENT_UW;
        const annualAhorro = state.surface * uwDiff * SAVINGS_FACTOR;
        const annualCO2 = state.surface * uwDiff * CO2_FACTOR;

        document.getElementById('annualSavings').innerText = Math.round(annualAhorro) + " €";
        document.getElementById('totalSavings').innerText = Math.round(annualAhorro * state.projection).toLocaleString('es-ES') + " €";
        
        document.getElementById('annualCO2').innerText = Math.round(annualCO2) + " kg";
        document.getElementById('totalCO2').innerText = Math.round(annualCO2 * state.projection).toLocaleString('es-ES') + " kg";

        completeStep(5);
    }

    function updateSummary() {
        const title = document.getElementById('summaryTitle');
        let text = "Ahorro energético de nuestra ventana ";
        if(state.tipologia) text += state.tipologia.toLowerCase() + " ";
        if(state.material) text += "de " + (state.material === "PVC" ? state.material : state.material.toLowerCase()) + " WVP Pro";
        title.innerText = text;
    }

    // Helper functions
    function setActiveInGroup(btn) {
        const group = btn.closest('.option-grid');
        const btns = group.querySelectorAll('.pill-btn');
        const items = group.querySelectorAll('.option-item');
        
        btns.forEach(b => b.classList.remove('active'));
        items.forEach(i => i.classList.remove('active'));
        
        btn.classList.add('active');
        if(btn.parentElement.classList.contains('option-item')) {
            btn.parentElement.classList.add('active');
        }
    }

    function completeStep(n) {
        const indicator = document.querySelector(`.step-indicator[data-step="${n}"]`);
        indicator.classList.remove('error');
        indicator.classList.add('completed');
        
        // Mark next step as active if not already completed
        const next = document.querySelector(`.step-indicator[data-step="${n+1}"]`);
        if(next) {
            document.querySelectorAll('.step-indicator').forEach(i => i.classList.remove('active'));
            next.classList.add('active');
            updateVisibleSteps(n + 1);
        }
    }

    // Scroll horizontal del stepper en móvil: muestra todos los pasos y centra el activo
    function updateVisibleSteps(activeStep) {
        // Aseguramos que todos los steps son visibles (no hay step-hidden)
        document.querySelectorAll('.step-indicator').forEach(i => i.classList.remove('step-hidden'));

        if (window.innerWidth > 768) return;

        // En móvil: desplazar el contenedor para centrar el paso activo
        const stepsContainer = document.querySelector('.calculator-stepper__steps');
        const activeInd = document.querySelector(`.step-indicator[data-step="${activeStep}"]`);
        if (!stepsContainer || !activeInd) return;

        const containerWidth = stepsContainer.offsetWidth;
        const indicatorLeft  = activeInd.offsetLeft;
        const indicatorWidth = activeInd.offsetWidth;
        const targetScroll   = indicatorLeft - (containerWidth / 2) + (indicatorWidth / 2);

        stepsContainer.scrollTo({ left: targetScroll, behavior: 'smooth' });
    }

    function enableSection(n) {
        const sec = document.getElementById('step' + n);
        if(sec) sec.classList.add('enabled');
    }

    function setActiveSection(stepNum) {
        document.querySelectorAll('.calculator-section').forEach(sec => {
            sec.classList.toggle('active', sec.id === 'step' + stepNum);
        });
    }

    let isProgrammaticScroll = false;
    let previousScrollY = window.scrollY;
    let autoSnapCooldownUntil = 0;
    let lastAutoSnappedToStep = null;
    let programmaticTargetY = null;
    let lastScrollDirection = 0;

    function getActivationLineY() {
        const stepper = document.getElementById('mainStepper');
        if (!stepper) return window.innerHeight * 0.68;

        const computed = getComputedStyle(stepper);
        const stickyTop = parseFloat(computed.top) || 0;
        const paddingBottom = parseFloat(computed.paddingBottom) || 0;
        const isMobile = window.innerWidth <= 768;
        const gap = isMobile ? 56 : 96;

        const stepperBottomLine = stickyTop + (stepper.offsetHeight - paddingBottom) + Math.max(12, gap * 0.2);
        const viewportLine = window.innerHeight * (window.innerHeight <= 760 ? 0.72 : 0.66);

        const minLine = 110;
        const maxLine = window.innerHeight * 0.84;
        const rawLine = Math.max(stepperBottomLine, viewportLine);

        return Math.max(minLine, Math.min(rawLine, maxLine));
    }

    function scrollToSection(id) {
        const element = id.startsWith('#') ? document.querySelector(id) : document.getElementById(id);
        if (element) {
            const stepper = document.getElementById('mainStepper');
            const computed  = getComputedStyle(stepper);
            // Leemos los valores reales del CSS para no depender de constantes hardcodeadas
            const stickyTop     = parseFloat(computed.top) || 0;
            const paddingBottom = parseFloat(computed.paddingBottom) || 0;
            // offsetHeight incluye padding-bottom; lo restamos para apuntar al borde
            // inferior de los step-indicators, luego añadimos el gap deseado
            const isMobile  = window.innerWidth <= 768;
            const gap       = isMobile ? 56 : 96; // $padding-mediano-calculadora-movil / $padding-mediano-calculadora-escritorio

            const elementPosition = element.getBoundingClientRect().top + window.scrollY;
            const offsetPosition  = elementPosition - (stickyTop + stepper.offsetHeight - paddingBottom + gap);
            const targetTop = Math.max(0, offsetPosition);

            isProgrammaticScroll = true;
            programmaticTargetY = targetTop;
            window.scrollTo({
                top: targetTop,
                behavior: 'smooth'
            });

            // Use scrollend if supported, otherwise a timeout fallback
            const onScrollEnd = () => {
                isProgrammaticScroll = false;
                programmaticTargetY = null;
                window.removeEventListener('scrollend', onScrollEnd);
            };

            if ('onscrollend' in window) {
                window.addEventListener('scrollend', onScrollEnd);
            } else {
                setTimeout(() => {
                    isProgrammaticScroll = false;
                    programmaticTargetY = null;
                }, 1200);
            }
        }
    }

    function jumpTo(n) {
        // Validation before jumping
        for(let i = 1; i < n; i++) {
            const hasData = (i === 1 && state.material) || 
                            (i === 2 && state.tipologia) || 
                            (i === 3 && state.width && state.height) || 
                            (i === 4 && state.uw);
            
            if(!hasData) {
                const indicator = document.querySelector(`.step-indicator[data-step="${i}"]`);
                if (indicator) indicator.classList.add('error');
            }
        }
        
        scrollToSection('step' + n);
        document.querySelectorAll('.step-indicator').forEach(i => i.classList.remove('active'));
        document.querySelector(`.step-indicator[data-step="${n}"]`).classList.add('active');
        setActiveSection(n);
        updateVisibleSteps(n);
    }

    // Scroll listener: sync stepper + validate steps
    window.addEventListener('scroll', () => {
        if (isProgrammaticScroll && programmaticTargetY !== null) {
            if (Math.abs(window.scrollY - programmaticTargetY) <= 2) {
                isProgrammaticScroll = false;
                programmaticTargetY = null;
            }
        }

        const currentScrollY = window.scrollY;
        const scrollDelta = currentScrollY - previousScrollY;
        const isScrollingDown = scrollDelta > 0;
        previousScrollY = currentScrollY;

        const direction = scrollDelta > 1 ? 1 : (scrollDelta < -1 ? -1 : 0);
        if (direction !== 0 && direction !== lastScrollDirection) {
            lastAutoSnappedToStep = null;
            lastScrollDirection = direction;
        }

        const activationLineY = getActivationLineY();

        const sections = document.querySelectorAll('.calculator-section');
        let activeStep = null;

        sections.forEach((sec, idx) => {
            const rect = sec.getBoundingClientRect();
            const stepNum = idx + 1;

            // Detectar sección activa con una línea de activación estable
            // (más robusta en pantallas con poca altura).
            if (rect.top <= activationLineY && rect.bottom > activationLineY) {
                activeStep = stepNum;
                const ind = document.querySelector(`.step-indicator[data-step="${stepNum}"]`);
                if (ind && !ind.classList.contains('active')) {
                    document.querySelectorAll('.step-indicator').forEach(i => i.classList.remove('active'));
                    ind.classList.add('active');
                    updateVisibleSteps(stepNum);
                }
                setActiveSection(stepNum);
            }

            // Validate previous incomplete steps
            if (rect.top <= activationLineY && rect.bottom > 0) {
                for(let i = 1; i < stepNum; i++) {
                    const hasData = (i === 1 && state.material) || 
                                    (i === 2 && state.tipologia) || 
                                    (i === 3 && state.width && state.height) || 
                                    (i === 4 && state.uw);
                    if(!hasData) {
                        const indicator = document.querySelector(`.step-indicator[data-step="${i}"]`);
                        indicator.classList.add('error');
                    }
                }
            }
        });


        if (!isProgrammaticScroll && isScrollingDown && activeStep && activeStep < (sections.length - 1)) {
            const nextStep = activeStep + 1;
            const nextSection = document.getElementById('step' + nextStep);

            if (nextSection) {
                const nextRect = nextSection.getBoundingClientRect();
                const now = Date.now();
                const viewportH = window.innerHeight;
                const snapThreshold = Math.min(viewportH * 0.83, viewportH - 140);
                const minTopForSnap = Math.max(64, viewportH * 0.12);
                const nextStepVisible =
                    nextRect.top <= snapThreshold &&
                    nextRect.top >= minTopForSnap &&
                    nextRect.bottom > 0;
                const cooldownReady = now >= autoSnapCooldownUntil;
                const notAlreadySnapped = lastAutoSnappedToStep !== nextStep;

                if (nextStepVisible && cooldownReady && notAlreadySnapped) {
                    scrollToSection('step' + nextStep);
                    document.querySelectorAll('.step-indicator').forEach(i => i.classList.remove('active'));
                    const nextIndicator = document.querySelector(`.step-indicator[data-step="${nextStep}"]`);
                    if (nextIndicator) nextIndicator.classList.add('active');
                    setActiveSection(nextStep);
                    updateVisibleSteps(nextStep);

                    lastAutoSnappedToStep = nextStep;
                    autoSnapCooldownUntil = now + 700;
                }
            }
        }

        if (!isProgrammaticScroll && !isScrollingDown && activeStep && activeStep > 1) {
            const prevStep = activeStep - 1;
            const prevSection = document.getElementById('step' + prevStep);

            if (prevSection) {
                const prevRect = prevSection.getBoundingClientRect();
                const now = Date.now();
                const lowerBound = Math.max(80, activationLineY - 70);
                const upperBound = Math.min(window.innerHeight - 80, activationLineY + 130);
                const prevStepVisible =
                    prevRect.bottom >= lowerBound &&
                    prevRect.bottom <= upperBound &&
                    prevRect.top < activationLineY;
                const cooldownReady = now >= autoSnapCooldownUntil;
                const notAlreadySnapped = lastAutoSnappedToStep !== prevStep;

                if (prevStepVisible && cooldownReady && notAlreadySnapped) {
                    scrollToSection('step' + prevStep);
                    document.querySelectorAll('.step-indicator').forEach(i => i.classList.remove('active'));
                    const prevIndicator = document.querySelector(`.step-indicator[data-step="${prevStep}"]`);
                    if (prevIndicator) prevIndicator.classList.add('active');
                    setActiveSection(prevStep);
                    updateVisibleSteps(prevStep);

                    lastAutoSnappedToStep = prevStep;
                    autoSnapCooldownUntil = now + 700;
                }
            }
        }
    });

    // Initialize: show correct steps on load
    document.addEventListener('DOMContentLoaded', () => {
        updateSurface();
        updateVisibleSteps(1);

        // --- STEPPER FREEZE: misma estrategia que el sidebar de legal-pages.js ---
        // No cambiamos position. El stepper sigue siendo sticky.
        // Solo controlamos `top` con la fórmula continua:
        //
        //   top = naturalTop - max(0, scrollY - freezePoint)
        //
        // Mientras scrollY < freezePoint → top = naturalTop (igual que el CSS, el sticky funciona normal)
        // Cuando scrollY >= freezePoint → top decrece → el stepper sube y sale de pantalla
        //
        // freezePoint = scrollY exacto en que el espacio-arriba-page final entra desde el borde inferior
        // del viewport (mismo marker que usa legal-pages.js).
        const stepperEl       = document.getElementById('mainStepper');
        const contentEndMarker = document.querySelector('main > .espacio-arriba-page:last-child');

        if (stepperEl && contentEndMarker) {
            let freezePoint = Infinity;
            let naturalTop  = 0;

            function cacheNaturalTop() {
                // Solo en init y en cambio de ancho (nunca en resize de alto como la barra del browser).
                const prev = stepperEl.style.top;
                stepperEl.style.top = '';
                naturalTop = parseFloat(getComputedStyle(stepperEl).top) || 0;
                stepperEl.style.top = prev;
            }

            function calcFreezePoint() {
                freezePoint = contentEndMarker.getBoundingClientRect().top + window.scrollY - window.innerHeight;
            }

            let isStuckPrev = false;
            function updateStepperTop() {
                const scrolledPast = window.scrollY - freezePoint;
                if (scrolledPast > 0) {
                    stepperEl.style.top = (naturalTop - scrolledPast) + 'px';
                } else {
                    stepperEl.style.top = '';
                }
                // getBoundingClientRect da el valor real siempre (no se desactualiza).
                // classList.toggle solo cuando cambia → evita repaints innecesarios.
                const bcrTop  = stepperEl.getBoundingClientRect().top;
                const isStuck = bcrTop <= naturalTop + 2;
                if (isStuck !== isStuckPrev) {
                    stepperEl.classList.toggle('is-stuck', isStuck);
                    isStuckPrev = isStuck;
                }
            }

            cacheNaturalTop();
            calcFreezePoint();
            updateStepperTop();
            window.addEventListener('scroll', updateStepperTop, { passive: true });
            let lastWidth = window.innerWidth;
            new ResizeObserver(() => {
                const currentWidth = window.innerWidth;
                if (currentWidth !== lastWidth) {
                    cacheNaturalTop();
                    lastWidth = currentWidth;
                }
                calcFreezePoint();
                updateStepperTop();
            }).observe(document.documentElement);
        }
    });
</script>

<?php get_footer(); ?>
