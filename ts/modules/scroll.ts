class heraScroll extends heraBase {
    private ticking: boolean = false;

    constructor() {
        super();

        const backToTop = document.querySelector('.hBackTop') as HTMLElement | null;
        if (!backToTop) {
            return;
        }

        window.addEventListener(
            'scroll',
            () => {
                if (this.ticking) {
                    return;
                }
                this.ticking = true;
                window.requestAnimationFrame(() => {
                    const top = window.scrollY || window.pageYOffset;
                    backToTop.classList.toggle('is-active', top > 200);
                    this.ticking = false;
                });
            },
            { passive: true }
        );

        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
}

new heraScroll();
