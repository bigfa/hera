class imgZoom extends heraBase {
    currentIndex: number = 0;
    images: string[] = [];
    private loadToken: number = 0;
    private resizeTimer: number | null = null;
    private keydownHandler: ((e: KeyboardEvent) => void) | null = null;

    constructor() {
        super();
        if (!this.obvInit.image_zoom) {
            return;
        }
        this.getZoomImages();
        window.addEventListener('resize', () => {
            if (!document.querySelector('.overlay')) {
                return;
            }
            if (this.resizeTimer !== null) {
                window.clearTimeout(this.resizeTimer);
            }
            this.resizeTimer = window.setTimeout(() => {
                if (document.querySelector('.overlay') && this.images[this.currentIndex]) {
                    this.loadImage(this.images[this.currentIndex]);
                }
            }, 150);
        });
    }

    getZoomImages(): void {
        const anchors = Array.from(
            document.querySelectorAll<HTMLAnchorElement>('[data-action="imageZoomIn"]')
        );
        this.images = [];
        anchors.forEach((anchor) => {
            const url = anchor.getAttribute('href');
            if (!url) {
                return;
            }
            const index = this.images.length;
            this.images.push(url);
            anchor.addEventListener('click', (e: MouseEvent) => {
                e.preventDefault();
                this.showOverlay(index);
            });
        });
    }

    renderNav(): void {
        const navElement = document.querySelector('.image--nav');
        if (navElement) {
            navElement.textContent = `${this.currentIndex + 1}/${this.images.length}`;
        }
        const leftBtn = document.querySelector('.mfp-arrow-left') as HTMLButtonElement | null;
        const rightBtn = document.querySelector('.mfp-arrow-right') as HTMLButtonElement | null;

        if (leftBtn) {
            const isFirst = this.currentIndex <= 0;
            leftBtn.classList.toggle('disabled', isFirst);
            leftBtn.disabled = isFirst;
        }
        if (rightBtn) {
            const isLast = this.currentIndex >= this.images.length - 1;
            rightBtn.classList.toggle('disabled', isLast);
            rightBtn.disabled = isLast;
        }
    }

    prevImage(): void {
        if (this.currentIndex <= 0) {
            return;
        }
        this.currentIndex -= 1;
        this.loadImage(this.images[this.currentIndex]);
        this.renderNav();
    }

    nextImage(): void {
        if (this.currentIndex >= this.images.length - 1) {
            return;
        }
        this.currentIndex += 1;
        this.loadImage(this.images[this.currentIndex]);
        this.renderNav();
    }

    showOverlay(index: number): void {
        if (document.querySelector('.overlay')) {
            this.overlayRemove();
        }

        const url = this.images[index];
        if (!url) {
            return;
        }

        this.currentIndex = index;
        const nav =
            this.images.length > 1
                ? `<div class="image--nav">${index + 1}/${this.images.length}</div>
                   <button title="Prev (Left arrow key)" aria-label="Previous image" type="button" class="mfp-arrow mfp-arrow-left mfp-prevent-close"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M14.4998 7.80903C14.4742 7.74825 14.4372 7.69292 14.3908 7.64603L8.68084 1.93803C8.58696 1.84427 8.45967 1.79165 8.32699 1.79175C8.19431 1.79184 8.0671 1.84464 7.97334 1.93853C7.87959 2.03241 7.82697 2.1597 7.82707 2.29238C7.82716 2.42506 7.87996 2.55227 7.97384 2.64603L12.8278 7.50003H1.96484C1.83224 7.50003 1.70506 7.5527 1.61129 7.64647C1.51752 7.74024 1.46484 7.86742 1.46484 8.00003C1.46484 8.13263 1.51752 8.25981 1.61129 8.35358C1.70506 8.44735 1.83224 8.50003 1.96484 8.50003H12.8278L7.97384 13.354C7.87996 13.4478 7.82716 13.575 7.82707 13.7077C7.82697 13.8404 7.87959 13.9676 7.97334 14.0615C8.0671 14.1554 8.19431 14.2082 8.32699 14.2083C8.45967 14.2084 8.58696 14.1558 8.68084 14.062L14.3878 8.35403C14.4342 8.30713 14.4712 8.2518 14.4968 8.19103C14.5478 8.069 14.5489 7.93184 14.4998 7.80903Z"></path></svg></button>
                   <button title="Next (Right arrow key)" aria-label="Next image" type="button" class="mfp-arrow mfp-arrow-right mfp-prevent-close"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M14.4998 7.80903C14.4742 7.74825 14.4372 7.69292 14.3908 7.64603L8.68084 1.93803C8.58696 1.84427 8.45967 1.79165 8.32699 1.79175C8.19431 1.79184 8.0671 1.84464 7.97334 1.93853C7.87959 2.03241 7.82697 2.1597 7.82707 2.29238C7.82716 2.42506 7.87996 2.55227 7.97384 2.64603L12.8278 7.50003H1.96484C1.83224 7.50003 1.70506 7.5527 1.61129 7.64647C1.51752 7.74024 1.46484 7.86742 1.46484 8.00003C1.46484 8.13263 1.51752 8.25981 1.61129 8.35358C1.70506 8.44735 1.83224 8.50003 1.96484 8.50003H12.8278L7.97384 13.354C7.87996 13.4478 7.82716 13.575 7.82707 13.7077C7.82697 13.8404 7.87959 13.9676 7.97334 14.0615C8.0671 14.1554 8.19431 14.2082 8.32699 14.2083C8.45967 14.2084 8.58696 14.1558 8.68084 14.062L14.3878 8.35403C14.4342 8.30713 14.4712 8.2518 14.4968 8.19103C14.5478 8.069 14.5489 7.93184 14.4998 7.80903Z"></path></svg></button>`
                : '';

        const html = `<div class="overlay" role="dialog" aria-modal="true"><button type="button" class="zoomImgClose" aria-label="Close"><svg width="25" height="25" viewBox="0 0 25 25" xmlns="http://www.w3.org/2000/svg" class="q" aria-hidden="true"><path d="M18.13 6.11l-5.61 5.61-5.6-5.61-.81.8 5.61 5.61-5.61 5.61.8.8 5.61-5.6 5.61 5.6.8-.8-5.6-5.6 5.6-5.62"/></svg></button><div class="overlay-img-wrap"><img class="overlay-image" alt=""><div class="lds-ripple"><div></div><div></div></div></div>${nav}</div>`;

        document.body.insertAdjacentHTML('beforeend', html);
        document.body.classList.add('u-overflowYHidden');

        const overlay = document.querySelector('.overlay');
        overlay?.addEventListener('click', (e: Event) => {
            if (e.target === overlay) {
                this.overlayRemove();
            }
        });

        document.querySelector('.zoomImgClose')?.addEventListener('click', () => {
            this.overlayRemove();
        });
        document.querySelector('.mfp-arrow-right')?.addEventListener('click', () => {
            this.nextImage();
        });
        document.querySelector('.mfp-arrow-left')?.addEventListener('click', () => {
            this.prevImage();
        });

        this.keydownHandler = (e: KeyboardEvent) => {
            if (e.key === 'Escape') {
                this.overlayRemove();
            } else if (e.key === 'ArrowLeft') {
                this.prevImage();
            } else if (e.key === 'ArrowRight') {
                this.nextImage();
            }
        };
        window.addEventListener('keydown', this.keydownHandler);

        this.renderNav();
        this.loadImage(url);
    }

    loadImage(url: string): void {
        const token = ++this.loadToken;
        const loader = new Image();
        const rippleElement = document.querySelector('.lds-ripple') as HTMLElement | null;
        const overlayImgWrap = document.querySelector('.overlay-img-wrap');

        if (overlayImgWrap) {
            overlayImgWrap.classList.remove('is-finished');
        }
        if (rippleElement) {
            rippleElement.style.display = 'inline-block';
        }

        loader.onload = () => {
            if (token !== this.loadToken) {
                return;
            }
            const imgEl = document.querySelector('.overlay-image') as HTMLImageElement | null;
            if (!imgEl) {
                return;
            }

            let width = loader.width;
            let height = loader.height;
            const maxH = window.innerHeight - 40;
            const maxW = window.innerWidth - 80;

            if (maxW < width) {
                height *= maxW / width;
                width = maxW;
                if (maxH < height) {
                    width *= maxH / height;
                    height = maxH;
                }
            } else if (maxH < height) {
                width *= maxH / height;
                height = maxH;
                if (maxW < width) {
                    height *= maxW / width;
                    width = maxW;
                }
            }

            imgEl.setAttribute('src', url);
            imgEl.style.width = width + 'px';
            imgEl.style.height = height + 'px';

            document.querySelector('.overlay-img-wrap')?.classList.add('is-finished');
            const spinner = document.querySelector('.lds-ripple') as HTMLElement | null;
            if (spinner) {
                spinner.style.display = 'none';
            }
        };

        loader.onerror = () => {
            if (token !== this.loadToken) {
                return;
            }
            const spinner = document.querySelector('.lds-ripple') as HTMLElement | null;
            if (spinner) {
                spinner.style.display = 'none';
            }
        };

        loader.src = url;
    }

    overlayRemove(): void {
        this.loadToken++;
        document.querySelector('.overlay')?.remove();
        document.body.classList.remove('is-zoomActive');
        document.body.classList.remove('u-overflowYHidden');
        if (this.keydownHandler) {
            window.removeEventListener('keydown', this.keydownHandler);
            this.keydownHandler = null;
        }
    }
}

new imgZoom();
