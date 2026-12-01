import "./bootstrap";
import Lenis from "lenis";
import "lenis/dist/lenis.css";
import flatpickr from "flatpickr";
import { Indonesian } from "flatpickr/dist/l10n/id.js";
import "flatpickr/dist/flatpickr.min.css";

/* ==========================================================================
   1. FLATPICKR CONFIGURATION
   ========================================================================== */
flatpickr.localize(Indonesian);
window.flatpickr = flatpickr;

/* ==========================================================================
   2. SMOOTH SCROLL (LENIS)
   ========================================================================== */
document.addEventListener("DOMContentLoaded", () => {
    const lenis = new Lenis({
        duration: 2.5,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
        touchMultiplier: 1.5,
    });

    // Ekspos ke window agar dapat diakses dari senop.js maupun Blade
    window.lenis = lenis;

    // Sinkronkan pergerakan scroll Lenis dengan AOS (jika AOS dimuat)
    lenis.on("scroll", () => {
        if (typeof AOS !== "undefined") {
            AOS.refresh();
        }
    });

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }

    requestAnimationFrame(raf);
});
