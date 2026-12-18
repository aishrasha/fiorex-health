// $(document).ready(function () {
//     // Register GSAP plugins
//     gsap.registerPlugin(SplitText);

//     // Wait for the fonts to load
//     document.fonts.ready.then(() => {

//           let containers = gsap.utils.toArray(".container");

//   containers.forEach((container) => {

//         // Set the initial opacity of the text
//         gsap.set(".split", { opacity: 1 });

//         let split;

//         // Split text into words and lines
//         SplitText.create(".split", {
//             type: "words,lines",
//             linesClass: "line",
//             autoSplit: true,
//             mask: "lines",
//             onSplit: (self) => {
//                 // Create the animation for the split text (reveal effect)
//                 split = gsap.from(self.lines, {
//                     duration: 2,
//                     yPercent: 100,
//                     opacity: 0,
//                     stagger: 0.6,
//                     ease: "expo.out",
//                 });
//                 return split;
//             },
//             scrollTrigger: {
//                 trigger: container,
//                 markers: true,
//                 scrub: true,
//                 start: "clamp(top center)",
//                 end: "clamp(bottom center)"
//             }
//         });


//         // Button click to replay the animation with a slower speed
//         document.querySelector("button").addEventListener("click", (e) => {
//             split.timeScale(0.2).play(0);  // Slow down the replay speed
//         });
//     });
//     });
// })


// active nav in header js
document.addEventListener("DOMContentLoaded", function () {
    // const currentPage = window.location.pathname.split("/").pop();
    // const menuLinks = document.querySelectorAll("#menu-main-menu a");

    // menuLinks.forEach(link => {
    //     // Remove leading "./" so matching works
    //     const linkPage = link.getAttribute("href").replace(/^\.\//, "");

    //     console.log('currentPage', currentPage)
    //     console.log('linkPage', linkPage)

    //     if (
    //         linkPage === currentPage ||
    //         (currentPage === "" && linkPage === "index.html")
    //     ) {
    //         link.classList.add("active");
    //         link.parentElement.classList.add("active");
    //     }
    // });

    const currentPage = window.location.pathname.replace(/^\/+/, ""); // remove starting slash
    const menuLinks = document.querySelectorAll("#menu-main-menu a");

    menuLinks.forEach(link => {
        let linkHref = link.getAttribute("href");

        // Convert full URL to just the path (e.g., /about)
        let linkPage = new URL(linkHref, window.location.origin).pathname.replace(/^\/+/, "");


        if (linkPage === currentPage) {
            link.classList.add("active");
            link.parentElement.classList.add("active");
        }
    });

});




