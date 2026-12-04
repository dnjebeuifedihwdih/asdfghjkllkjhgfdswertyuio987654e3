import { PRODUCTS } from './catalog';
import type {
  CategoryId,
  Product,
  ProductShade,
  RoutineStep,
  ScentNotes,
  ShadeQuizInput,
  SkinConcern,
  SkinType,
  Undertone,
} from './types';

export interface ProductFilterOptions {
  category?: CategoryId | 'all';
  brand?: string | 'all';
  skinType?: SkinType | 'all';
  undertone?: Undertone | 'all';
  tag?: string | 'all';
  inStockOnly?: boolean;
  maxPrice?: number;
  query?: string;
  sortBy?: 'popular' | 'newest' | 'price_asc' | 'price_desc' | 'rating';
  scentFamily?: ScentNotes['family'] | 'all';
}

export function getEffectivePrice(product: Product): number {
  return product.salePrice ?? product.price;
}

export function filterAndSortProducts(options: ProductFilterOptions): Product[] {
  let list = [...PRODUCTS];

  if (options.category && options.category !== 'all') {
    list = list.filter((p) => p.category === options.category);
  }
  if (options.brand && options.brand !== 'all') {
    list = list.filter((p) => p.brand === options.brand);
  }
  if (options.skinType && options.skinType !== 'all') {
    const targetSkinType = options.skinType;
    list = list.filter(
      (p) => p.skinTypes.includes(targetSkinType) || p.skinTypes.includes('همه انواع پوست'),
    );
  }
  if (options.undertone && options.undertone !== 'all') {
    list = list.filter((p) =>
      p.shades.some((s) => s.undertone === options.undertone || s.undertone === 'یونیورسال'),
    );
  }
  if (options.tag && options.tag !== 'all') {
    list = list.filter((p) => p.tags.includes(options.tag as Product['tags'][number]));
  }
  if (options.inStockOnly) {
    list = list.filter((p) => p.stockStatus !== 'out_of_stock');
  }
  if (options.maxPrice && options.maxPrice > 0) {
    list = list.filter((p) => getEffectivePrice(p) <= options.maxPrice!);
  }
  if (options.scentFamily && options.scentFamily !== 'all') {
    list = list.filter((p) => p.scentNotes?.family === options.scentFamily);
  }
  if (options.query && options.query.trim().length > 0) {
    const q = options.query.trim().toLowerCase();
    list = list.filter(
      (p) =>
        p.name.toLowerCase().includes(q) ||
        p.latinName.toLowerCase().includes(q) ||
        p.brand.toLowerCase().includes(q) ||
        p.subCategory.toLowerCase().includes(q) ||
        p.shortDescription.toLowerCase().includes(q) ||
        p.ingredients.some((i) => i.persianName.toLowerCase().includes(q)),
    );
  }

  switch (options.sortBy) {
    case 'newest':
      list.sort((a, b) => (b.isNew ? 1 : 0) - (a.isNew ? 1 : 0));
      break;
    case 'price_asc':
      list.sort((a, b) => getEffectivePrice(a) - getEffectivePrice(b));
      break;
    case 'price_desc':
      list.sort((a, b) => getEffectivePrice(b) - getEffectivePrice(a));
      break;
    case 'rating':
      list.sort((a, b) => b.rating - a.rating);
      break;
    case 'popular':
    default:
      list.sort((a, b) => b.reviewCount - a.reviewCount);
      break;
  }

  return list;
}

export function getProductById(id: string): Product | undefined {
  return PRODUCTS.find((p) => p.id === id);
}

export interface ShadeRecommendation {
  product: Product;
  shade: ProductShade;
  matchPercent: number;
  reason: string;
}

export function matchShadesFromQuiz(input: ShadeQuizInput): ShadeRecommendation[] {
  const foundation = getProductById('face-foundation-01')!;
  const concealer = getProductById('face-concealer-02')!;
  const blush = getProductById('face-blush-03')!;
  const lipstick = getProductById('lip-velvet-01')!;

  const pickBestShade = (product: Product): ProductShade => {
    const byDepthAndTone = product.shades.find(
      (s) => s.depth === input.depth && s.undertone === input.undertone,
    );
    if (byDepthAndTone) return byDepthAndTone;
    const byDepth = product.shades.find((s) => s.depth === input.depth);
    if (byDepth) return byDepth;
    const byTone = product.shades.find((s) => s.undertone === input.undertone);
    return byTone ?? product.shades[0];
  };

  const results: ShadeRecommendation[] = [
    {
      product: foundation,
      shade: pickBestShade(foundation),
      matchPercent: 98,
      reason: `هماهنگ با ته‌رنگ ${input.undertone}، عمق ${input.depth} و فینیش ${input.finish}`,
    },
    {
      product: concealer,
      shade: pickBestShade(concealer),
      matchPercent: 95,
      reason: `نسبت به کرم‌پودر شما یک درجه روشن‌تر برای شادابی زیر چشم`,
    },
    {
      product: blush,
      shade: pickBestShade(blush),
      matchPercent: 93,
      reason: `شاداب‌کننده طبیعی گونه متناسب با آندرتون ${input.undertone}`,
    },
    {
      product: lipstick,
      shade: pickBestShade(lipstick),
      matchPercent: 91,
      reason: `مکمل هارمونیک لب برای استایل ${input.finish}`,
    },
  ];

  return results;
}

export function buildRoutineByConcerns(concerns: SkinConcern[]): RoutineStep[] {
  const cleanser = getProductById('skin-cleanser-04')!;
  const serum = getProductById('skin-serum-01')!;
  const cream = getProductById('skin-cream-02')!;
  const sunscreen = getProductById('skin-sunscreen-03')!;
  const mask = getProductById('skin-mask-05')!;

  const steps: RoutineStep[] = [
    {
      stepNumber: 1,
      period: 'صبح و شب',
      role: 'پاک‌کننده ملایم',
      instruction: concerns.includes('حساسیت و قرمزی')
        ? 'شستشوی آرام ۳۰ ثانیه‌ای با آب ولرم و فرمول pH ۵.۵ بدون کشیدگی.'
        : 'پاک‌سازی آلودگی و چربی اضافه بدون آسیب به سد طبیعی پوست.',
      product: cleanser,
    },
    {
      stepNumber: 2,
      period: 'صبح و شب',
      role: 'سرم هدفمند',
      instruction: concerns.includes('کم‌آبی')
        ? '۳ قطره سرم هیالورونیک روی پوست نمدار برای جذب دوچندان رطوبت.'
        : 'افزایش انعطاف و آماده‌سازی پوست برای جذب مرطوب‌کننده.',
      product: serum,
    },
    {
      stepNumber: 3,
      period: 'صبح و شب',
      role: 'مرطوب‌کننده قفل رطوبت',
      instruction: concerns.includes('چربی و منافذ')
        ? 'لایه‌ای سبک در نواحی خشک‌تر صورت برای تعادل بدون برق اضافه.'
        : 'کرم سرامید و جو دوسر برای نرمی و آرامش سد دفاعی پوست.',
      product: cream,
    },
    {
      stepNumber: 4,
      period: 'صبح',
      role: 'ضدآفتاب روزانه',
      instruction: 'دو بند انگشت فلوئید نامرئی SPF50 پیش از خروج از منزل.',
      product: sunscreen,
    },
  ];

  if (concerns.includes('کدری و تیرگی') || concerns.includes('کم‌آبی')) {
    steps.push({
      stepNumber: 5,
      period: 'شب',
      role: 'ماسک درخشش شبانه',
      instruction: '۲ تا ۳ شب در هفته پس از سرم برای طراوت صبحگاهی با نیاسینامید ۵٪.',
      product: mask,
    });
  }

  return steps;
}
