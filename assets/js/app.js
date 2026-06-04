/**
 * CR Tools — App.js (ES2024 Module)
 * Módulo principal: dark mode, indicadores, utilidades globales
 * 
 * @version 1.0.0
 */

'use strict';

// ── Dark Mode ──────────────────────────────────────────────────
const ThemeManager = (() => {
    const STORAGE_KEY = 'cr-theme';
    const HTML        = document.documentElement;

    const icons  = { dark: 'fa-sun',  light: 'fa-moon' };
    const labels = { dark: 'Tema Claro', light: 'Tema Oscuro' };

    function getPreferred() {
        const stored = localStorage.getItem(STORAGE_KEY);
        if (stored) return stored;
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function apply(theme) {
        HTML.setAttribute('data-bs-theme', theme);
        localStorage.setItem(STORAGE_KEY, theme);

        // Update all toggle icons
        document.querySelectorAll('[id^="darkIcon"]').forEach(el => {
            el.className = `fa-solid ${icons[theme]}`;
        });
        document.querySelectorAll('[id^="darkLabel"]').forEach(el => {
            el.textContent = labels[theme];
        });

        // Update meta theme-color
        const meta = document.querySelector('meta[name="theme-color"]');
        if (meta) meta.content = theme === 'dark' ? '#0d1117' : '#003366';

        // Update Chart.js defaults if charts exist
        updateChartDefaults(theme);
    }

    function toggle() {
        const current = HTML.getAttribute('data-bs-theme') || 'light';
        apply(current === 'dark' ? 'light' : 'dark');
    }

    function init() {
        apply(getPreferred());
        document.querySelectorAll('[id^="darkToggle"]').forEach(btn => {
            btn.addEventListener('click', toggle);
        });
        // Listen system preference change
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem(STORAGE_KEY)) apply(e.matches ? 'dark' : 'light');
        });
    }

    return { init, apply, toggle, getPreferred };
})();

// ── Chart.js Theme Sync ────────────────────────────────────────
function updateChartDefaults(theme) {
    if (typeof Chart === 'undefined') return;
    const isDark = theme === 'dark';
    Chart.defaults.color           = isDark ? '#8b949e' : '#6b7280';
    Chart.defaults.borderColor     = isDark ? '#30363d' : '#e2e8f0';
    Chart.defaults.plugins.legend.labels.color = isDark ? '#e6edf3' : '#1f2937';
    // Re-render any active charts
    Object.values(Chart.instances).forEach(chart => chart.update('none'));
}

// ── Indicadores Bar ────────────────────────────────────────────
const IndicadoresBar = (() => {
    const ENDPOINTS = {
        uf:    '/api/uf.php',
        utm:   '/api/utm.php',
        dolar: '/api/dolar.php',
        ipc:   '/api/ipc.php',
    };

    const formatCLP = (n) => new Intl.NumberFormat('es-CL', {
        style: 'currency', currency: 'CLP', minimumFractionDigits: 2, maximumFractionDigits: 2
    }).format(n);

    const formatUSD = (n) => new Intl.NumberFormat('es-CL', {
        style: 'currency', currency: 'CLP', minimumFractionDigits: 2
    }).format(n);

    async function fetchAll() {
        try {
            const res  = await fetch('/api/indicadores.php', { signal: AbortSignal.timeout(8000) });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();

            if (data.uf?.valor)    updateEl('val-uf',    formatCLP(data.uf.valor));
            if (data.utm?.valor)   updateEl('val-utm',   formatCLP(data.utm.valor));
            if (data.dolar?.valor) updateEl('val-dolar', formatUSD(data.dolar.valor));
            if (data.ipc?.actual !== undefined) {
                updateEl('val-ipc', data.ipc.actual.toFixed(1) + '%');
            }

            const updated = document.getElementById('ind-updated');
            if (updated) {
                updated.textContent = 'Actualizado: ' + new Date().toLocaleTimeString('es-CL', {
                    hour: '2-digit', minute: '2-digit'
                });
            }
        } catch (err) {
            const updated = document.getElementById('ind-updated');
            if (updated) updated.textContent = 'Sin conexión';
        }
    }

    function updateEl(id, val) {
        const el = document.getElementById(id);
        if (el) {
            el.textContent = val;
            el.classList.add('animate-fade-in');
            setTimeout(() => el.classList.remove('animate-fade-in'), 500);
        }
    }

    function init() {
        fetchAll();
        // Refresh cada 15 minutos
        setInterval(fetchAll, 15 * 60 * 1000);
    }

    return { init, fetchAll };
})();

// ── Number Formatting Utilities ────────────────────────────────
export const Fmt = {
    /**
     * Formatear número como pesos CLP.
     */
    clp(n, decimals = 0) {
        return new Intl.NumberFormat('es-CL', {
            style: 'currency',
            currency: 'CLP',
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        }).format(n);
    },

    /**
     * Formatear número con separador de miles (sin símbolo).
     */
    number(n, decimals = 2) {
        return new Intl.NumberFormat('es-CL', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        }).format(n);
    },

    /**
     * Formatear porcentaje.
     */
    pct(n, decimals = 1) {
        return n.toFixed(decimals) + '%';
    },

    /**
     * Parsear input numérico (acepta punto o coma como decimal).
     */
    parseInput(str) {
        if (!str) return 0;
        const clean = String(str).replace(/\./g, '').replace(',', '.');
        const val   = parseFloat(clean);
        return isNaN(val) ? 0 : val;
    },

    /**
     * Parsear input CLP (remover $ y puntos).
     */
    parseCLP(str) {
        if (!str) return 0;
        const clean = String(str).replace(/[$\s.]/g, '').replace(',', '.');
        const val   = parseFloat(clean);
        return isNaN(val) ? 0 : val;
    },
};

// ── Toast notifications ────────────────────────────────────────
export const Toast = {
    show(message, type = 'info', duration = 3500) {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            const isMobile = window.innerWidth < 576;
            container.style.cssText = `
                position: fixed;
                ${isMobile ? 'left: 1rem; right: 1rem; bottom: 1rem;' : 'bottom: 1.5rem; right: 1.5rem;'}
                z-index: 9999; display: flex; flex-direction: column;
                gap: 0.5rem; max-width: ${isMobile ? '100%' : '350px'};
            `;
            document.body.appendChild(container);
        }

        const icons = { success: 'fa-circle-check', error: 'fa-circle-xmark', info: 'fa-circle-info', warning: 'fa-triangle-exclamation' };
        const colors = { success: '#28a745', error: '#dc3545', info: '#00AEEF', warning: '#ffc107' };

        const toast = document.createElement('div');
        toast.style.cssText = `
            background: var(--surface-bg); border: 1px solid var(--surface-border);
            border-left: 4px solid ${colors[type]};
            border-radius: 0.75rem; padding: 0.85rem 1.1rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            display: flex; align-items: center; gap: 0.75rem;
            font-size: 0.875rem; font-weight: 500; color: var(--text-primary);
            animation: fadeInUp 0.3s ease; min-width: 220px;
        `;
        toast.innerHTML = `
            <i class="fa-solid ${icons[type]}" style="color:${colors[type]}; font-size:1.1rem; flex-shrink:0;"></i>
            <span>${message}</span>
        `;

        container.appendChild(toast);
        setTimeout(() => {
            toast.style.animation = 'fadeIn 0.3s ease reverse';
            setTimeout(() => toast.remove(), 300);
        }, duration);
    },

    success: (msg) => Toast.show(msg, 'success'),
    error:   (msg) => Toast.show(msg, 'error'),
    info:    (msg) => Toast.show(msg, 'info'),
    warning: (msg) => Toast.show(msg, 'warning'),
};

// ── Clipboard helper ───────────────────────────────────────────
export async function copyToClipboard(text, successMsg = 'Copiado al portapapeles') {
    try {
        await navigator.clipboard.writeText(text);
        Toast.success(successMsg);
    } catch {
        Toast.error('No se pudo copiar');
    }
}

// ── Smooth scroll para anchors ─────────────────────────────────
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', (e) => {
            const target = document.querySelector(a.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}

// ── Stagger animations on scroll ──────────────────────────────
function initScrollAnimations() {
    if (!('IntersectionObserver' in window)) return;
    const obs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationPlayState = 'running';
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.animate-fade-in-up').forEach(el => {
        el.style.animationPlayState = 'paused';
        obs.observe(el);
    });
}

// ── Print helper ───────────────────────────────────────────────
export function printResults(titleExtra = '') {
    const title = document.title;
    if (titleExtra) document.title = title + ' — ' + titleExtra;
    window.print();
    document.title = title;
}

// ── Init ───────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    ThemeManager.init();
    IndicadoresBar.init();
    initSmoothScroll();
    initScrollAnimations();
});

// Exportar para uso en herramientas específicas
export { ThemeManager, IndicadoresBar };
