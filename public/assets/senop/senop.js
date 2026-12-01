// AOS
function aosInit() {
    AOS.init({
        duration: 600,
        easing: "ease-in-out",
        once: true,
        mirror: false,
        // disable: "phone",
    });
}
window.addEventListener("load", aosInit);

// Menu Navbar
document.addEventListener("DOMContentLoaded", () => {
    // === 1. LOGIC MENU UTAMA (Toggle Hamburger) ===
    const menuBtn = document.getElementById("mobile-menu-btn");
    const menuIcon = document.getElementById("mobile-menu-icon");
    const mobileMenu = document.getElementById("mobile-menu");

    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener("click", () => {
            // Toggle menu visibility
            mobileMenu.classList.toggle("hidden");

            // Ubah ikon (List <-> X)
            if (mobileMenu.classList.contains("hidden")) {
                menuIcon.classList.remove("bi-x");
                menuIcon.classList.add("bi-list");
            } else {
                menuIcon.classList.remove("bi-list");
                menuIcon.classList.add("bi-x");
            }
        });
    }

    // === 2. LOGIC SUBMENU MOBILE (Dropdown Accordion) ===
    // Ambil semua tombol yang punya class 'mobile-dropdown-toggle'
    const dropdownToggles = document.querySelectorAll(
        ".mobile-dropdown-toggle",
    );

    dropdownToggles.forEach((toggle) => {
        toggle.addEventListener("click", () => {
            // Cari elemen <ul> (submenu) tepat setelah tombol ini
            const submenu = toggle.nextElementSibling;
            // Cari ikon panah di dalam tombol
            const icon = toggle.querySelector(".bi-chevron-down");

            if (submenu) {
                // Buka/Tutup submenu
                submenu.classList.toggle("hidden");

                // Putar ikon panah
                if (!submenu.classList.contains("hidden")) {
                    icon.classList.add("rotate-180");
                } else {
                    icon.classList.remove("rotate-180");
                }
            }
        });
    });
});

// Scroll To Top
document.addEventListener("DOMContentLoaded", function () {
    const progressPath = document.querySelector("#progress-path");
    const progressWrap = document.getElementById("progress-wrap");

    // 1. Hitung Panjang Jalur SVG
    const pathLength = progressPath.getTotalLength();

    // 2. Set CSS awal untuk stroke (agar kosong dulu)
    progressPath.style.transition = "none";
    progressPath.style.strokeDasharray = pathLength + " " + pathLength;
    progressPath.style.strokeDashoffset = pathLength;
    progressPath.getBoundingClientRect(); // Trigger layout repaint
    progressPath.style.transition = "stroke-dashoffset 10ms linear";

    // 3. Fungsi Update Progress saat Scroll
    const updateProgress = () => {
        const scroll = window.scrollY || window.pageYOffset;
        const height =
            document.documentElement.scrollHeight - window.innerHeight;
        const progress = pathLength - (scroll * pathLength) / height;

        progressPath.style.strokeDashoffset = progress;

        // Show/Hide Button logic
        if (scroll > 150) {
            progressWrap.classList.remove(
                "opacity-0",
                "invisible",
                "translate-y-4",
            );
            progressWrap.classList.add(
                "opacity-100",
                "visible",
                "translate-y-0",
            );
        } else {
            progressWrap.classList.add(
                "opacity-0",
                "invisible",
                "translate-y-4",
            );
            progressWrap.classList.remove(
                "opacity-100",
                "visible",
                "translate-y-0",
            );
        }
    };

    // 4. Event Listeners
    window.addEventListener("scroll", updateProgress);

    // 5. Click to Scroll Top (Support Lenis / Native)
    progressWrap.addEventListener("click", function (event) {
        event.preventDefault();

        if (window.lenis) {
            window.lenis.scrollTo(0, {
                duration: 3.5,
            });
        } else {
            window.scrollTo({ top: 0, behavior: "smooth" });
        }
    });
});

// Fungsi terpusat untuk menyembunyikan preloader
function hidePreloader() {
    const preloader = document.getElementById("preloader");
    if (preloader && preloader.style.display !== "none") {
        preloader.style.opacity = "0";
        setTimeout(() => {
            preloader.style.display = "none";
        }, 500); // Menyesuaikan class 'duration-500'
    }
}

// 1. Menghilangkan Preloader saat halaman pertama kali selesai dimuat
window.addEventListener("load", hidePreloader);

// 2. Menghilangkan Preloader saat pengguna menekan tombol Back / Forward (bfcache)
window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
        const preloader = document.getElementById("preloader");
        if (preloader) {
            // Langsung sembunyikan tanpa jeda agar halaman sebelumnya langsung terlihat
            preloader.style.opacity = "0";
            preloader.style.display = "none";
        }
    } else {
        hidePreloader();
    }
});

// 3. Memunculkan Preloader saat pindah halaman (klik link)
document.addEventListener("DOMContentLoaded", () => {
    const links = document.querySelectorAll("a");

    links.forEach((link) => {
        link.addEventListener("click", function (e) {
            const href = this.getAttribute("href");
            const target = this.getAttribute("target");

            // Pengecualian tambahan untuk link download, tel:, mailto:, dan modifier key (Ctrl/Cmd + Klik)
            if (
                href &&
                href !== "#" &&
                !href.startsWith("#") &&
                !href.startsWith("javascript") &&
                !href.startsWith("mailto:") &&
                !href.startsWith("tel:") &&
                !this.hasAttribute("download") &&
                target !== "_blank" &&
                !e.ctrlKey &&
                !e.metaKey
            ) {
                const preloader = document.getElementById("preloader");
                if (preloader) {
                    preloader.style.display = "flex";
                    setTimeout(() => {
                        preloader.style.opacity = "1";
                    }, 10);
                }
            }
        });
    });
});
