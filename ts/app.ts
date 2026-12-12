interface ObvInit {
    like_success_text: string;
    like_error_text: string;
    copy_success_text: string;
    copy_error_text: string;
    now_text: string;
    comment_success_text: string;
    comment_moderation_text: string;
    comment_error_text: string;
    theme_dark_label: string;
    theme_light_label: string;
    theme_auto_label: string;
    archive_id: number;
    nonce: string;
    restfulBase: string;
    is_single: boolean;
    post_id: number;
    is_archive: boolean;
    darkmode: boolean;
    image_zoom: boolean;
    hide_home_cover: boolean;
    version: string;
}

interface Window {
    obvInit?: ObvInit;
}

class heraBase {
    is_single: boolean = false;
    post_id: number = 0;
    is_archive: boolean = false;
    darkmode: boolean = false;
    VERSION: string = '';
    obvInit: ObvInit;

    constructor() {
        const obvInit: ObvInit = window.obvInit || {
            like_success_text: 'Thanks for your like!',
            like_error_text: 'Action failed. Please try again.',
            copy_success_text: 'Link copied to clipboard!',
            copy_error_text: 'Failed to copy link.',
            now_text: 'Just now',
            comment_success_text: 'Comment submitted successfully!',
            comment_moderation_text: 'Your comment is awaiting moderation.',
            comment_error_text: 'Failed to submit comment. Please try again.',
            theme_dark_label: 'Dark mode',
            theme_light_label: 'Light mode',
            theme_auto_label: 'System theme',
            archive_id: 0,
            nonce: '',
            restfulBase: '',
            is_single: false,
            post_id: 0,
            is_archive: false,
            darkmode: false,
            image_zoom: false,
            hide_home_cover: false,
            version: '',
        };
        this.is_single = !!obvInit.is_single;
        this.post_id = Number(obvInit.post_id) || 0;
        this.is_archive = !!obvInit.is_archive;
        this.darkmode = !!obvInit.darkmode;
        this.VERSION = obvInit.version || '';
        this.obvInit = obvInit;
    }

    getCookie(name: string): string {
        const prefix = encodeURIComponent(name) + '=';
        const cookies = document.cookie ? document.cookie.split(';') : [];
        for (let i = 0; i < cookies.length; i++) {
            const cookie = cookies[i].trim();
            if (cookie.indexOf(prefix) === 0) {
                return decodeURIComponent(cookie.substring(prefix.length));
            }
        }
        return '';
    }

    setCookie(name: string, value: string, days: number): void {
        const date = new Date();
        date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
        const secure = window.location.protocol === 'https:' ? ';Secure' : '';
        document.cookie = `${encodeURIComponent(name)}=${encodeURIComponent(value)};expires=${date.toUTCString()};path=/;SameSite=Lax${secure}`;
    }

    showNotice(message: string, type: 'success' | 'error' = 'success'): void {
        document.querySelectorAll('.notice--wrapper').forEach((el) => el.remove());

        const notice = document.createElement('div');
        notice.className = `notice--wrapper notice--${type} is-active`;
        notice.setAttribute('role', 'status');
        notice.setAttribute('aria-live', 'polite');
        notice.textContent = message;

        document.body.appendChild(notice);
        window.setTimeout(() => {
            notice.remove();
        }, 3000);
    }
}

(function initNavigationControls() {
    const readingModeBtn = document.querySelector('.nav--clicker');
    if (readingModeBtn) {
        readingModeBtn.addEventListener('click', () => {
            document.body.classList.toggle('is-readingMode');
        });
    }

    const closeMenu = () => {
        document.querySelector('.site--nav')?.classList.remove('is-active');
        document.body.classList.remove('menu--actived');
    };

    const menuIcon = document.querySelector('.menu--icon');
    if (menuIcon) {
        menuIcon.addEventListener('click', () => {
            document.querySelector('.site--nav')?.classList.add('is-active');
            document.body.classList.add('menu--actived');
        });
    }

    const searchIcon = document.querySelector('.search--icon');
    if (searchIcon) {
        searchIcon.addEventListener('click', () => {
            const active = document.body.classList.toggle('search--actived');
            if (active) {
                const input = document.querySelector('.search-field') as HTMLInputElement | null;
                input?.focus();
            }
        });
    }

    const mask = document.querySelector('.mask');
    if (mask) {
        mask.addEventListener('click', closeMenu);
    }

    document.addEventListener('keydown', (e: KeyboardEvent) => {
        if (e.key === 'Escape' && document.body.classList.contains('menu--actived')) {
            closeMenu();
        }
    });
})();
