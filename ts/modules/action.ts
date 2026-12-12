class heraAction extends heraBase {
    likeBtn: HTMLElement | null;
    selector: string = '.like-btn';
    likeLoading: boolean = false;

    constructor() {
        super();
        this.likeBtn = document.querySelector(this.selector);

        if (this.likeBtn) {
            this.likeBtn.addEventListener('click', () => {
                this.handleLike();
            });
            if (this.getCookie('like_' + this.post_id)) {
                this.likeBtn.classList.add('is-active');
            }
        }

        if (this.darkmode) {
            this.initThemeSwitcher();
        }

        const shareBtn = document.querySelector('.hArticle--share') as HTMLElement | null;
        if (shareBtn) {
            shareBtn.addEventListener('click', () => {
                const url = shareBtn.dataset.url || document.location.href;
                this.copyText(url);
            });
        }

        if (this.is_single && this.post_id > 0) {
            this.trackPostView();
        }

        if (this.is_archive && this.obvInit.archive_id > 0) {
            this.trackArchiveView();
        }
    }

    private initThemeSwitcher(): void {
        const footer = document.querySelector('.hFooter');
        if (!footer) {
            return;
        }

        const theme = localStorage.getItem('theme') || 'auto';
        const html = `<div class="hThemeSwitcher" role="group">
            <button type="button" class="${theme === 'dark' ? 'is-active' : ''}" data-action-value="dark" aria-label="${this.escapeAttr(this.obvInit.theme_dark_label)}" aria-pressed="${theme === 'dark' ? 'true' : 'false'}">
                <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24" aria-hidden="true"
                    style="color: currentcolor; width: 13px; height: 13px;">
                    <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
                </svg>
            </button>
            <button type="button" class="${theme === 'light' ? 'is-active' : ''}" data-action-value="light" aria-label="${this.escapeAttr(this.obvInit.theme_light_label)}" aria-pressed="${theme === 'light' ? 'true' : 'false'}">
                <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24" aria-hidden="true"
                    style="color: currentcolor; width: 13px; height: 13px;">
                    <circle cx="12" cy="12" r="5"></circle>
                    <path d="M12 1v2"></path>
                    <path d="M12 21v2"></path>
                    <path d="M4.22 4.22l1.42 1.42"></path>
                    <path d="M18.36 18.36l1.42 1.42"></path>
                    <path d="M1 12h2"></path>
                    <path d="M21 12h2"></path>
                    <path d="M4.22 19.78l1.42-1.42"></path>
                    <path d="M18.36 5.64l1.42-1.42"></path>
                </svg>
            </button>
            <button type="button" class="${theme === 'auto' ? 'is-active' : ''}" data-action-value="auto" aria-label="${this.escapeAttr(this.obvInit.theme_auto_label)}" aria-pressed="${theme === 'auto' ? 'true' : 'false'}">
                <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24" aria-hidden="true"
                    style="color: currentcolor; width: 13px; height: 13px;">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                    <path d="M8 21h8"></path>
                    <path d="M12 17v4"></path>
                </svg>
            </button>
        </div>`;

        footer.insertAdjacentHTML('beforeend', html);

        const buttons = footer.querySelectorAll('.hThemeSwitcher button');
        buttons.forEach((item) => {
            item.addEventListener('click', () => {
                if (item.classList.contains('is-active')) {
                    return;
                }
                buttons.forEach((btn) => {
                    btn.classList.remove('is-active');
                    btn.setAttribute('aria-pressed', 'false');
                });
                const actionValue = (item as HTMLElement).dataset.actionValue;
                if (actionValue === 'dark') {
                    localStorage.setItem('theme', 'dark');
                    document.body.classList.remove('auto');
                    document.body.classList.add('dark');
                } else if (actionValue === 'light') {
                    localStorage.setItem('theme', 'light');
                    document.body.classList.remove('auto');
                    document.body.classList.remove('dark');
                } else if (actionValue === 'auto') {
                    localStorage.setItem('theme', 'auto');
                    document.body.classList.remove('dark');
                    document.body.classList.add('auto');
                }
                item.classList.add('is-active');
                item.setAttribute('aria-pressed', 'true');
            });
        });
    }

    private escapeAttr(value: string): string {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    private copyText(text: string): void {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard
                .writeText(text)
                .then(() => {
                    this.showNotice(this.obvInit.copy_success_text, 'success');
                })
                .catch(() => {
                    this.fallbackCopyText(text);
                });
        } else {
            this.fallbackCopyText(text);
        }
    }

    private fallbackCopyText(text: string): void {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        let copied = false;
        try {
            copied = document.execCommand('copy');
        } catch (_e) {
            copied = false;
        }
        textarea.remove();
        if (copied) {
            this.showNotice(this.obvInit.copy_success_text, 'success');
        } else {
            this.showNotice(this.obvInit.copy_error_text, 'error');
        }
    }

    trackPostView(): void {
        const url = this.obvInit.restfulBase + 'hera/v1/view';
        fetch(url, {
            method: 'POST',
            body: JSON.stringify({ id: this.post_id }),
            headers: {
                'X-WP-Nonce': this.obvInit.nonce,
                'Content-Type': 'application/json',
            },
        }).catch(() => {});
    }

    trackArchiveView(): void {
        if (document.querySelector('.hTerm--header')) {
            const id = this.obvInit.archive_id;
            fetch(`${this.obvInit.restfulBase}hera/v1/archive/${id}`, {
                method: 'POST',
                headers: {
                    'X-WP-Nonce': this.obvInit.nonce,
                    'Content-Type': 'application/json',
                },
            }).catch(() => {});
        }
    }

    handleLike(): void {
        if (this.getCookie('like_' + this.post_id)) {
            this.showNotice(this.obvInit.like_success_text, 'success');
            return;
        }
        if (this.likeLoading || !this.post_id) {
            return;
        }
        this.likeLoading = true;
        this.likeBtn?.classList.add('is-active');

        const url = this.obvInit.restfulBase + 'hera/v1/like';
        fetch(url, {
            method: 'POST',
            body: JSON.stringify({ id: this.post_id }),
            headers: {
                'X-WP-Nonce': this.obvInit.nonce,
                'Content-Type': 'application/json',
            },
        })
            .then((response) => {
                if (!response.ok) {
                    throw new Error('Request failed');
                }
                return response.json();
            })
            .then((data) => {
                this.likeLoading = false;
                if (data && data.code === 200) {
                    this.showNotice(this.obvInit.like_success_text, 'success');
                    this.setCookie('like_' + this.post_id, '1', 1);
                } else {
                    this.likeBtn?.classList.remove('is-active');
                    this.showNotice(
                        (data && data.message) || this.obvInit.like_error_text,
                        'error'
                    );
                }
            })
            .catch(() => {
                this.likeLoading = false;
                this.likeBtn?.classList.remove('is-active');
                this.showNotice(this.obvInit.like_error_text, 'error');
            });
    }
}

new heraAction();
