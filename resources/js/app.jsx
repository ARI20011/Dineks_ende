import React, { useEffect, useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';

function AnimatedCounter({ target, decimals, suffix }) {
    const [value, setValue] = useState(target);
    const counterRef = useRef(null);

    useEffect(() => {
        const counter = counterRef.current;

        if (!counter || window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
            return;
        }

        let animationFrame;
        const observer = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting) {
                return;
            }

            observer.disconnect();

            const startedAt = performance.now();
            const duration = 1100;
            const animate = (now) => {
                const progress = Math.min((now - startedAt) / duration, 1);
                const easedProgress = 1 - Math.pow(1 - progress, 3);

                setValue(target * easedProgress);

                if (progress < 1) {
                    animationFrame = requestAnimationFrame(animate);
                }
            };

            setValue(0);
            animationFrame = requestAnimationFrame(animate);
        }, { threshold: 0.6 });

        observer.observe(counter);

        return () => {
            observer.disconnect();
            cancelAnimationFrame(animationFrame);
        };
    }, [target]);

    const formattedValue = new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    }).format(value);

    return <span ref={counterRef}>{formattedValue}{suffix}</span>;
}

function MotionEnhancements() {
    useEffect(() => {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
            return;
        }

        const elements = document.querySelectorAll('main > section, main section article');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        elements.forEach((element, index) => {
            element.classList.add('motion-reveal');
            element.style.transitionDelay = `${Math.min(index % 4, 3) * 70}ms`;
            observer.observe(element);
        });

        return () => {
            observer.disconnect();
            elements.forEach((element) => {
                element.classList.remove('motion-reveal', 'is-visible');
                element.style.removeProperty('transition-delay');
            });
        };
    }, []);

    return null;
}

const motionRoot = document.getElementById('motion-enhancements');

if (motionRoot) {
    createRoot(motionRoot).render(<MotionEnhancements />);
}

document.querySelectorAll('[data-react-counter]').forEach((element) => {
    const target = Number(element.dataset.target);
    const decimals = Number(element.dataset.decimals || 0);

    if (!Number.isFinite(target)) {
        return;
    }

    createRoot(element).render(
        <AnimatedCounter target={target} decimals={decimals} suffix={element.dataset.suffix || ''} />,
    );
});
