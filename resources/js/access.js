export default ({ titles, actions, messages }) => ({
    titles,
    actions,
    mode: 'login',
    errors: {},
    sending: false,
    email: '',
    get needsPassword() {
        return ['login', 'register', 'reset'].includes(this.mode);
    },
    init() {
        const mode = this.$el.dataset.initial;
        if (Object.hasOwn(this.titles, mode)) {
            this.$nextTick(() => this.open(mode));
        }
    },
    open(mode) {
        this.change(mode);
        this.$refs.dialog.showModal();
    },
    change(mode) {
        this.mode = mode;
        this.errors = {};
        this.$refs.form.reset();
        this.$refs.form.elements.email.value = this.email;
        queueMicrotask(() => {
            if (this.$refs.dialog.open && !this.$refs.form.contains(document.activeElement)) {
                [...this.$refs.form.elements].find((el) => el.offsetWidth)?.focus();
            }
        });
    },
    close() {
        this.email = '';
        this.$refs.form.reset();
        const url = new URL(location.href);
        if (url.searchParams.has('auth')) {
            url.searchParams.delete('auth');
            history.replaceState(history.state, '', url);
        }
    },
    async send() {
        if (this.sending) return;
        if (this.mode === 'done') return this.change('login');
        if (this.mode === 'invalid') return this.change('forgot');
        this.errors = {};
        const form = this.$refs.form;
        const data = new FormData(form);
        this.email = data.get('email') || this.email;
        this.sending = true;
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: data,
                headers: { Accept: 'application/json' },
            });
            if (response.status === 422) {
                this.errors = (await response.json()).errors;
                form.elements[Object.keys(this.errors)[0]]?.focus();
            } else if (response.status === 429) {
                this.errors.form = [messages.throttled];
            } else if (response.status === 419 || response.status === 401) {
                this.errors.form = [messages.expired];
            } else if (response.ok && !response.redirected) {
                const result = await response.json();
                if (result.redirect) window.location.assign(result.redirect);
                else this.change(result.mode);
            } else {
                this.errors.form = [messages.failed];
            }
        } catch {
            this.errors.form = [messages.offline];
        } finally {
            this.sending = false;
        }
    },
});
