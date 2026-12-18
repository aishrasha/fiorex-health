document.addEventListener("DOMContentLoaded", () => {

    gsap.registerPlugin(SplitText, ScrollTrigger);

    /* ------------------------------------
       1) MASKED TEXT (SplitText)
    ------------------------------------ */
    document.querySelectorAll("[data-mask]").forEach(elem => {

        let type = elem.dataset.maskType || "lines";
        let delay = parseFloat(elem.dataset.maskDelay) || 0;
        let duration = parseFloat(elem.dataset.maskDuration) || 1.2;
        let stagger = parseFloat(elem.dataset.maskStagger) || 0.15;

        let split = new SplitText(elem, { type: type });

        let targets =
            type === "lines" ? split.lines :
                type === "words" ? split.words :
                    split.chars;

        gsap.set(elem, { overflow: "hidden" });

        // Reveal
        let revealTween = gsap.from(targets, {
            yPercent: 100,
            opacity: 0,
            duration,
            ease: "power3.out",
            delay,
            stagger,
            paused: true
        });

        // Hide (reverse reveal animation)
        let hideTween = gsap.to(targets, {
            yPercent: 100,
            opacity: 0,
            duration: duration * 0.85,
            ease: "power3.out",
            stagger: stagger * 0.8,
            paused: true
        });

        // let anim = gsap.from(targets, {
        //     yPercent: 100,
        //     opacity: 0,
        //     duration: duration,
        //     ease: "power3.out",
        //     delay: delay,
        //     stagger: stagger,
        //     paused: true  // IMPORTANT
        // });

        // ScrollTrigger.create({
        //     trigger: elem,
        //     start: "top 85%",
        //     onEnter: () => anim.restart(),
        //     onEnterBack: () => { },
        // });

        ScrollTrigger.create({
            trigger: elem,

            start: "top 85%",
            end: "top 90%",   // 🔥 hide only when only 20% remains visible

            onEnter: () => revealTween.restart(),
            onEnterBack: () => hideTween.restart(),  // scrolling upward → hide
        });
    });


    /* ------------------------------------
       2) HERO IMAGE SPECIAL REVEAL
    ------------------------------------ */
    document.querySelectorAll(".hero_img").forEach(img => {

        let anim = gsap.fromTo(
            img,
            {
                y: 120,
                scale: 0.8,
                opacity: 0,
                filter: "blur(20px)"
            },
            {
                y: 0,
                scale: 1,
                opacity: 1,
                filter: "blur(0px)",
                duration: 1.4,
                ease: "power4.out",
                paused: true   // IMPORTANT
            }
        );

        ScrollTrigger.create({
            trigger: img,
            start: "top 85%",
            onEnter: () => anim.restart(),   // play ONLY when scrolling down
            onEnterBack: () => { },           // disabled for upward scroll
        });
    });


    /* ------------------------------------
       3) COUNTER NUMBER
    ------------------------------------ */
    document.querySelectorAll(".counter-number").forEach(counter => {

        let targetValue = parseInt(counter.dataset.target, 10);

        let anim = gsap.fromTo(
            counter,
            { innerText: 0 },
            {
                innerText: targetValue,
                duration: 2,
                ease: "none",
                snap: { innerText: 1 },
                paused: true,
                onUpdate() {
                    counter.innerText = Math.floor(counter.innerText);
                }
            }
        );

        ScrollTrigger.create({
            trigger: counter,
            start: "top 90%",
            onEnter: () => anim.restart(),
            onEnterBack: () => { },
        });
    });


    /* ------------------------------------
       4) MAIN REVEAL SYSTEM (YOUR ENGINE)
       DO NOT TOUCH THIS FUNCTION
    ------------------------------------ */
    // initElementReveal();

    document.body.classList.add('animations-loaded');

});

document.addEventListener("DOMContentLoaded", () => {
    gsap.registerPlugin(ScrollTrigger);

    function revealElements() {
        document.querySelectorAll("[data-reveal]").forEach(elem => {
            let type = elem.dataset.revealType || "elegant";
            let delay = parseFloat(elem.dataset.revealDelay) || 0;
            let duration = parseFloat(elem.dataset.revealDuration) || 1.2;
            let distance = parseFloat(elem.dataset.revealDistance) || 60;
            let origin = elem.dataset.revealOrigin || "bottom";

            let x = 0, y = 0;
            if (origin === "bottom") y = distance;
            if (origin === "top") y = -distance;
            if (origin === "left") x = -distance;
            if (origin === "rights") x = distance;

            // Initial hidden state
            gsap.set(elem, {
                opacity: 0,
                x, y,
                scale: type === "elegant" ? 0.95 : 1,
                filter: type === "elegant" ? "blur(5px)" : "blur(0px)",
                willChange: "transform, opacity"
            });

            // MAIN REVEAL ANIMATION
            let revealTween = gsap.to(elem, {
                opacity: 1,
                x: 0,
                y: 0,
                scale: 1,
                filter: "blur(0px)",
                duration,
                ease: "power3.out",
                paused: true
            });

            // REVERSE ANIMATION WHEN GOING UP
            let hideTween = gsap.to(elem, {
                opacity: 0,
                x,
                y,
                scale: type === "elegant" ? 0.95 : 1,
                filter: type === "elegant" ? "blur(5px)" : "blur(0px)",
                duration: duration * 0.9,
                ease: "power3.out",
                paused: true
            });

            ScrollTrigger.create({
                trigger: elem,
                start: "top 85%",   // ENTER ZONE
                end: "top 85%",     // LEAVE VIEWPORT WHEN SCROLLING UP
                onEnter: () => {
                    revealTween.restart();
                },
                onEnterBack: () => {
                    // scrolling UP → REVERSE (HIDE)
                    hideTween.restart();
                },
                onLeave: () => { },
                onLeaveBack: () => { }
            });
        });
    }


    revealElements();
});

gsap.registerPlugin(ScrollTrigger);

const rights = document.querySelector(".timeline-right");
const progress = document.querySelector(".timeline-line-progress");

// animate line growth
ScrollTrigger.create({
    trigger: rights,
    start: "top top+=100",
    end: "bottom bottom-=150",
    scrub: 0.5,
    onUpdate: self => {
        gsap.set(progress, { scaleY: self.progress });
    }
});

// animate item + circle
gsap.utils.toArray(".timeline-item").forEach(item => {
    const circle = item.querySelector(".timeline-circle");

    gsap.from(item, {
        opacity: 0,
        y: 40,
        ease: "power3.out",
        duration: 0.8,
        scrollTrigger: {
            trigger: item,
            start: "top 85%"
        }
    });

    ScrollTrigger.create({
        trigger: item,
        start: "top center",
        end: "bottom center",
        onEnter: () => circle.classList.add("active"),
        onLeaveBack: () => circle.classList.remove("active")
    });
});