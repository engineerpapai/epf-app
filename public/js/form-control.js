(function(){
    'use strict';

    // Helper: sanitize numeric string to allow only digits (whole numbers)
    function sanitizeNumeric(value) {
        if (value == null) return '';
        let v = value.toString();
        // Remove all non-digit characters
        v = v.replace(/[^0-9]/g, '');
        return v;
    }

    // Format to whole number string (rounded)
    function formatFixed(value) {
        if (value === '' || value === null || value === undefined) return value;
        let num = Number(value);
        if (Number.isNaN(num)) return '';
        return String(Math.round(num));
    }

    // Attach listeners when DOM ready
    function init() {
        const numericEls = document.querySelectorAll('input.numeric');
        if (!numericEls.length) return;

        // Map data-linked groups
        const groups = {};

        numericEls.forEach(function(el){
            // input filtering
            el.addEventListener('input', function(e){
                const start = el.selectionStart;
                const old = el.value;
                const clean = sanitizeNumeric(old);
                if (clean !== old) {
                    el.value = clean;
                    try { el.setSelectionRange(start-1, start-1); } catch(_){}
                }

                // if part of linked group, sync others
                const link = el.getAttribute('data-linked');
                if (link) {
                    if (!groups[link]) groups[link] = [];
                    // populate group lazily
                    if (!groups[link].includes(el)) groups[link].push(el);

                    // sync others
                    groups[link].forEach(function(other){
                        if (other === el) return;
                        // For the specific EPF/EPS pair, only allow EPF (epf_amt) to be the source
                        // so manual edits to EPS will NOT overwrite EPF.
                        if (link === 'pair-epf-eps' && el.id !== 'epf_amt') return;
                        if (other.value !== el.value) {
                            other.value = el.value;
                        }
                    });
                }
            });

            // on blur, normalize format to whole number
            el.addEventListener('blur', function(){
                const formatted = formatFixed(el.value);
                if (formatted !== undefined) el.value = formatted;
            });
        });

        // Helper to safely parse numeric input
        function toNumber(v){
            if (v === null || v === undefined || v === '' || v === '-') return 0;
            const n = Number(v);
            return Number.isNaN(n) ? 0 : n;
        }

        // Shortcut elements (support both ncp/ncr inconsistencies)
        const grossEl = document.getElementById('gross_salary');
        const epfEl = document.getElementById('epf_amt');
        const epsEl = document.getElementById('eps_amt');
        const edliEl = document.getElementById('edli_amt');
        const eeEl = document.getElementById('ee_amt');
        const calcEpsEl = document.getElementById('calculate_eps_amt');
        const erEl = document.getElementById('er_amt');
        const ncpEl = document.getElementById('ncp_days') || document.getElementById('ncr_days');
        const refundsEl = document.getElementById('refunds');

        // Set defaults for ncp/ncr_days and refunds
        if (ncpEl && (ncpEl.value === '' || ncpEl.value === undefined || ncpEl.value === null)) {
            ncpEl.value = '0';
        }
        if (refundsEl && (refundsEl.value === '' || refundsEl.value === undefined || refundsEl.value === null)) {
            refundsEl.value = '0';
        }

        // Recalculate dependent fields
        function recalcFromGross(){
            if (!grossEl) return;
            const clean = sanitizeNumeric(grossEl.value);
            const gross = toNumber(clean);

            // Copy gross to epf, eps, edli
            if (epfEl) { epfEl.value = clean; dispatchInput(epfEl); }
            if (epsEl) { epsEl.value = clean; dispatchInput(epsEl); }
            if (edliEl) { edliEl.value = clean; dispatchInput(edliEl); }

            // ee_amt = 12% of gross (rounded)
            const eeVal = Math.round(gross * 0.12);
            if (eeEl) { eeEl.value = String(eeVal); dispatchInput(eeEl); }

            // calculate_eps_amt = 8.33% of eps_amt (which now equals gross)
            const calcEps = Math.round(toNumber(epsEl ? epsEl.value : 0) * 0.0833);
            if (calcEpsEl) { calcEpsEl.value = String(calcEps); dispatchInput(calcEpsEl); }

            // er_amt = ee_amt - calculate_eps_amt
            const erVal = Math.round(eeVal - calcEps);
            if (erEl) { erEl.value = String(erVal); dispatchInput(erEl); }
        }

        function recalcFromEps(){
            // when eps changes manually, recalc calcEps and er
            const eps = toNumber(epsEl ? sanitizeNumeric(epsEl.value) : 0);
            const calcEps = Math.round(eps * 0.08);
            if (calcEpsEl) { calcEpsEl.value = String(calcEps); dispatchInput(calcEpsEl); }

            const ee = toNumber(eeEl ? sanitizeNumeric(eeEl.value) : 0);
            const erVal = Math.round(ee - calcEps);
            if (erEl) { erEl.value = String(erVal); dispatchInput(erEl); }
        }

        function recalcFromEe(){
            const ee = toNumber(eeEl ? sanitizeNumeric(eeEl.value) : 0);
            const calcEps = toNumber(calcEpsEl ? sanitizeNumeric(calcEpsEl.value) : 0);
            const erVal = Math.round(ee - calcEps);
            if (erEl) { erEl.value = String(erVal); dispatchInput(erEl); }
        }

        // utility to dispatch input event after programmatic set
        function dispatchInput(el){
            if (!el) return;
            try {
                const ev = new Event('input', { bubbles: true });
                el.dispatchEvent(ev);
            } catch(e) {}
        }

        // Attach listeners
        if (grossEl) grossEl.addEventListener('input', function(){ recalcFromGross(); });
        if (epsEl) epsEl.addEventListener('input', function(){ recalcFromEps(); });
        if (eeEl) eeEl.addEventListener('input', function(){ recalcFromEe(); });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
