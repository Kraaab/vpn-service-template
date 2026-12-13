import english from '../../lang/en.json';

const t = (text) => document.documentElement.lang === 'en' ? english[text] ?? text : text;

export default () => ({
    mode: 'login',
    errors: {},
    sending: false,
    email: '',
    get needsPassword() {
        return ['login', 'register', 'reset'].includes(this.mode);
    },
    titles: {
        forgot: t('Восстановление пароля'),
        sent: t('Проверьте почту'),
        reset: t('Новый пароль'),
        invalid: t('Ссылка устарела'),
        done: t('Пароль изменён'),
        verify: t('Проверьте почту'),
        expired: t('Ссылка устарела'),
        resent: t('Проверьте почту'),
        login: t('Вход'),
        register: t('Регистрация'),
    },
    actions: {
        wait: t('Подождите…'),
        forgot: t('Отправить ссылку'),
        sent: t('Отправить ещё раз'),
        reset: t('Сохранить пароль'),
        invalid: t('Запросить ссылку'),
        done: t('Войти'),
        verify: t('Отправить ещё раз'),
        expired: t('Запросить ссылку'),
        resent: t('Отправить ещё раз'),
        login: t('Войти'),
        register: t('Создать аккаунт'),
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
        if (location.search.includes('auth=')) history.replaceState(null, '', location.pathname);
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
                this.errors.form = [t('Слишком много попыток. Попробуйте через минуту.')];
            } else if (response.status === 419 || response.status === 401) {
                this.errors.form = [t('Сеанс истёк. Обновите страницу.')];
            } else if (response.ok && !response.redirected) {
                const result = await response.json();
                if (result.redirect) window.location.assign(result.redirect);
                else this.change(result.mode);
            } else {
                this.errors.form = [t('Не удалось выполнить запрос. Попробуйте позже.')];
            }
        } catch {
            this.errors.form = [t('Проверьте соединение и попробуйте ещё раз.')];
        } finally {
            this.sending = false;
        }
    },
});
