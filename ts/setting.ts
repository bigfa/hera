interface SettingObvInit {
    ajaxurl: string;
    success_message: string;
    error_message?: string;
    upload_title: string;
    upload_button?: string;
}

declare const obvInit: SettingObvInit;
declare const wp: {
    media: (options: {
        title: string;
        multiple: boolean;
        button?: { text?: string };
    }) => {
        open: () => {
            on: (event: string, callback: () => void) => void;
        };
        state: () => {
            get: (key: string) => {
                first: () => {
                    toJSON: () => { url: string };
                };
            };
        };
    };
};
declare const jQuery: any;

(function initAdminSettings() {
    const tabs = document.querySelectorAll('.leftpanel li');
    const panels = document.querySelectorAll('.div-tab');

    tabs.forEach((element, index) => {
        element.addEventListener('click', () => {
            tabs.forEach((tab) => tab.classList.remove('active'));
            element.classList.add('active');
            panels.forEach((panel) => panel.classList.add('hidden'));
            if (panels[index]) {
                panels[index].classList.remove('hidden');
            }
        });
    });

    const uploadBtn = document.querySelector('#upload-categoryCover');
    uploadBtn?.addEventListener('click', (event: Event) => {
        event.preventDefault();
        const frame = wp.media({
            title: obvInit.upload_title,
            multiple: false,
            button: {
                text: obvInit.upload_button || obvInit.upload_title,
            },
        });

        frame.open().on('select', () => {
            const uploadedImage = frame.state().get('selection').first();
            const imageUrl = uploadedImage.toJSON().url;
            const input = document.querySelector('#_category_cover') as HTMLInputElement | null;
            if (input) {
                input.value = imageUrl;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });

    const showAdminNotice = (message: string, isError: boolean) => {
        document.querySelectorAll('#hera-settings_updated').forEach((el) => el.remove());

        const wrap = document.querySelector('.pure-wrap');
        if (!wrap || !wrap.parentNode) {
            return;
        }

        const notice = document.createElement('div');
        notice.id = 'hera-settings_updated';
        notice.className = isError
            ? 'notice notice-error is-dismissible'
            : 'notice notice-success settings-error is-dismissible';

        const p = document.createElement('p');
        const strong = document.createElement('strong');
        strong.textContent = message;
        p.appendChild(strong);

        const dismissBtn = document.createElement('button');
        dismissBtn.type = 'button';
        dismissBtn.className = 'notice-dismiss';
        dismissBtn.addEventListener('click', () => notice.remove());

        notice.appendChild(p);
        notice.appendChild(dismissBtn);
        wrap.parentNode.insertBefore(notice, wrap);
        window.scrollTo(0, 0);
    };

    const saveBtn = document.querySelector('#pure-save') as HTMLButtonElement | null;
    let isSaving = false;

    saveBtn?.addEventListener('click', (event: Event) => {
        event.preventDefault();
        if (isSaving) {
            return;
        }

        const form = document.querySelector('#pure-form') as HTMLFormElement | null;
        if (!form) {
            return;
        }

        const formData = new FormData(form);
        const params = new URLSearchParams();
        formData.forEach((value, key) => {
            params.append(key, String(value));
        });
        params.append('action', 'hera_setting');

        isSaving = true;
        saveBtn.disabled = true;

        jQuery.ajax({
            url: obvInit.ajaxurl,
            data: params.toString(),
            type: 'POST',
            success: (res: { code?: number; message?: string }) => {
                isSaving = false;
                saveBtn.disabled = false;
                if (res && res.code === 200) {
                    showAdminNotice(obvInit.success_message, false);
                } else {
                    showAdminNotice(
                        (res && res.message) || obvInit.error_message || 'Failed to save settings.',
                        true
                    );
                }
            },
            error: (xhr: { responseJSON?: { message?: string } }) => {
                isSaving = false;
                saveBtn.disabled = false;
                const msg =
                    (xhr && xhr.responseJSON && xhr.responseJSON.message) ||
                    obvInit.error_message ||
                    'Failed to save settings.';
                showAdminNotice(msg, true);
            },
        });
    });

    const switches = document.querySelectorAll<HTMLElement>('.pure-setting-switch');
    switches.forEach((sw) => {
        sw.addEventListener('click', () => {
            const targetId = sw.getAttribute('data-id');
            if (!targetId) {
                return;
            }
            const input = document.getElementById(targetId) as HTMLInputElement | null;
            const willActivate = !sw.classList.contains('active');
            sw.classList.toggle('active', willActivate);
            sw.setAttribute('aria-checked', willActivate ? 'true' : 'false');
            if (input) {
                input.value = willActivate ? '1' : '0';
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });
})();
