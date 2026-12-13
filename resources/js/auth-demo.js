export default () => ({
    mode: 'login',
    email: '',
    password: '',
    repeat: '',
    errors: {},
    resent: false,
    titles: {
        login: 'Вход',
        register: 'Регистрация',
        verify: 'Проверьте почту',
        forgot: 'Восстановление пароля',
        sent: 'Письмо для сброса',
        expired: 'Ссылка устарела',
        reset: 'Новый пароль',
        done: 'Пароль изменён',
    },
    actions: {
        login: 'Войти',
        register: 'Создать аккаунт',
        verify: 'Отправить ещё раз',
        forgot: 'Отправить ссылку',
        sent: 'Отправить ещё раз',
        expired: 'Запросить ссылку',
        reset: 'Сохранить пароль',
        done: 'Войти',
    },
    clear() {
        this.email = this.password = this.repeat = '';
        this.resent = false;
        this.errors = {};
        this.$refs.form.reset();
    },
    go(mode) {
        this.clear();
        this.mode = mode;
        this.$nextTick(() => {
            const first = [...this.$refs.form.elements].find((el) => el.offsetWidth);
            first?.focus();
        });
    },
    open(mode) {
        this.go(mode);
        this.$refs.modal.showModal();
    },
    submit() {
        if (
            ['login', 'register', 'forgot'].includes(this.mode) &&
            (!this.email.trim() || !this.$refs.form.elements.email.validity.valid)
        ) {
            this.errors.email = 'Введите корректный адрес почты';
        }
        if (['login', 'register', 'reset'].includes(this.mode) && this.password.length < 8) {
            this.errors.password = 'Введите не менее 8 символов';
        }
        if (this.mode === 'reset' && this.password !== this.repeat) {
            this.errors.repeat = 'Пароли не совпадают';
        }
        const firstError = Object.keys(this.errors).find((key) => this.errors[key]);
        if (firstError) return this.$refs.form.elements[firstError].focus();
        if (this.mode === 'login') {
            this.$refs.modal.close();
            this.notify('Демо · Форма заполнена верно');
        } else if (['verify', 'sent'].includes(this.mode)) {
            this.resent = true;
        } else {
            this.go(
                { register: 'verify', forgot: 'sent', expired: 'forgot', reset: 'done', done: 'login' }[
                    this.mode
                ],
            );
        }
    },
});
