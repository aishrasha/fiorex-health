let lastScrollY = window.scrollY;
const header = document.querySelector('.header');
const headerHeight = header.offsetHeight; // Get the header height
window.addEventListener('scroll', function () {
    const scrollTop = window.scrollY;

    // Add or remove 'header_sticky' class based on scroll position
    if (scrollTop > headerHeight) {
        header.classList.add('header_sticky');
    }
    // Change 'top' property based on scroll direction
    if (scrollTop > lastScrollY) {
        // Scrolling DOWN
        header.style.top = "-44px"; // Hide header
    } else {
        // Scrolling UP
        header.style.top = "0"; // Show header
    }
    lastScrollY = scrollTop; // Update the scroll position for next scroll event
});


// smooth scroll js by lenis


