import { GENERATED_ASSETS } from '../../core/media';

export interface ModernComboBundle {
  id: string;
  title: string;
  subtitle: string;
  badge: string;
  tiltClass: string;
  surface: string;
  accent: string;
  productIds: string[];
  discountPercent: number;
}

export interface ModernBrandSpotlight {
  id: string;
  latin: string;
  tagline: string;
  image: string;
  accent: string;
  tiltClass: string;
}

export const MODERN_CONFIG = {
  brandName: 'آرکا بیوتی',
  skinTitle: 'استودیو مدرن',
  phone: '۰۹۱۲۳۴۵۶۷۸۹',
  instagram: '@arka.beauty',
  address: 'تهران، خیابان فرشته، نبش کوچه مریم، پلاک ۱۸',
  announcement: 'ارسال اکسپرس رایگان برای سفارش‌های بالای ۲٬۵۰۰٬۰۰۰ تومان · کد هدیه نخستین خرید: ARKA10',
  heroShades: [
    {
      id: 'velvet-rose',
      name: 'تمشک مخملی',
      latin: '04 Baie Velours',
      hex: '#D92E5F',
      surface: '#FBF3F5',
      tintGlow: 'rgba(217, 46, 95, 0.14)',
      accentText: '#B81D4B',
      headline: 'پوستِ زنده، رنگِ خالص و بی‌تکلف',
      subheadline:
        'فرمولاسیون سبک و تنفس‌پذیر بر پایه سرم‌های گیاهی و پیگمنت‌های خالص؛ ساخته‌شده برای درخشش طبیعی و ماندگار در تمام روز.',
      productId: 'lip-velvet-01',
      shadeId: 'sh-berry',
      image: GENERATED_ASSETS.modernHero,
      secondaryImage: GENERATED_ASSETS.velvetLipstick,
    },
    {
      id: 'sunlit-peach',
      name: 'مرجان و هلو',
      latin: '02 Nectarine',
      hex: '#E87358',
      surface: '#FCF5F0',
      tintGlow: 'rgba(232, 115, 88, 0.15)',
      accentText: '#C64F34',
      headline: 'گرمای آفتاب روی گونه و لب',
      subheadline:
        'رژگونه‌های کرمی ذوب‌شونده و لیپ‌گلاس پپتیدی که در ۳۰ ثانیه شادابی صبحگاهی را بدون سنگینی بازمی‌گردانند.',
      productId: 'face-blush-03',
      shadeId: 'sh-nectar',
      image: GENERATED_ASSETS.velvetLipstick,
      secondaryImage: GENERATED_ASSETS.blushPowderCompact,
    },
    {
      id: 'botanical-dew',
      name: 'شبنم شفاف',
      latin: '3D Hydra Dew',
      hex: '#3E9A95',
      surface: '#F3F8F8',
      tintGlow: 'rgba(62, 154, 149, 0.14)',
      accentText: '#236F6B',
      headline: 'مراقبت پیش از رنگ، لطافتِ ماندگار',
      subheadline:
        'سرم‌های سه‌وزنی هیالورونیک و ضدآفتاب فلوئید نامرئی برای آماده‌سازی پوستی یکدست، مرطوب و بدون رد سفید.',
      productId: 'skin-serum-01',
      shadeId: 'sh-clear-serum',
      image: GENERATED_ASSETS.skincareSerum,
      secondaryImage: GENERATED_ASSETS.glassHero,
    },
  ],
  combos: [
    {
      id: 'combo-lip-cheek',
      title: 'ست ۱۰ دقیقه‌ای لب و گونه',
      subtitle: 'رژلب مخملی + رژگونه کرمی ذوب‌شونده برای آرایش روزانه گرم',
      badge: 'انتخاب میکاپ‌آرتیست‌ها',
      tiltClass: 'lg:-rotate-2',
      surface: '#FDF1F4',
      accent: '#C82854',
      productIds: ['lip-velvet-01', 'face-blush-03'],
      discountPercent: 12,
    },
    {
      id: 'combo-glass-prep',
      title: 'پکیج آماده‌سازی پوست شیشه‌ای',
      subtitle: 'سرم هیالورونیک ۳بعدی + ضدآفتاب فلوئید نامرئی + پرایمر آبرسان',
      badge: 'بیشترین محبوبیت',
      tiltClass: 'lg:rotate-1',
      surface: '#EFF7F6',
      accent: '#2B8A85',
      productIds: ['skin-serum-01', 'skin-sunscreen-03', 'face-primer-05'],
      discountPercent: 15,
    },
    {
      id: 'combo-eye-drama',
      title: 'ست نگاه مخملی و خط دقیق',
      subtitle: 'پالت سایه ۹ رنگ طلوع کویر + ریمل لیفت آرکا + خط چشم کالیگرافی',
      badge: 'مناسب مهمانی',
      tiltClass: 'lg:-rotate-1',
      surface: '#FAF2EC',
      accent: '#B55B3E',
      productIds: ['eye-palette-02', 'eye-mascara-01', 'eye-liner-03'],
      discountPercent: 14,
    },
  ] as ModernComboBundle[],
  brandSpotlights: [
    {
      id: 'وِلوِت رُز',
      latin: 'Velvet Rose',
      tagline: 'پیگمنت‌های مخملی و رژلب‌های بدون خشکی',
      image: GENERATED_ASSETS.velvetLipstick,
      accent: '#C82854',
      tiltClass: '-rotate-2',
    },
    {
      id: 'سولاریس',
      latin: 'Solaris Paris',
      tagline: 'ضدآفتاب نامرئی، تینت ابری و رژگونه کرمی',
      image: GENERATED_ASSETS.blushPowderCompact,
      accent: '#E87358',
      tiltClass: 'rotate-1',
    },
    {
      id: 'آکوا بوتانیکا',
      latin: 'Aqua Botanica',
      tagline: 'سرم‌های هیالورونیک، سرامید و شوینده ملایم',
      image: GENERATED_ASSETS.skincareSerum,
      accent: '#2B8A85',
      tiltClass: '-rotate-1',
    },
    {
      id: 'نور آتلیه',
      latin: 'Nour Atelier',
      tagline: 'کرم‌پودر سرمی و پالت‌های سایه حرفه‌ای',
      image: GENERATED_ASSETS.foundationStudio,
      accent: '#B68452',
      tiltClass: 'rotate-2',
    },
    {
      id: 'مه‌رخ',
      latin: 'Mahrokh',
      tagline: 'خط چشم دقیق، مداد لب و لاک تنفس‌پذیر',
      image: GENERATED_ASSETS.nailToolsBrushes,
      accent: '#9E1A33',
      tiltClass: '-rotate-2',
    },
    {
      id: 'دِل‌کُور',
      latin: 'Maison Delcour',
      tagline: 'عطرسازی نیش ایرانی با زعفران و رز کاشان',
      image: GENERATED_ASSETS.botanicalFragrance,
      accent: '#B8923F',
      tiltClass: 'rotate-1',
    },
  ] as ModernBrandSpotlight[],
  imageSlots: {
    heroCampaign: {
      src: GENERATED_ASSETS.modernHero,
      note: 'نور استودیویی نرم و سایه‌های معماری، پس‌زمینه کرم روشن، گرید رنگ گرم و مدرن.',
    },
    lipstickEditorial: {
      src: GENERATED_ASSETS.velvetLipstick,
      note: 'کلوزآپ بافت مخملی رژلب با نور جهت‌دار گرم.',
    },
    skincareEditorial: {
      src: GENERATED_ASSETS.skincareSerum,
      note: 'نور آفتاب صبحگاهی روی سنگ تراورتن و موج آب.',
    },
    fragranceEditorial: {
      src: GENERATED_ASSETS.botanicalFragrance,
      note: 'شیشه کریستالی و زعفران روی پارچه کتان طبیعی.',
    },
  },
};
