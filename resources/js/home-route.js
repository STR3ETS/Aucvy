/*
 | "Zo gaat het" op de home: vijf stappen die vanzelf doorlopen, met per stap
 | de bijbehorende clip. Het tempo komt van de voortgangsbalk in de actieve
 | stap (een CSS-animatie; aan het eind roept die next() aan), dus wie
 | beweging uit heeft staan, krijgt ook geen automatische wissel.
 |
 | Klikt iemand zelf een stap aan, dan stopt het doorlopen: vanaf dat moment
 | heeft de bezoeker de regie. Buiten beeld speelt er niets.
 */
export default function homeRoute(count) {
    return {
        step: 0,
        auto: true,
        seen: false,
        observer: null,

        init() {
            this.$watch('step', () => this.sync());

            if ('IntersectionObserver' in window) {
                this.observer = new IntersectionObserver((entries) => {
                    this.seen = entries[0].isIntersecting;
                    this.sync();
                }, { threshold: 0.3 });
                this.observer.observe(this.$root);
            } else {
                this.seen = true;
                this.sync();
            }
        },

        destroy() {
            this.observer?.disconnect();
        },

        go(index) {
            this.auto = false;
            this.step = (index + count) % count;
        },

        next() {
            if (this.auto) {
                this.step = (this.step + 1) % count;
            }
        },

        // Alleen de clip van de actieve stap speelt, en alleen als de sectie in beeld is.
        sync() {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            this.$root.querySelectorAll('video').forEach((video) => {
                if (reduce) {
                    video.controls = true;

                    return;
                }

                if (Number(video.dataset.step) === this.step && this.seen) {
                    video.play().catch(() => {});
                } else {
                    video.pause();
                }
            });
        },
    };
}
