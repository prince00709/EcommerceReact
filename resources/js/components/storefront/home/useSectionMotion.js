import { useLayoutEffect, useRef } from 'react';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

let registered = false;
function ensureGsap() {
    if (!registered) {
        gsap.registerPlugin(ScrollTrigger);
        registered = true;
    }
}

function prefersReducedMotion() {
    try {
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    } catch {
        return false;
    }
}

/**
 * Apply cinematic scroll animation presets to a section root.
 * Hardened so a single bad tween never blanks the page.
 */
export function useSectionMotion(animation = {}, enabled = true) {
    const ref = useRef(null);

    useLayoutEffect(() => {
        if (!enabled || !ref.current) return undefined;
        ensureGsap();
        const root = ref.current;
        const reduced = prefersReducedMotion();
        const preset = animation.preset || 'fade_up';

        if (reduced || preset === 'none') {
            try {
                gsap.set(root.querySelectorAll('[data-reveal], [data-stagger] > *'), {
                    clearProps: 'all',
                    opacity: 1,
                    y: 0,
                    x: 0,
                    scale: 1,
                });
            } catch {
                /* ignore */
            }
            return undefined;
        }

        const duration = Number(animation.duration) || 1.1;
        const delay = Number(animation.delay) || 0;
        const stagger = Number(animation.stagger) || 0.08;
        const ease = animation.ease || 'power3.out';
        const start = animation.trigger || 'top 85%';
        const once = animation.once !== false;
        const intensity = Number(animation.intensity) || 0.35;

        let ctx;
        try {
            ctx = gsap.context(() => {
                const reveals = root.querySelectorAll('[data-reveal]');
                const staggerKids = root.querySelectorAll('[data-stagger] > *');
                const parallax = root.querySelectorAll('[data-parallax]');

                const fromFor = (p) => {
                    switch (p) {
                        case 'fade_in':
                            return { opacity: 0 };
                        case 'fade_down':
                            return { opacity: 0, y: -36 };
                        case 'slide_left':
                            return { opacity: 0, x: 48 };
                        case 'slide_right':
                            return { opacity: 0, x: -48 };
                        case 'zoom_in':
                            return { opacity: 0, scale: 0.94 };
                        case 'zoom_out':
                            return { opacity: 0, scale: 1.06 };
                        case 'clip_reveal':
                            return { opacity: 0, y: 28 };
                        case 'text_reveal':
                            return { opacity: 0, y: 40 };
                        case 'cinematic_reveal':
                            return { opacity: 0, y: 28, scale: 1.02 };
                        case 'tilt_3d':
                            return { opacity: 0, y: 28 };
                        case 'fade_up':
                        default:
                            return { opacity: 0, y: 40 };
                    }
                };

                if (reveals.length) {
                    gsap.from(reveals, {
                        ...fromFor(preset),
                        duration,
                        delay,
                        ease,
                        stagger: reveals.length > 1 ? stagger : 0,
                        scrollTrigger: {
                            trigger: root,
                            start,
                            once,
                            toggleActions: once ? 'play none none none' : 'play reverse play reverse',
                        },
                    });
                }

                if (staggerKids.length) {
                    gsap.from(staggerKids, {
                        opacity: 0,
                        y: 28,
                        duration: Math.max(0.55, duration * 0.8),
                        ease,
                        stagger,
                        scrollTrigger: {
                            trigger: root,
                            start,
                            once,
                        },
                    });
                }

                parallax.forEach((el) => {
                    const depth = Number(el.getAttribute('data-parallax')) || intensity;
                    gsap.to(el, {
                        yPercent: Math.min(18, depth * 22),
                        ease: 'none',
                        scrollTrigger: {
                            trigger: root,
                            start: 'top bottom',
                            end: 'bottom top',
                            scrub: true,
                        },
                    });
                });

                // Avoid ScrollTrigger pin (was crashing / blanking layout on some XAMPP views).
                // Horizontal rails use native overflow scroll instead.
                if (preset === 'horizontal_scroll') {
                    const viewport = root.querySelector('.ch-rail-viewport');
                    if (viewport) viewport.classList.add('is-native-scroll');
                }
            }, root);
        } catch (err) {
            console.error('Section motion skipped', err);
            return undefined;
        }

        return () => {
            try {
                ctx?.revert();
            } catch {
                /* ignore */
            }
        };
    }, [animation, enabled]);

    return ref;
}

export function useMagnetic(strength = 18) {
    const ref = useRef(null);
    useLayoutEffect(() => {
        const el = ref.current;
        if (!el || prefersReducedMotion()) return undefined;
        const onMove = (e) => {
            const r = el.getBoundingClientRect();
            const x = e.clientX - (r.left + r.width / 2);
            const y = e.clientY - (r.top + r.height / 2);
            el.style.transform = `translate(${x / strength}px, ${y / strength}px)`;
        };
        const onLeave = () => {
            el.style.transform = 'translate(0,0)';
        };
        el.addEventListener('mousemove', onMove);
        el.addEventListener('mouseleave', onLeave);
        return () => {
            el.removeEventListener('mousemove', onMove);
            el.removeEventListener('mouseleave', onLeave);
        };
    }, [strength]);
    return ref;
}
