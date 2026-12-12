interface CommentResponseData {
    author_avatar_urls: string;
    comment_author: string;
    comment_author_url: string;
    comment_content: string;
    comment_date: string;
    comment_date_gmt: string;
    comment_ID: number;
    comment_approved?: string;
}

class heraComment extends heraBase {
    loading: boolean = false;

    constructor() {
        super();
        this.init();
    }

    private init(): void {
        const form = document.querySelector('.comment-form') as HTMLFormElement | null;
        if (!form) {
            return;
        }

        form.addEventListener('submit', (e: Event) => {
            e.preventDefault();
            if (this.loading) {
                return;
            }

            const formData = new FormData(form);
            const formDataObj: { [index: string]: FormDataEntryValue } = {};
            formData.forEach((value, key) => {
                formDataObj[key] = value;
            });

            this.loading = true;
            const submitBtn = form.querySelector('input[type="submit"], button[type="submit"]') as
                | HTMLInputElement
                | HTMLButtonElement
                | null;
            if (submitBtn) {
                submitBtn.disabled = true;
            }

            fetch(this.obvInit.restfulBase + 'hera/v1/comment', {
                method: 'POST',
                body: JSON.stringify(formDataObj),
                headers: {
                    'X-WP-Nonce': this.obvInit.nonce,
                    'Content-Type': 'application/json',
                },
            })
                .then((response) =>
                    response.json().catch(() => ({
                        code: response.status || 500,
                        message: this.obvInit.comment_error_text,
                    }))
                )
                .then((data) => {
                    this.loading = false;
                    if (submitBtn) {
                        submitBtn.disabled = false;
                    }

                    if (!data || data.code !== 200 || !data.data) {
                        const msg =
                            data && typeof data.message === 'string' && data.message
                                ? data.message
                                : this.obvInit.comment_error_text;
                        this.showNotice(msg, 'error');
                        return;
                    }

                    this.renderComment(data.data as CommentResponseData);
                    this.showNotice(this.obvInit.comment_success_text, 'success');
                })
                .catch(() => {
                    this.loading = false;
                    if (submitBtn) {
                        submitBtn.disabled = false;
                    }
                    this.showNotice(this.obvInit.comment_error_text, 'error');
                });
        });
    }

    private renderComment(comment: CommentResponseData): void {
        const cancelLink = document.getElementById('cancel-comment-reply-link');
        const respondEl = document.getElementById('respond');
        const tempDiv = document.getElementById('wp-temp-form-div');
        const parentInput = document.getElementById('comment_parent') as HTMLInputElement | null;
        const parentId = parentInput ? parentInput.value : '0';

        const li = document.createElement('li');
        li.className = 'comment hComment--item';
        li.id = `comment-${comment.comment_ID}`;

        const body = document.createElement('div');
        body.className = 'hComment--body hComment--body__fresh';

        const header = document.createElement('header');
        header.className = 'hComment--header';

        const avatarWrap = document.createElement('div');
        avatarWrap.className = 'hComment--avatar';
        const avatarImg = document.createElement('img');
        avatarImg.alt = comment.comment_author || '';
        avatarImg.src = comment.author_avatar_urls || '';
        avatarImg.className = 'avatar';
        avatarImg.height = 42;
        avatarImg.width = 42;
        avatarWrap.appendChild(avatarImg);

        const meta = document.createElement('div');
        meta.className = 'hComment--meta';
        const authorSpan = document.createElement('span');
        authorSpan.textContent = comment.comment_author || '';
        const timeEl = document.createElement('time');
        timeEl.className = 'hComment--time';
        timeEl.textContent = this.obvInit.now_text;
        meta.appendChild(authorSpan);
        meta.appendChild(timeEl);

        header.appendChild(avatarWrap);
        header.appendChild(meta);

        const contentDiv = document.createElement('div');
        contentDiv.className = 'hComment--content';
        if (comment.comment_approved === '0') {
            const awaitingP = document.createElement('p');
            awaitingP.className = 'hComment--awaiting';
            awaitingP.textContent = this.obvInit.comment_moderation_text;
            contentDiv.appendChild(awaitingP);
        }
        const commentBodyWrap = document.createElement('div');
        commentBodyWrap.innerHTML = comment.comment_content || '';
        while (commentBodyWrap.firstChild) {
            contentDiv.appendChild(commentBodyWrap.firstChild);
        }

        body.appendChild(header);
        body.appendChild(contentDiv);
        li.appendChild(body);

        if (cancelLink) {
            cancelLink.style.display = 'none';
            cancelLink.onclick = null;
        }
        if (parentInput) {
            parentInput.value = '0';
        }
        if (tempDiv && respondEl && tempDiv.parentNode) {
            tempDiv.parentNode.insertBefore(respondEl, tempDiv);
            tempDiv.parentNode.removeChild(tempDiv);
        }

        document.querySelectorAll('.hComment--body__fresh').forEach((el) => {
            el.classList.remove('hComment--body__fresh');
        });

        const commentInput = document.getElementById('comment') as HTMLTextAreaElement | null;
        if (commentInput) {
            commentInput.value = '';
        }

        if (parentId && parentId !== '0') {
            const parentComment = document.getElementById('comment-' + parentId);
            if (parentComment) {
                let childrenList: Element | null = null;
                for (let i = 0; i < parentComment.children.length; i++) {
                    if (parentComment.children[i].classList.contains('children')) {
                        childrenList = parentComment.children[i];
                        break;
                    }
                }
                if (!childrenList) {
                    childrenList = document.createElement('ol');
                    childrenList.className = 'children';
                    parentComment.appendChild(childrenList);
                }
                childrenList.appendChild(li);
            } else {
                document.querySelector('.hComment--list')?.appendChild(li);
            }
        } else {
            document.querySelector('.hComment--placeholder')?.remove();
            document.querySelector('.hComment--list')?.appendChild(li);
        }

        const countEl = document.querySelector('.hComment--count');
        if (countEl && countEl.textContent) {
            const current = parseInt(countEl.textContent.replace(/[^\d]/g, ''), 10);
            if (!isNaN(current)) {
                countEl.textContent = String(current + 1);
            }
        }

        li.scrollIntoView({ behavior: 'smooth' });
    }
}

new heraComment();
