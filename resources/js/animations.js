import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Animations only run for visitors who have not asked for reduced motion.
// Without JavaScript (or with reduced motion) all content stays visible.
gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', () => {
    const cleanups = [];

    // Hero text: staggered entrance on page load.
    const hero = gsap.utils.toArray('[data-hero]');
    if (hero.length) {
        gsap.set(hero, { transition: 'none' });
        gsap.from(hero, {
            y: 24,
            autoAlpha: 0,
            duration: 0.7,
            stagger: 0.1,
            ease: 'power3.out',
            clearProps: 'transform,opacity,visibility,transition',
        });
    }

    // Profile photo: entrance, gentle floating, and tilt that follows the pointer.
    const photo = document.querySelector('[data-photo]');
    if (photo) {
        const float = photo.querySelector('[data-photo-float]');
        const tilt = photo.querySelector('[data-photo-tilt]');
        const frame = photo.querySelector('[data-photo-frame]');

        gsap.from(photo, { y: 40, scale: 0.94, autoAlpha: 0, duration: 1, ease: 'power3.out' });
        gsap.to(float, { y: -14, duration: 2.8, ease: 'sine.inOut', repeat: -1, yoyo: true });
        gsap.to(frame, { x: -6, y: 6, rotation: 2.5, duration: 3.6, ease: 'sine.inOut', repeat: -1, yoyo: true });

        const rotateX = gsap.quickTo(tilt, 'rotationX', { duration: 0.5, ease: 'power2.out' });
        const rotateY = gsap.quickTo(tilt, 'rotationY', { duration: 0.5, ease: 'power2.out' });
        const onMove = (event) => {
            const box = photo.getBoundingClientRect();
            rotateY(((event.clientX - box.left) / box.width - 0.5) * 10);
            rotateX(((event.clientY - box.top) / box.height - 0.5) * -10);
        };
        const onLeave = () => {
            rotateX(0);
            rotateY(0);
        };
        photo.addEventListener('pointermove', onMove);
        photo.addEventListener('pointerleave', onLeave);
        cleanups.push(() => {
            photo.removeEventListener('pointermove', onMove);
            photo.removeEventListener('pointerleave', onLeave);
        });
    }

    // Sections and cards: reveal when scrolled into view.
    const items = gsap.utils.toArray('[data-reveal]');
    if (items.length) {
        // CSS transitions are paused so they do not fight GSAP, then restored for hover effects.
        gsap.set(items, { y: 40, autoAlpha: 0, transition: 'none' });
        ScrollTrigger.batch(items, {
            start: 'top 92%',
            once: true,
            onEnter: (batch) =>
                gsap.to(batch, {
                    y: 0,
                    autoAlpha: 1,
                    duration: 0.7,
                    stagger: 0.12,
                    ease: 'power3.out',
                    overwrite: true,
                    clearProps: 'transform,opacity,visibility,transition',
                }),
        });
    }

    // Experience timeline: the line fills as the page is scrolled.
    const progress = document.querySelector('[data-timeline-progress]');
    if (progress) {
        gsap.fromTo(
            progress,
            { scaleY: 0 },
            {
                scaleY: 1,
                ease: 'none',
                scrollTrigger: {
                    trigger: '[data-timeline]',
                    start: 'top 75%',
                    end: 'bottom 75%',
                    scrub: true,
                },
            },
        );
    }

    return () => cleanups.forEach((cleanup) => cleanup());
});
