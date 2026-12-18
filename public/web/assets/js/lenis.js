// const lenis = new Lenis({
//     autoRaf: true,
//     lerp: 0.07,
//     smoothWheel: true,
//     smoothTouch: true,
// });
// lenis.start();

// document.addEventListener("wheel", function (e) {
//     const el = e.target.closest(".table-responsive");

//     // Only apply inside table-responsive AND when SHIFT is pressed
//     if (el && e.shiftKey) {
//         e.preventDefault();          // stop vertical scroll
//         e.stopPropagation();         // stop Lenis from reacting

//         // horizontal scroll using deltaY
//           el.scrollTo({
//                 left: el.scrollLeft + e.deltaY,
//                 behavior: "smooth"
//             });
//     }
// }, { passive: false });

// // Elements that should keep native scrolling
// const nativeScrollAreas = document.querySelectorAll(
//     ".table-responsive, .custom-scroll, .modal-body, .scroll-area, .select2-results__options"
// );

// nativeScrollAreas.forEach(el => {
//     el.addEventListener("wheel", (e) => {
//         // Allow internal scroll ONLY when scrollable
//         const atTop = el.scrollTop === 0;
//         const atBottom = el.scrollTop + el.clientHeight >= el.scrollHeight;

//         if (
//             (e.deltaY < 0 && atTop) || 
//             (e.deltaY > 0 && atBottom)
//         ) {
//             // If fully scrolled, let Lenis scroll page
//             return;
//         }

//         // Prevent Lenis from scrolling the page
//         e.stopPropagation();
//     }, { passive: false });
// });


// Initialize Lenis for smooth scrolling
const lenis = new Lenis({
    autoRaf: true,
    lerp: 0.07,
    smoothWheel: true,
    smoothTouch: true,
});
lenis.start();

// -------------------------------
// HORIZONTAL SCROLL for .table-responsive
// -------------------------------
document.addEventListener("wheel", function (e) {
    const el = e.target.closest(".table-responsive");

    // Only apply inside table-responsive AND when SHIFT is pressed
    if (el && e.shiftKey) {
        e.preventDefault();          // stop vertical scroll
        e.stopPropagation();         // stop Lenis from reacting

        // horizontal scroll using deltaY
        el.scrollTo({
            left: el.scrollLeft + e.deltaY,
            behavior: "smooth"
        });
    }
}, { passive: false });
document.addEventListener("wheel", function (e) {
    const el = e.target.closest(".dt-row");

    // Only apply inside table-responsive AND when SHIFT is pressed
    if (el && e.shiftKey) {
        e.preventDefault();          // stop vertical scroll
        e.stopPropagation();         // stop Lenis from reacting

        // horizontal scroll using deltaY
        el.scrollTo({
            left: el.scrollLeft + e.deltaY,
            behavior: "smooth"
        });
    }
}, { passive: false });

// -------------------------------
// DISABLE LENIS inside certain scrollable elements
// -------------------------------
const nativeScrollAreas = document.querySelectorAll(
    ".sidebar, .table-responsive,.dt-row, .custom-scroll, .modal-body, .scroll-area, .select2-results__options"
);

nativeScrollAreas.forEach(el => {
    el.addEventListener("wheel", (e) => {
        // Allow internal scroll ONLY when scrollable
        const atTop = el.scrollTop === 0;
        const atBottom = el.scrollTop + el.clientHeight >= el.scrollHeight;

        if (
            (e.deltaY < 0 && atTop) || 
            (e.deltaY > 0 && atBottom)
        ) {
            // If fully scrolled, let Lenis scroll page
            return;
        }

        // Prevent Lenis from scrolling the page
        e.stopPropagation();
    }, { passive: false });
});

// OPTIONAL: prevent Lenis in sidebar specifically
document.querySelector('.sidebar')?.addEventListener('wheel', (e) => {
    e.stopPropagation(); 
}, { passive: true });

// ----------------------------------------
// FIX: Disable Lenis scroll inside Select2 dropdown
// ----------------------------------------
function protectSelect2FromLenis() {
    // Select2 creates elements dynamically → wait for them
    $(document).on('select2:open', () => {
        // Main results container
        const results = document.querySelector('.select2-results__options');
        const dropdown = document.querySelector('.select2-dropdown');

        if (results) {
            results.addEventListener('wheel', (e) => {
                const el = results;

                const atTop = el.scrollTop === 0;
                const atBottom = el.scrollTop + el.clientHeight >= el.scrollHeight;

                // Allow internal scroll
                if (
                    (e.deltaY < 0 && atTop) ||
                    (e.deltaY > 0 && atBottom)
                ) {
                    return; // let scroll pass only when fully scrolled
                }

                // Stop Lenis
                e.stopPropagation();
            }, { passive: false });
        }

        // Extra safety: stop propagation on full dropdown wrapper
        if (dropdown) {
            dropdown.addEventListener('wheel', (e) => {
                e.stopPropagation();
            }, { passive: false });
        }
    });
}
protectSelect2FromLenis();


// ----------------------------------------
// FIX: Disable Lenis scroll inside Modals
// ----------------------------------------
function protectModalFromLenis() {
    document.querySelectorAll('.modal, .modal-body, .modal-dialog').forEach(el => {
        el.addEventListener('wheel', (e) => {
            const atTop = el.scrollTop === 0;
            const atBottom = el.scrollTop + el.clientHeight >= el.scrollHeight;

            if (
                (e.deltaY < 0 && atTop) ||
                (e.deltaY > 0 && atBottom)
            ) {
                return; // allow natural bounce at limits
            }

            e.stopPropagation(); // stop Lenis from scrolling outside
        }, { passive: false });
    });
}

// Attach modal handlers on open (Bootstrap event)
document.addEventListener('shown.bs.modal', protectModalFromLenis);
