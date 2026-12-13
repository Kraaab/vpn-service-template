import "./motion";
import Alpine from 'alpinejs';
import {
    createIcons,
    AppWindow,
    ArrowDown,
    MonitorSmartphone,
    Tablet,
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    Bell,
    Check,
    ChevronDown,
    ChevronRight,
    Info,
    LogOut,
    CircleCheck,
    Download,
    Eye,
    EyeOff,
    Globe,
    Laptop,
    Layers,
    LayoutGrid,
    ListCollapse,
    LoaderCircle,
    LockKeyhole,
    Mail,
    Menu,
    Monitor,
    Moon,
    MousePointer2,
    Palette,
    PanelLeft,
    PanelTop,
    PanelsTopLeft,
    Plus,
    Power,
    RefreshCw,
    Search,
    Settings,
    Shapes,
    Share2,
    ShieldCheck,
    Smartphone,
    Sun,
    Tag,
    TextCursorInput,
    ToggleLeft,
    Type,
    User,
    Wifi,
    X,
    Zap,
} from 'lucide';
import access from './access';
import authDemo from './auth-demo';
import drawAurora from './aurora';

createIcons({
    icons: {
        AppWindow,
        ArrowDown,
        MonitorSmartphone,
        Tablet,
        ArrowLeft,
        ArrowRight,
        ArrowUpRight,
        Bell,
        Check,
        ChevronDown,
        ChevronRight,
        Info,
        LogOut,
        CircleCheck,
        Download,
        Eye,
        EyeOff,
        Globe,
        Laptop,
        Layers,
        LayoutGrid,
        ListCollapse,
        LoaderCircle,
        LockKeyhole,
        Mail,
        Menu,
        Monitor,
        Moon,
        MousePointer2,
        Palette,
        PanelLeft,
        PanelTop,
        PanelsTopLeft,
        Plus,
        Power,
        RefreshCw,
        Search,
        Settings,
        Shapes,
        Share2,
        ShieldCheck,
        Smartphone,
        Sun,
        Tag,
        TextCursorInput,
        ToggleLeft,
        Type,
        User,
        Wifi,
        X,
        Zap,
    },
    attrs: { 'stroke-width': 1.75 },
});

Alpine.data('authDemo', authDemo);
Alpine.data('catalog', () => ({
    light: document.documentElement.hasAttribute('data-light'),
    collapsed: false,
    message: '',
    timer: null,
    query: '',
    selected: 0,
    shortcutKey: /Mac/.test(navigator.platform) ? '⌘ K' : 'Ctrl K',
    toggleMenu() {
        if (matchMedia('(max-width: 1023px)').matches) this.$refs.drawer.showModal();
        else this.collapsed = !this.collapsed;
    },
    theme() {
        this.light = !this.light;
        document.documentElement.toggleAttribute('data-light', this.light);
        localStorage.setItem('kit-theme', this.light ? 'light' : 'dark');
    },
    search() {
        this.query = '';
        this.selected = 0;
        this.$refs.finder.showModal();
    },
    shortcut(e) {
        if ((e.ctrlKey || e.metaKey) && e.code === 'KeyK') {
            e.preventDefault();
            if (!document.querySelector('dialog[open]')) this.search();
        }
    },
    matches(text) {
        return text.toLowerCase().includes(this.query.trim().toLowerCase());
    },
    get results() {
        return [...this.$refs.results.querySelectorAll('a')].filter((el) => this.matches(el.dataset.key));
    },
    active(el) {
        return this.results[this.selected] === el;
    },
    move(step) {
        const count = this.results.length;
        if (!count) return;
        this.selected = (this.selected + step + count) % count;
        this.results[this.selected].scrollIntoView({ block: 'nearest' });
    },
    choose() {
        this.results[this.selected]?.click();
    },
    notify(text) {
        this.message = text;
        clearTimeout(this.timer);
        this.timer = setTimeout(() => (this.message = ''), 2000);
    },
    color(token) {
        const theme = this.light ? document.documentElement : document.body;
        return getComputedStyle(theme)
            .getPropertyValue('--' + token)
            .trim()
            .toUpperCase();
    },
    async copy(value) {
        try {
            await navigator.clipboard.writeText(value);
            this.notify('Скопировано · ' + value);
        } catch {
            this.notify('Скопируйте вручную · ' + value);
        }
    },
}));
Alpine.data('access', access);
Alpine.start();

const canvas = document.querySelector('.hero canvas');
if (canvas) new ResizeObserver(() => drawAurora(canvas)).observe(canvas);
