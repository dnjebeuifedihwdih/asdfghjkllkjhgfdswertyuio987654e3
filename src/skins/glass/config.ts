import { GENERATED_ASSETS } from '../../core/media';

export interface GlassCuratedKit {
  id: string;
  title: string;
  subtitle: string;
  badge: string;
  accent: string;
  productIds: string[];
  discountPercent: number;
}

export const GLASS_CONFIG = {
  brandName: 'آرکا آکوا',
  latinBrand: 'ARKA AQUA GLASS',
  phone: '۰۹۱۲۳۴۵۶۷۸۹',
  instagram: '@arka.beauty',
  address: 'تهران، خیابان فرشته، گالری شیشه‌ای آرکا، پلاک ۱۸',
  announcement: 'ارسال سریع با بسته‌بندی خنک‌کننده رایگان بالای ۲٬۵۰۰٬۰۰۰ تومان · کد ARKA10',
  moods: [
    {
      id: 'aqua',
      label: 'آکوا نعنایی',
      tint: 'rgba(159, 227, 224, 0.42)',
      accent: '#2D9A95',
      scene: GENERATED_ASSETS.glassHero,
    },
    {
      id: 'peach',
      label: 'هلویی مرجانی',
      tint: 'rgba(255, 184, 154, 0.42)',
      accent: '#E06E4B',
      scene: GENERATED_ASSETS.modernHero,
    },
    {
      id: 'orchid',
      label: 'ارکیده شفاف',
      tint: 'rgba(201, 167, 255, 0.42)',
      accent: '#7D54C7',
      scene: GENERATED_ASSETS.skincareSerum,
    },
    {
      id: 'champagne',
      label: 'شامپاین مرواریدی',
      tint: 'rgba(240, 221, 184, 0.48)',
      accent: '#B08944',
      scene: GENERATED_ASSETS.botanicalFragrance,
    },
  ],
  hydrationKits: [
    {
      id: 'kit-glass-skin',
      title: 'ست پایه پوست شیشه‌ای',
      subtitle: 'سرم هیالورونیک ۳بعدی + کرم سرامید ابری + ضدآفتاب فلوئید نامرئی',
      badge: 'پکیج رطوبت کامل',
      accent: '#2D9A95',
      productIds: ['skin-serum-01', 'skin-cream-02', 'skin-sunscreen-03'],
      discountPercent: 15,
    },
    {
      id: 'kit-dewy-glow',
      title: 'ست درخشش شفاف و طبیعی',
      subtitle: 'پرایمر آکوا + هایلایتر مایع مرواریدی + لیپ‌گلاس پپتیدی',
      badge: 'فینیش خیس و لطیف',
      accent: '#7D54C7',
      productIds: ['face-primer-05', 'face-highlighter-04', 'lip-gloss-02'],
      discountPercent: 12,
    },
    {
      id: 'kit-clean-prep',
      title: 'روتین پاکسازی و التیام شب',
      subtitle: 'ژل شستشوی آمینو + ماسک شب رز کاشان + بالم لب سرامید',
      badge: 'مناسب پوست حساس',
      accent: '#E06E4B',
      productIds: ['skin-cleanser-04', 'skin-mask-05', 'lip-balm-03'],
      discountPercent: 14,
    },
  ] as GlassCuratedKit[],
  brandSpotlights: [
    {
      id: 'آکوا بوتانیکا',
      latin: 'Aqua Botanica',
      specialty: 'سرم‌های آبرسان و سرامید',
      image: GENERATED_ASSETS.skincareSerum,
      accent: '#2D9A95',
    },
    {
      id: 'سولاریس',
      latin: 'Solaris Paris',
      specialty: 'ضدآفتاب نامرئی و تینت',
      image: GENERATED_ASSETS.sunscreenCreamJar,
      accent: '#E06E4B',
    },
    {
      id: 'وِلوِت رُز',
      latin: 'Velvet Rose',
      specialty: 'رژلب مخملی و کانسیلر',
      image: GENERATED_ASSETS.velvetLipstick,
      accent: '#C82854',
    },
    {
      id: 'نور آتلیه',
      latin: 'Nour Atelier',
      specialty: 'کرم‌پودر سرمی و پودر فیکس',
      image: GENERATED_ASSETS.foundationStudio,
      accent: '#8E6B48',
    },
    {
      id: 'مه‌رخ',
      latin: 'Mahrokh',
      specialty: 'خط چشم و لاک تنفس‌پذیر',
      image: GENERATED_ASSETS.nailToolsBrushes,
      accent: '#9E1A33',
    },
    {
      id: 'دِل‌کُور',
      latin: 'Maison Delcour',
      specialty: 'ادوپرفیوم‌های گیاهی و زعفران',
      image: GENERATED_ASSETS.botanicalFragrance,
      accent: '#B08944',
    },
  ],
  imageSlots: {
    aquaHero: {
      src: GENERATED_ASSETS.glassHero,
      note: 'نور سفید بالا، بطری‌های شیشه‌ای روی سنگ مرمر خیس با قطرات آب و شکست نور نرم.',
    },
    serumTexture: {
      src: GENERATED_ASSETS.skincareSerum,
      note: 'موج‌های ملایم آب و بطری کهربایی برای بازتاب پشت لایه شیشه‌ای.',
    },
  },
};
