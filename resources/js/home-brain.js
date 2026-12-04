/*
 | "Je team" op de home: de zes specialisten staan in een cirkel om Aucvy,
 | het brein in het midden. Om de paar seconden wordt de volgende uitgelicht;
 | wie er zelf een aanklikt of er met de muis overheen gaat, heeft de regie.
 | Wie beweging uit heeft staan, krijgt geen automatische wissel.
 */
export default function homeBrain(count) {
    return {
        active: 0,
        auto: true,
        hover: false,
        timer: null,

        init() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            this.timer = setInterval(() => {
                if (this.auto && ! this.hover && ! document.hidden) {
                    this.active = (this.active + 1) % count;
                }
            }, 3600);
        },

        destroy() {
            clearInterval(this.timer);
        },

        pick(index) {
            this.auto = false;
            this.active = index;
        },
    };
}
