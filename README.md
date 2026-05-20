# Winduu Theme

Tema WordPress para Winduu construido con arquitectura de componentes reutilizables.

---

## Requisitos

- **VS Code** (recomendado)
- **Live Sass Compiler** (extensión de VS Code)
- **Local WP** o servidor local con WordPress

---

## Guía de Desarrollo Local

Esta sección describe los pasos necesarios para configurar el entorno de desarrollo en tu máquina local utilizando **LocalWP**.

### 1. Configuración del Entorno
1. Descarga e instala [LocalWP](https://localwp.com/).
2. Abre LocalWP y crea un nuevo sitio (ej: `winduu-dev`).
3. En VS Code, instala la extensión **"Live Sass Compiler"** de Glenn Marks para la compilación automática de estilos.

### 2. Instalación del Tema
Los temas de WordPress deben estar en la carpeta `/app/public/wp-content/themes/` de tu sitio local.

1. Abre tu terminal y navega a la carpeta de temas:
   ```bash
   cd /ruta/hacia/tu/sitio/app/public/wp-content/themes/
   ```
2. Clona el repositorio:
   ```bash
   git clone git@github.com:cescaba/winduu-theme.git
   ```
3. Abre la carpeta `winduu-theme` en VS Code. La configuración de compilación se cargará automáticamente.

### 3. Flujo de Trabajo
Para desarrollar nuevas funcionalidades o corregir errores:

1. **Crear una rama**: `git checkout -b feature/nombre-funcionalidad`
2. **Compilar SCSS**: Haz clic en **"Watch Sass"** en la barra inferior de VS Code. Los cambios en `assets/scss/` se reflejarán automáticamente en el sitio local.
3. **Añadir nuevas páginas**:
   - Crea un archivo con el formato `page-{slug}.php`. Puedes usar `page-politica-de-privacidad.php` como base.
   - **Importante**: Debes crear la página manualmente en el panel de WordPress (`Páginas > Añadir nueva`) con el mismo slug para que la plantilla se asigne.
4. **Hacer Commit**: `git commit -m "feat: descripción"`

---

## Despliegue a Producción

El despliegue es **automático** a través de GitHub Actions hacia el servidor SFTP.

1. **Pull Request**: Sube tu rama a GitHub y crea un Pull Request (PR) hacia la rama `main` o `develop` (según corresponda).
2. **Merge**: Al hacer merge, GitHub Actions compilará el SCSS, minificará el CSS y subirá los archivos automáticamente.
3. **Activación**: Si has desplegado una página nueva, recuerda crearla manualmente en el WordPress de producción para que el slug coincida con tu nuevo archivo `page-{slug}.php`.

---

## Estructura del Proyecto

```
winduu/
├── .github/
│   └── workflows/
│       └── deploy.yml           # Automatización de deploy
│
├── .vscode/
│   └── settings.json            # Configuración compartida (Live Sass Compiler)
│
├── assets/
│   ├── fonts/                   # Fuentes locales (Inter Tight)
│   ├── icons/                   # SVGs e íconos
│   ├── images/                  # Imágenes del tema
│   ├── js/
│   │   └── components/          # JavaScript por componente
│   └── scss/
│       ├── abstracts/           # Variables, mixins
│       ├── base/                # Reset, tipografía, layout, fonts
│       └── components/          # Estilos por componente (BEM)
│
├── inc/                         # Funciones PHP auxiliares
│
├── template-parts/
│   └── components/              # Componentes PHP reutilizables
│
├── functions.php                # Configuración principal del tema
├── header.php                   # Header del sitio
├── footer.php                   # Footer del sitio
├── index.php                    # Template principal
├── style.css                    # CSS compilado (ignorado en git)
└── package.json                 # Dependencias y scripts npm
```

---

## Arquitectura SCSS

### Orden de imports (assets/scss/style.scss)

```scss
// 1. Abstracts (variables, configuración)
@import 'abstracts/variables';

// 2. Base (estilos globales)
@import 'base/fonts';
@import 'base/reset';
@import 'base/typography';
@import 'base/layout';

// 3. Componentes (BEM)
@import 'components/header';
@import 'components/footer';
@import 'components/home';
// ... más componentes
```

### Variables disponibles

```scss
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

### Mixins de tipografía

```scss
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

---

## Componentes Reutilizables

### Crear un componente

1. **PHP** → `template-parts/components/mi-componente.php`
2. **SCSS** → `assets/scss/components/_mi-componente.scss`
3. **JS** (opcional) → `assets/js/components/mi-componente.js`
4. Importar SCSS en `assets/scss/style.scss`
5. Encolar JS en `functions.php` si es necesario

### Usar un componente

```php
get_template_part('template-parts/components/mi-componente', null, [
    'param1' => 'valor1',
    'param2' => 'valor2'
]);
```

---

## Header - Data Attributes

El botón de contacto del header cambia de estilo según la sección visible:

```html
<!-- Sección oscura: botón con fondo negro -->
<section data-header-theme="dark">
    ...
</section>

<!-- Elemento claro dentro de sección oscura: botón vuelve a blur -->
<div data-header-theme="light">
    ...
</div>
```

**Prioridad:** `light` > `dark` > default

---

## Scripts npm (alternativos)

Si prefieres npm en lugar de Live Sass Compiler:

```bash
npm install           # Instalar dependencias
npm run watch         # Watch mode (desarrollo)
npm run compile:dev   # Compilar una vez
npm run build         # Build producción (minificado)
```

---

## Convenciones

### CSS (BEM)

```scss
.componente { }              // Bloque
.componente__elemento { }    // Elemento
.componente--modificador { } // Modificador
```

### Archivos SCSS

- Prefijo con guión bajo: `_nombre-componente.scss`

### Commits

```
feat: nueva funcionalidad
fix: corrección de bug
style: cambios de estilo
refactor: refactorización
docs: documentación
```

---

## Troubleshooting

### Live Sass Compiler no compila

1. Verificar que la extensión esté instalada
2. Click en "Watch Sass" en la barra inferior de VS Code
3. Revisar errores de sintaxis en SCSS

### Cambios no se ven en producción

1. Verificar que el push fue a `main`
2. Revisar GitHub Actions (debe estar en verde)
3. Limpiar cache del navegador

### Error en GitHub Actions

1. Ir a pestaña "Actions" en GitHub
2. Click en el workflow fallido
3. Revisar logs del paso con error
