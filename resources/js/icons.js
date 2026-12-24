import {
    ArrowLeft,
    ArrowRight,
    Award,
    BookOpen,
    BriefcaseMedical,
    Building2,
    CalendarDays,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    CircleAlert,
    CircleCheck,
    Clock,
    ExternalLink,
    Eye,
    EyeOff,
    Flag,
    GraduationCap,
    Heart,
    HeartHandshake,
    HeartPulse,
    ImagePlus,
    Inbox,
    Info,
    Landmark,
    LayoutDashboard,
    Library,
    ListChecks,
    Lock,
    LogOut,
    Mail,
    MapPin,
    Megaphone,
    Menu,
    MessageSquareQuote,
    Microscope,
    Newspaper,
    Pencil,
    Phone,
    Pin,
    Plus,
    RotateCcw,
    Save,
    Search,
    SearchX,
    Send,
    ShieldCheck,
    SlidersHorizontal,
    Sparkles,
    SquarePen,
    Stethoscope,
    Tag,
    Target,
    Trash2,
    Upload,
    Users,
    Wifi,
    X,
    createIcons,
} from 'lucide';

/*
 * Daftar ikon Lucide yang digunakan pada prototipe AKBIS.
 * Hanya ikon terpakai yang diimpor agar ukuran bundle tetap kecil.
 * Nama kebab-case pada data-lucide otomatis dipetakan ke nama PascalCase
 * oleh createIcons (contoh: "graduation-cap" -> GraduationCap).
 */
export const icons = {
    ArrowLeft,
    ArrowRight,
    Award,
    BookOpen,
    BriefcaseMedical,
    Building2,
    CalendarDays,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    CircleAlert,
    CircleCheck,
    Clock,
    ExternalLink,
    Eye,
    EyeOff,
    Flag,
    GraduationCap,
    Heart,
    HeartHandshake,
    HeartPulse,
    ImagePlus,
    Inbox,
    Info,
    Landmark,
    LayoutDashboard,
    Library,
    ListChecks,
    Lock,
    LogOut,
    Mail,
    MapPin,
    Megaphone,
    Menu,
    MessageSquareQuote,
    Microscope,
    Newspaper,
    Pencil,
    Phone,
    Pin,
    Plus,
    RotateCcw,
    Save,
    Search,
    SearchX,
    Send,
    ShieldCheck,
    SlidersHorizontal,
    Sparkles,
    SquarePen,
    Stethoscope,
    Tag,
    Target,
    Trash2,
    Upload,
    Users,
    Wifi,
    X,
};

/**
 * Mengganti seluruh elemen [data-lucide] di dalam root menjadi SVG Lucide.
 * Panggil ulang setelah konten dinamis (Alpine x-for/x-show) ditambahkan.
 *
 * Contoh penulisan:
 *   <i data-lucide="megaphone" class="icon icon-card"></i>
 *   <i data-lucide="plus" class="icon icon-button"></i>
 */
export function initLucideIcons(root = document) {
    createIcons({
        icons,
        root,
        attrs: {
            'aria-hidden': 'true',
            focusable: 'false',
            'stroke-width': 2,
        },
    });
}

/** Dipanggil setelah modul lain selesai memuat, mis. setelah Alpine render. */
export function refreshLucideIcons(root = document) {
    initLucideIcons(root);
}
