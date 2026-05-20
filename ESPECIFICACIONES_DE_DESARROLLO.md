# Guía de Estilos de Desarrollo -- WINDUU

## 1. Uso de Contenedores

Todas las secciones deben utilizar obligatoriamente las clases:

-   `container`
-   `contenedor-paddings`

Estas clases gestionan automáticamente: - Márgenes laterales - Padding
superior e inferior

------------------------------------------------------------------------

## 2. Espacios Iniciales y Finales de Página

Existen **dos clases** para el separador superior según el tipo de página. El separador inferior es siempre el mismo.

### Páginas CON slider (hero full-bleed)

El slider llega hasta el borde superior de la pantalla, por lo que el espaciador superior es el estándar:

```html
<!-- Arriba -->
<div class="espacio-arriba-page" data-header-theme="dark"></div>
<!-- Abajo -->
<div class="espacio-arriba-page" data-header-theme="dark"></div>
```

### Páginas SIN slider

El contenido empieza bajo el header. Se usa `espacio-arriba-sin-slider-page` **solo arriba** para compensar la altura del header fijo. Abajo se usa siempre `espacio-arriba-page`.

```html
<!-- Arriba — SOLO en páginas sin slider -->
<div class="espacio-arriba-sin-slider-page" data-header-theme="dark"></div>
<!-- Abajo — igual en todas las páginas -->
<div class="espacio-arriba-page" data-header-theme="dark"></div>
```

### Valores de los separadores

| Clase | Escritorio | Tablet | Móvil | Uso |
|-------|-----------|--------|-------|-----|
| `espacio-arriba-page` | 90px | 64px | 48px | Top (con slider) · Bottom (siempre) |
| `espacio-arriba-sin-slider-page` | 70px | 72px | 64px | Top (sin slider) |

> **Total espaciado superior sin slider** = `espacio-arriba-sin-slider-page` + `contenedor-paddings` top:
> - Escritorio: 70 + 90 = **160px**
> - Tablet: 72 + 64 = **136px**
> - Móvil: 64 + 48 = **112px**

------------------------------------------------------------------------

## 3. Sistema de Espaciado de Páginas (Estructura "Hamburguesa")

El espaciado de páginas se estructura como una "hamburguesa", con espaciado superior, medio (entre secciones) e inferior:

### Valores Estándar

| Breakpoint | Arriba/Abajo | Entre Secciones |
|-----------|---------|---------|
| **Escritorio** (>1118px) | 180px | 90px |
| **Tablet** (768px - 1118px) | 128px | 64px |
| **Móvil** (<768px) | 96px | 48px |

### Estructura

```
┌─────────────────────────────┐
│  Header                     │
├─────────────────────────────┤
│  180px (Escritorio)         │ ← Arriba (espacio-arriba-page)
├─────────────────────────────┤
│  Contenido Sección 1        │
├─────────────────────────────┤
│  90px (Escritorio)          │ ← Entre Secciones
├─────────────────────────────┤
│  Contenido Sección 2        │
├─────────────────────────────┤
│  180px (Escritorio)         │ ← Abajo (espacio-arriba-page)
├─────────────────────────────┤
│  Footer                     │
└─────────────────────────────┘
```

### Implementación

**Para el espaciado arriba y abajo de la página:**
- Usar la clase `.espacio-arriba-page` (como espaciador visual)
- Conjuntamente con `.contenedor-paddings` en las secciones principales

**Para el espaciado entre secciones internas:**
- Aplicar `margin-bottom` o `padding-bottom` en elementos que separan:
  - Títulos de secciones (`.section-title`)
  - Subtítulos (`.section-subtitle`)
  - Contenedores de elementos (`.calculator-section`, etc.)

### Ejemplo SCSS (Entre Secciones)

``` scss
.elemento {
    margin-bottom: 90px;  // Escritorio

    @media (max-width: $bp-tablet-main) {
        margin-bottom: 64px;  // Tablet
    }

    @media (max-width: $bp-mobile) {
        margin-bottom: 48px;   // Móvil
    }
}
```

### Notas

- Los valores de arriba/abajo (180/128/96) se obtienen sumando dos `espacio-arriba-page` (90+90, 64+64, 48+48)
- El espaciado entre secciones es la mitad: 90px, 64px, 48px respectivamente
- Estos valores garantizan consistencia visual y proporción equilibrada en todas las páginas
- Alterar estos valores requiere validación previa con el equipo de diseño

------------------------------------------------------------------------

## 4. Secciones Full Width (Ancho Completo)

Cuando una sección deba ocupar todo el ancho de la pantalla:

-   Crear una etiqueta `<section>` full width.
-   Incluir dentro un contenedor con clase `container`.

### Estructura recomendada:

``` html
<section class="nombre-seccion" data-header-theme="dark">
    <div class="container">
        <!-- Contenido interno -->
    </div>
</section>
```

------------------------------------------------------------------------

## 5. Secciones con Tarjetas o Componentes Internos

Aunque el diseño inicial no coincida con el ancho del contenedor
(1404px), siempre se debe:

-   Utilizar el ancho estándar del contenedor.
-   Permitir que los componentes internos se distribuyan
    automáticamente.

### Configuración recomendada:

``` css
display: grid;
gap: XXX; /* gap definido en Figma */
grid-template-columns: repeat(Y, 1fr); /* Y = cantidad de componentes */
```

------------------------------------------------------------------------

## 5.1 Requisitos de Uso por Componente

Algunos componentes gestionan internamente su propio `<div class="container">` y requieren un contexto específico en la página que los invoca.

### COM02 — Cartas Transparentes (`COM02-cartas-transparentes`)

**El componente debe estar siempre dentro de un `<section class="container">`.**

El componente gestiona internamente su comportamiento responsive:

- **Escritorio:** el padre `.container` aplica `max-width` y centrado estándar.
- **Tablet (`≤ 1194px`):** el componente sobreescribe el `.container` interno a `width: 100%; padding: 0` para que las cards lleguen al borde completo del viewport.

**Uso correcto:**
```php
<section class="container">
    <?php get_template_part('template-parts/components/COM02-cartas-transparentes', null, [...]); ?>
</section>
```

**Incorrecto — no omitir `container` en el padre:**
```php
// ❌ El componente pierde el centrado en escritorio
<section>
    <?php get_template_part('template-parts/components/COM02-cartas-transparentes', ...); ?>
</section>
```

------------------------------------------------------------------------

## 6. Comportamiento Sticky

Cuando una página incluya un elemento con comportamiento `sticky`:

-   Debe desactivarse automáticamente al llegar al footer.
-   No debe superponerse ni invadir el área del footer.

------------------------------------------------------------------------

## 7. Secciones Móviles Tipo Slider Horizontal

Para secciones en móvil que funcionen como slider horizontal mediante
scroll:

### Reglas obligatorias:

-   La primera tarjeta debe tener `padding-left: 20px;`
-   La última tarjeta debe tener `padding-right: 20px;`

### Configuración de la grilla:

``` css
display: grid;
gap: 12px;
grid-auto-columns: 320px;
grid-auto-flow: column;
grid-template-columns: none;
margin-left: -20px;
margin-right: -20px;
overflow-x: auto;
overflow-y: hidden;
padding-left: 20px;
padding-right: 20px;
padding-bottom: 6px;
scrollbar-width: none;
```

------------------------------------------------------------------------

## 8. Estados de Botones

-   Todos los botones deben tener estado `hover` obligatorio.
-   Cuando exista un grupo de botones, debe definirse también un estado
    `activo`.
-   Si el diseño no especifica estados, consultar previamente con César.

------------------------------------------------------------------------

## 9. Elementos Flotantes con Congelación en Footer

### Comportamiento Estándar

Un elemento flotante mantiene `position: fixed` durante el scroll, pero se "congela" (deja de flotar) cuando el footer se hace visible en el viewport. Al scrollear hacia arriba y el footer sale de la vista, el elemento retoma su comportamiento flotante.

**Casos de uso:**
- Menús de navegación flotantes en móvil
- Sidebars con índice de contenido
- Elementos que no deben invadir el área del footer

### Flujo Visual

```
Fase 1: Footer no visible
├─ Elemento en position: fixed
└─ Flota en posición constante

Fase 2: Usuario scrollea
├─ Elemento mantiene posición fija
└─ Contenido pasa bajo el elemento

Fase 3: Footer entra en viewport
├─ Elemento CONGELA (deja de flotar)
├─ Scrollea normalmente con la página
└─ Se mueve hacia arriba junto al footer

Fase 4: Usuario scrollea hacia arriba
├─ Footer sale de viewport
└─ Elemento retoma posición flotante
```

### Reglas Obligatorias

#### 1. Posicionamiento
- Usar `position: fixed` con valor `top` inicial
- El elemento NO debe invadir ni sobreponerse al footer
- Z-index debe ser menor que el header para no cubrir navegación principal

#### 2. Espaciador (Spacer)
- Crear un elemento `<div>` que reserve espacio en el flujo del documento
- El spacer debe tener el mismo alto que el elemento flotante
- Usar fondo blanco (`background-color: #FFFFFF`) para evitar que contenido trasero sea visible

#### 3. Cálculo de Congelación
- Detectar cuándo el footer entra en el viewport
- Freezepoint = posición del footer en documento - altura del viewport
- Cuando `scrollY > freezepoint`, el elemento deja de flotar y se mueve con el footer

#### 4. Transición Suave
- No debe haber saltos visuales al cambiar de flotante a congelado
- Usar una fórmula continua: `top = topBase - max(0, scrollY - freezePoint)`
- Actualizar en cada evento de scroll con `requestAnimationFrame` o scroll listener pasivo

#### 5. Responsive
- Comportamiento unificado en desktop, tablet y móvil
- Ajustar visibilidad por breakpoint (ej: solo visible en móvil)
- Si es sidebar, sincronizar width/left con su contenedor wrapper

#### 6. Listeners
- Usar scroll listener con `{ passive: true }` para mejor performance
- Recalcular freezepoint en evento `resize`
- Considerar `ResizeObserver` si el layout cambia dinámicamente

---

------------------------------------------------------------------------

# Sistema de Diseño

## Variables Disponibles

``` scss
// Colores
$color-lima:        #C1F945;
$color-gris-claro:  #EAE5E0;
$color-gris-medio:  #CDC1B4;
$color-gris-oscuro: #787460;
$color-negro:       #1A1A1A;
$color-blanco:      #FFFFFF;

// Tipografía
$font-primary: 'Inter Tight', sans-serif;
$fw-light: 300;
$fw-regular: 400;
$fw-medium: 500;

// Breakpoints
$bp-desktop: 1424px;
$bp-tablet:  1118px;
$bp-mobile:  768px;
```

------------------------------------------------------------------------

## Mixins de Tipografía

``` scss
// Headings
@include head-xlarge;      // 96px
@include head-large;       // 48px
@include head-medium;      // 36px
@include head-small;       // 30px
@include head-xsmall;      // 24px

// Paragraphs
@include paragraph-xlarge; // 24px
@include paragraph-large;  // 18px
@include paragraph-medium; // 16px
@include paragraph-small;  // 14px
@include paragraph-xsmall; // 12px

// Otros
@include menu-text;        // 14px - para menús
@include button-text;      // 18px - para botones
@include detail-text;      // 14px medium
@include detail-text-small;// 12px medium uppercase
```

------------------------------------------------------------------------

# Componentes de Botones

## Consideraciones Técnicas

En Figma el ancho del contenedor de texto se redondea automáticamente,
lo que puede provocar diferencias de píxeles respecto al desarrollo.

Se ha implementado un script JS que redondea el ancho al renderizar los
botones para mantener consistencia visual.

------------------------------------------------------------------------

## Botón Principal (WordPress)

Se utiliza como componente mediante `get_template_part`:

``` php
get_template_part('template-parts/elementos/principal-button', null, [
  'primary_text'  => 'Descargar catalogo',
  'primary_href'  => '#',
  'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
]);
```

------------------------------------------------------------------------

## 10. Estructura Estándar de Páginas

### Clases Obligatorias (Global)

Estas clases son **obligatorias en TODAS las páginas**:

| Clase | Ubicación | Función |
|-------|-----------|---------|
| `site-content` | `<div>` envolvente | Envuelve todo el contenido (después header) |
| `main#primary` | `<main>` | Contenedor semántico principal |
| `espacio-arriba-page` | `<div>` | Separación visual superior e inferior de la página |
| `contenedor-paddings` | `<section>` | Padding superior/inferior automático |
| `container` | `<div>` | Ancho máximo (1404px) + márgenes laterales |

### Clases Personalizadas (Por Página)

Cada página define sus propias clases usando patrón **BEM**:

```
.nombre-pagina { } = Bloque principal
.nombre-pagina__section { } = Sección dentro de la página
.nombre-pagina__title { } = Elemento específico
.nombre-pagina--activo { } = Modificador de estado
```

Todas las clases personalizadas deben estar en archivo SCSS: `assets/scss/pages/nombre-pagina.scss`

---

### Plantilla Simplificada — CON slider

```php
<?php
/**
 * Template para página [Nombre]
 *
 * @package winduu
 */

get_header(); ?>

<!-- ESTRUCTURA OBLIGATORIA -->
<div class="site-content" data-header-theme="dark">
    <main id="primary">
        <div class="espacio-arriba-page" data-header-theme="dark"></div>

        <!-- SECCIÓN 1 -->
        <section class="nombre-pagina__seccion-uno contenedor-paddings">
            <div class="nombre-pagina__layout container">
                <h1 class="nombre-pagina__title">Título Sección</h1>
                <!-- 3 elementos de contenido -->
                <p>Contenido punto 1</p>
                <p>Contenido punto 2</p>
                <p>Contenido punto 3</p>
            </div>
        </section>

        <!-- SECCIÓN 2 -->
        <section class="nombre-pagina__seccion-dos contenedor-paddings">
            <div class="nombre-pagina__layout container">
                <h2 class="nombre-pagina__subtitle">Subtítulo Sección</h2>
                <!-- 3 elementos de contenido -->
                <div>Elemento 1</div>
                <div>Elemento 2</div>
                <div>Elemento 3</div>
            </div>
        </section>

        <div class="espacio-arriba-page" data-header-theme="dark"></div>
    </main><!-- #primary -->
</div><!-- .site-content -->

<?php get_footer(); ?>
```

---

### Plantilla Simplificada — SIN slider

Usar como base para cualquier página que empiece directamente con contenido bajo el header (sin hero/slider). Ver también `page-template-sin-slider.php` en la raíz del tema.

```php
<?php
/**
 * Template Name: [Nombre de Página]
 *
 * @package winduu
 */

get_header(); ?>

<div class="site-content" data-header-theme="dark">
    <main class="nombre-pagina">

        <!-- Separador superior SIN slider (compensa altura del header) -->
        <div class="espacio-arriba-sin-slider-page" data-header-theme="dark"></div>

        <!-- SECCIÓN 1 -->
        <section class="nombre-pagina__seccion-uno contenedor-paddings">
            <div class="nombre-pagina__layout container">
                <h1 class="nombre-pagina__title">Título de la página</h1>
                <!-- Contenido de la sección -->
            </div>
        </section>

        <!-- SECCIÓN 2 (opcional) -->
        <section class="nombre-pagina__seccion-dos contenedor-paddings">
            <div class="container">
                <h2 class="nombre-pagina__subtitle">Subtítulo</h2>
                <!-- Contenido de la sección -->
            </div>
        </section>

        <!-- Separador inferior — igual en todas las páginas -->
        <div class="espacio-arriba-page" data-header-theme="dark"></div>

    </main>
</div>

<?php get_footer(); ?>
```

**Diferencias clave respecto a la plantilla con slider:**
- `espacio-arriba-sin-slider-page` en lugar de `espacio-arriba-page` al inicio
- El `<main>` lleva clase BEM de la página (no `id="primary"`)
- No hay sección hero ni slider antes del primer `contenedor-paddings`

---

### Estructura Explicada

```
┌─────────────────────────────────────────┐
│ get_header()  [Header Componente]       │ ← Logo, menú, etc.
├─────────────────────────────────────────┤
│ site-content (div)                      │ ← OBLIGATORIO
│ ├─ main#primary                         │ ← OBLIGATORIO
│ │  ├─ espacio-arriba-page               │ ← OBLIGATORIO (separación superior)
│ │  │
│ │  ├─ section.contenedor-paddings       │ ← OBLIGATORIO (estructura base)
│ │  │  └─ div.container                  │ ← OBLIGATORIO (ancho máximo)
│ │  │     └─ [Contenido de página]       │ ← Clases personalizadas
│ │  │
│ │  ├─ section.contenedor-paddings       │ ← Otra sección si hay
│ │  │  └─ div.container
│ │  │
│ │  └─ espacio-arriba-page               │ ← OBLIGATORIO (separación inferior)
│
├─────────────────────────────────────────┤
│ get_footer()  [Footer Componente]       │
└─────────────────────────────────────────┘
```

### Checklist

- [ ] Archivo: `page-[nombre].php` en raíz del tema
- [ ] Estructura: `site-content` → `main#primary` → secciones
- [ ] Cada sección: `contenedor-paddings` + `container`
- [ ] Clases personalizadas siguen BEM: `.nombre-pagina__elemento`
- [ ] SCSS en: `assets/scss/pages/nombre-pagina.scss`
- [ ] SCSS importado en: `assets/scss/style.scss`

---

## Notas Finales

-   No crear estructuras personalizadas fuera del sistema de
    contenedores.
-   No modificar breakpoints sin validación previa.
-   No crear botones fuera de los componentes oficiales.
-   Ante cualquier duda visual o funcional, consultar antes de
    implementar.

## Consideraciones Clave para un Diseño 100% Responsivo

Es **fundamental** que, durante el desarrollo, se respeten estrictamente las especificaciones definidas en Figma para garantizar que el diseño sea verdaderamente responsivo.

### Alturas y Gaps

- Las **alturas** definidas en Figma deben respetarse al 100%.
- Los **gaps (espaciados)** entre elementos deben implementarse exactamente como están especificados.
- No se deben ajustar manualmente los espacios para “compensar visualmente” otros elementos.

El sistema de espaciado es parte estructural del diseño. Alterarlo rompe la coherencia visual y afecta directamente el comportamiento responsive.

### Anchos de los elementos

- Los **anchos no deben forzarse manualmente**.
- Deben calcularse automáticamente mediante:
  - `grid`
  - `flex`
  - Unidades relativas
  - Sistema de contenedores definido

El ancho debe adaptarse de forma natural al contenedor y al breakpoint correspondiente.

### Objetivo

Respetar estas reglas garantiza:

- Consistencia visual entre diseño y desarrollo.
- Correcto comportamiento en todos los breakpoints.
- Escalabilidad del sistema de diseño.
- Menor deuda técnica a futuro.

Cualquier desviación respecto a Figma debe validarse antes de implementarse.