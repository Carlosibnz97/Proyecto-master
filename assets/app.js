/*
 * Benetfico — JS principal
 * Aquí se importan los estilos, librerías externas y se gestiona
 * toda la lógica del panel de accesibilidad.
 */

// Estilos
import './styles/app.css';
import './styles/carousel.css';

// Stimulus (controladores interactivos)
import './bootstrap';

// Iconos Font Awesome
import '@fortawesome/fontawesome-free/css/all.min.css';
import '@fortawesome/fontawesome-free/js/all.js';


/* ---------------------------------------------------------------
   Panel de accesibilidad
   --------------------------------------------------------------- */
document.addEventListener('DOMContentLoaded', () => {
    const html = document.documentElement;
    const fab = document.getElementById('a11yFab');
    const panel = document.getElementById('a11yPanel');
    const ruler = document.getElementById('readingRuler');

    // Si los elementos no existen en la página, no seguimos
    if (!fab || !panel) return;

    // Funciones para guardar/cargar preferencias del usuario
    const save = (k, v) => localStorage.setItem('benetfico-' + k, v);
    const load = (k) => localStorage.getItem('benetfico-' + k);

    // Abrir/cerrar el panel al pulsar el botón flotante
    fab.addEventListener('click', () => {
        const isOpen = panel.classList.toggle('open');
        fab.setAttribute('aria-expanded', isOpen);
    });

    // Cerrar el panel con la tecla Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && panel.classList.contains('open')) {
            panel.classList.remove('open');
            fab.setAttribute('aria-expanded', 'false');
            fab.focus();
        }
    });

    // Cerrar el panel si se hace clic fuera de él
    document.addEventListener('click', (e) => {
        if (!panel.contains(e.target) && !fab.contains(e.target) && panel.classList.contains('open')) {
            panel.classList.remove('open');
            fab.setAttribute('aria-expanded', 'false');
        }
    });

    /* --- Selector de tema visual --- */
    const themeButtons = document.querySelectorAll('.a11y-theme-btn');
    const currentTheme = load('theme') || 'light';

    // Marcar el botón del tema activo
    themeButtons.forEach(btn => {
        if (btn.dataset.theme === currentTheme) btn.classList.add('active');
        else btn.classList.remove('active');

        btn.addEventListener('click', () => {
            const theme = btn.dataset.theme;
            html.setAttribute('data-theme', theme);
            save('theme', theme);
            themeButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });

    /* --- Control de tamaño de fuente --- */
    const slider = document.getElementById('a11yFontSize');
    const sliderValue = document.getElementById('a11yFontValue');
    const savedFontSize = load('fontsize') || '100';

    slider.value = savedFontSize;
    sliderValue.textContent = savedFontSize + '%';

    slider.addEventListener('input', () => {
        const val = slider.value;
        html.style.fontSize = val + '%';
        sliderValue.textContent = val + '%';
        save('fontsize', val);
    });

    /* --- Toggles de opciones de accesibilidad ---
     * Cada toggle guarda su estado en localStorage y aplica
     * un data-attribute al <html> para que el CSS reaccione.
     */
    function setupToggle(checkboxId, dataAttr, storageKey) {
        const checkbox = document.getElementById(checkboxId);
        if (!checkbox) return;

        const saved = load(storageKey) === 'true';
        checkbox.checked = saved;
        if (saved) html.setAttribute('data-' + dataAttr, 'true');
        else html.removeAttribute('data-' + dataAttr);

        checkbox.addEventListener('change', () => {
            if (checkbox.checked) {
                html.setAttribute('data-' + dataAttr, 'true');
                save(storageKey, 'true');
            } else {
                html.removeAttribute('data-' + dataAttr);
                save(storageKey, 'false');
            }
        });
    }

    setupToggle('a11yDyslexic', 'dyslexic', 'dyslexic');
    setupToggle('a11yReduceMotion', 'reduce-motion', 'reduce-motion');
    setupToggle('a11yReadingRuler', 'reading-ruler', 'reading-ruler');
    setupToggle('a11yHighlightLinks', 'highlight-links', 'highlight-links');
    setupToggle('a11yReadingMode', 'reading-mode', 'reading-mode');

    /* --- Regla de lectura ---
     * Sigue el ratón verticalmente para ayudar a no perder la línea. */
    document.addEventListener('mousemove', (e) => {
        if (html.getAttribute('data-reading-ruler') === 'true' && ruler) {
            ruler.style.top = (e.clientY - 17) + 'px';
        }
    });

    /* --- Atajos de teclado ---
     * Alt+A  → abrir/cerrar panel
     * Alt+R  → regla de lectura
     * Alt+D  → fuente para dislexia
     * Alt+1…6 → cambiar entre temas
     */
    const themes = ['light', 'dark', 'high-contrast', 'deuteranopia', 'protanopia', 'tritanopia'];

    document.addEventListener('keydown', (e) => {
        if (!e.altKey) return;

        switch (e.key.toLowerCase()) {
            case 'a':
                e.preventDefault();
                fab.click();
                break;
            case 'r':
                e.preventDefault();
                const rulerCb = document.getElementById('a11yReadingRuler');
                if (rulerCb) { rulerCb.checked = !rulerCb.checked; rulerCb.dispatchEvent(new Event('change')); }
                break;
            case 'd':
                e.preventDefault();
                const dysCb = document.getElementById('a11yDyslexic');
                if (dysCb) { dysCb.checked = !dysCb.checked; dysCb.dispatchEvent(new Event('change')); }
                break;
            case '1': case '2': case '3': case '4': case '5': case '6':
                e.preventDefault();
                const idx = parseInt(e.key) - 1;
                if (themes[idx]) {
                    html.setAttribute('data-theme', themes[idx]);
                    save('theme', themes[idx]);
                    themeButtons.forEach(b => {
                        b.classList.toggle('active', b.dataset.theme === themes[idx]);
                    });
                }
                break;
        }
    });

    /* --- Detección automática de preferencias del sistema ---
     * Si es la primera visita, se adapta al modo oscuro o
     * movimiento reducido del sistema operativo del usuario.
     */
    if (!load('theme')) {
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            html.setAttribute('data-theme', 'dark');
            themeButtons.forEach(b => b.classList.toggle('active', b.dataset.theme === 'dark'));
        }
    }
    if (!load('reduce-motion')) {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            html.setAttribute('data-reduce-motion', 'true');
            const rmCb = document.getElementById('a11yReduceMotion');
            if (rmCb) rmCb.checked = true;
        }
    }
});