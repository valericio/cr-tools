/**
 * CR Tools — tools.js
 * Lógica de calculadoras cliente (IVA, Honorarios, Sueldo, Intereses)
 * 
 * @version 1.0.0
 */

'use strict';

import { Fmt, Toast, copyToClipboard, printResults } from './app.js';

// ── IVA Calculator ─────────────────────────────────────────────
export const IvaCalc = {
    IVA_RATE: 0.19,

    /**
     * Neto → Bruto (agrega IVA)
     */
    netoToBruto(neto) {
        const n    = Math.max(0, neto);
        const iva  = Math.round(n * this.IVA_RATE);
        const bruto = n + iva;
        return { neto: n, iva, bruto };
    },

    /**
     * Bruto → Neto (quita IVA)
     */
    brutoToNeto(bruto) {
        const b    = Math.max(0, bruto);
        const neto = Math.round(b / (1 + this.IVA_RATE));
        const iva  = b - neto;
        return { neto, iva, bruto: b };
    },

    /**
     * Obtener solo el IVA de un neto.
     */
    soloIva(neto) {
        return Math.round(Math.max(0, neto) * this.IVA_RATE);
    },
};

// ── Honorarios Calculator ──────────────────────────────────────
export const HonorariosCalc = {
    DEFAULT_RATE: 0.135, // 13.5% (ley 21.133)

    /**
     * Calcular retención.
     */
    calcular(bruto, tasaPct = 13.5) {
        const b         = Math.max(0, bruto);
        const tasa      = Math.max(0, Math.min(100, tasaPct)) / 100;
        const retencion = Math.round(b * tasa);
        const liquido   = b - retencion;
        return { bruto: b, retencion, liquido, tasa: tasaPct };
    },
};

// ── Sueldo Líquido Chile ───────────────────────────────────────
export const SueldoCalc = {
    // Tasas AFP (afiliado + empleado) — promedio ponderado
    AFP: {
        'Capital':   0.1144,
        'Cuprum':    0.1144,
        'Habitat':   0.1127,
        'PlanVital': 0.1069,
        'ProVida':   0.1141,
        'Modelo':    0.1058,
        'Uno':       0.1069,
    },
    SALUD_FONASA: 0.07,
    AFC_INDEFINIDO:  0.006,
    AFC_PLAZO_FIJO:  0.03,
    SUELDO_MINIMO:   500000, // $500.000 CLP (referencia 2025)

    calcular({ bruto, afp = 'Habitat', salud = 'fonasa', contrato = 'indefinido', afc = true }) {
        const b = Math.max(0, bruto);

        // AFP
        const tasaAfp    = this.AFP[afp] ?? this.AFP['Habitat'];
        const descAfp    = Math.round(b * tasaAfp);

        // Salud
        const tasaSalud  = this.SALUD_FONASA;
        const descSalud  = Math.round(b * tasaSalud);

        // AFC (Seguro de Cesantía)
        let descAfc = 0;
        if (afc) {
            const tasaAfc = contrato === 'indefinido' ? this.AFC_INDEFINIDO : this.AFC_PLAZO_FIJO;
            descAfc       = Math.round(b * tasaAfc);
        }

        const totalDescuentos = descAfp + descSalud + descAfc;
        const imponible       = b - descAfp - descSalud; // Base imponible renta
        const liquido         = b - totalDescuentos;

        return {
            bruto,
            descAfp,       tasaAfp:    (tasaAfp * 100).toFixed(2),
            descSalud,     tasaSalud:  (tasaSalud * 100).toFixed(1),
            descAfc,       contrato,
            totalDescuentos,
            imponible,
            liquido,
            afp,
        };
    },
};

// ── Interés Simple ─────────────────────────────────────────────
export const InteresSimple = {
    /**
     * I = C × r × t
     * @param {number} capital - Capital inicial
     * @param {number} tasaPct - Tasa anual en %
     * @param {number} tiempo  - Tiempo en años (puede ser fraccionario)
     */
    calcular(capital, tasaPct, tiempo) {
        const c = Math.max(0, capital);
        const r = Math.max(0, tasaPct) / 100;
        const t = Math.max(0, tiempo);

        const interes = c * r * t;
        const monto   = c + interes;

        return {
            capital: c,
            tasa: tasaPct,
            tiempo: t,
            interes: Math.round(interes),
            monto:   Math.round(monto),
        };
    },

    /**
     * Generar tabla de amortización mensual.
     */
    tablaAnual(capital, tasaPct, años) {
        const rows = [];
        for (let m = 1; m <= años * 12; m++) {
            const res = this.calcular(capital, tasaPct, m / 12);
            rows.push({ mes: m, interes: res.interes, monto: res.monto });
        }
        return rows;
    },
};

// ── Interés Compuesto ──────────────────────────────────────────
export const InteresCompuesto = {
    /**
     * M = C × (1 + r/n)^(n×t)
     * @param {number} capital    - Capital inicial
     * @param {number} tasaPct    - Tasa anual en %
     * @param {number} tiempo     - Tiempo en años
     * @param {number} n          - Capitalizaciones por año (1=anual, 12=mensual, etc.)
     */
    calcular(capital, tasaPct, tiempo, n = 12) {
        const c = Math.max(0, capital);
        const r = Math.max(0, tasaPct) / 100;
        const t = Math.max(0, tiempo);
        const periods = Math.max(1, n);

        const monto   = c * Math.pow(1 + r / periods, periods * t);
        const interes = monto - c;

        return {
            capital: c,
            tasa:    tasaPct,
            tiempo:  t,
            n:       periods,
            interes: Math.round(interes),
            monto:   Math.round(monto),
            factorCrecimiento: monto / c,
        };
    },

    /**
     * Generar curva de crecimiento año a año.
     */
    curva(capital, tasaPct, años, n = 12) {
        const puntos = [];
        for (let y = 0; y <= años; y++) {
            const r = this.calcular(capital, tasaPct, y, n);
            puntos.push({ año: y, monto: r.monto, interes: r.interes });
        }
        return puntos;
    },
};

// ── UF Conversor ───────────────────────────────────────────────
export const UFConversor = {
    valorUF: null,

    setValor(v) { this.valorUF = Math.max(0, v); },

    ufToClp(uf)  { return this.valorUF ? Math.round(uf * this.valorUF) : null; },
    clpToUf(clp) { return this.valorUF ? clp / this.valorUF : null; },
};

// ── UTM Conversor ──────────────────────────────────────────────
export const UTMConversor = {
    valorUTM: null,

    setValor(v) { this.valorUTM = Math.max(0, v); },

    utmToClp(utm)  { return this.valorUTM ? Math.round(utm * this.valorUTM) : null; },
    clpToUtm(clp)  { return this.valorUTM ? clp / this.valorUTM : null; },
};

// ── Dolar Conversor ────────────────────────────────────────────
export const DolarConversor = {
    valorDolar: null,

    setValor(v) { this.valorDolar = Math.max(0, v); },

    usdToClp(usd)  { return this.valorDolar ? Math.round(usd * this.valorDolar) : null; },
    clpToUsd(clp)  { return this.valorDolar ? clp / this.valorDolar : null; },
};

// ── DOM Helpers ────────────────────────────────────────────────
export const DOM = {
    /**
     * Actualizar texto de un elemento con animación flash.
     */
    updateResult(id, text, animate = true) {
        const el = document.getElementById(id);
        if (!el) return;
        el.textContent = text;
        if (animate) {
            el.classList.remove('animate-fade-in');
            void el.offsetWidth; // reflow
            el.classList.add('animate-fade-in');
        }
    },

    /**
     * Mostrar / ocultar un elemento.
     */
    show(id) { document.getElementById(id)?.classList.remove('d-none'); },
    hide(id) { document.getElementById(id)?.classList.add('d-none'); },

    /**
     * Añadir event listener con limpieza.
     */
    on(selector, event, handler) {
        const el = typeof selector === 'string' ? document.querySelector(selector) : selector;
        if (el) el.addEventListener(event, handler);
        return el;
    },

    /**
     * Obtener valor numérico de un input.
     */
    numVal(id) {
        const el  = document.getElementById(id);
        if (!el) return 0;
        return Fmt.parseInput(el.value);
    },
};

// ── Export helpers para uso inline ────────────────────────────
window.CRTools = {
    Fmt, Toast, DOM, copyToClipboard, printResults,
    IvaCalc, HonorariosCalc, SueldoCalc,
    InteresSimple, InteresCompuesto,
    UFConversor, UTMConversor, DolarConversor,
};
