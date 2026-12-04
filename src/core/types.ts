export type SkinId = 'modern' | 'classic' | 'glass';

export type CategoryId =
  | 'lips'
  | 'eyes'
  | 'face'
  | 'skincare'
  | 'fragrance'
  | 'nails'
  | 'tools'
  | 'sets';

export type Undertone = 'سرد' | 'خنثی' | 'گرم' | 'یونیورسال';
export type SkinType = 'خشک' | 'چرب' | 'مختلط' | 'حساس' | 'نرمال' | 'همه انواع پوست';
export type FinishType = 'مات مخملی' | 'درخشان' | 'طبیعی ساتین' | 'شفاف و مرطوب';
export type StockStatus = 'in_stock' | 'low_stock' | 'out_of_stock';
export type PackshotShape =
  | 'lipstick'
  | 'gloss'
  | 'balm'
  | 'mascara'
  | 'palette'
  | 'foundation'
  | 'compact'
  | 'serum'
  | 'cream_jar'
  | 'tube'
  | 'perfume'
  | 'nail_polish'
  | 'brush'
  | 'sponge'
  | 'gift_box';

export interface ProductShade {
  id: string;
  name: string;
  latinName: string;
  hex: string;
  secondaryHex?: string;
  undertone: Undertone;
  depth?: 'روشن' | 'روشن تا متوسط' | 'متوسط' | 'گندمی' | 'برنزه';
}

export interface ProductIngredient {
  inci: string;
  persianName: string;
  benefit: string;
  percentage?: string;
}

export interface ProductReview {
  id: string;
  author: string;
  skinType: SkinType;
  skinTone: string;
  rating: number;
  date: string;
  comment: string;
  hasPhoto?: boolean;
  shadeBought?: string;
}

export interface ScentNotes {
  top: string[];
  heart: string[];
  base: string[];
  family: 'گلی' | 'شرقی و کهربایی' | 'چوبی و ادویه‌ای' | 'مرکباتی و تازه';
}

export interface Product {
  id: string;
  slug: string;
  brand: string;
  brandLatin: string;
  name: string;
  latinName: string;
  category: CategoryId;
  subCategory: string;
  price: number;
  salePrice?: number;
  rating: number;
  reviewCount: number;
  shades: ProductShade[];
  sizes: string[];
  defaultSize: string;
  finish: FinishType;
  coverage?: 'سبک' | 'متوسط' | 'کامل';
  skinTypes: SkinType[];
  keyBenefits: string[];
  shortDescription: string;
  description: string;
  ingredients: ProductIngredient[];
  howToUse: string[];
  batchNote: string;
  stockStatus: StockStatus;
  tags: ('وگان' | 'بدون تست حیوانی' | 'بدون پارابن' | 'فرمول سبک')[];
  badge?: 'جدید' | 'پرفروش' | 'محدود';
  pairingIds: string[];
  reviews: ProductReview[];
  packshot: PackshotShape;
  editorialImage?: string;
  accentColor: string;
  scentNotes?: ScentNotes;
  isNew?: boolean;
  isBestSeller?: boolean;
  tryOnRegion?: 'lips' | 'cheeks' | 'eyeshadow';
}

export interface CategoryMeta {
  id: CategoryId;
  title: string;
  latinTitle: string;
  subtitle: string;
  accent: string;
}

export interface StorySlide {
  id: string;
  title: string;
  caption: string;
  type: 'tutorial' | 'new_arrival' | 'behind_scenes' | 'offer';
  typeLabel: string;
  durationMs: number;
  backgroundStyle: string;
  image?: string;
  productId: string;
  shadeId?: string;
}

export interface StoryGroup {
  id: string;
  title: string;
  subtitle: string;
  ringColor: string;
  coverImage?: string;
  coverColor: string;
  slides: StorySlide[];
}

export interface JournalArticle {
  id: string;
  slug: string;
  title: string;
  category: string;
  readMinutes: number;
  date: string;
  author: string;
  excerpt: string;
  content: string[];
  image: string;
  featuredProductIds: string[];
}

export interface UGCPost {
  id: string;
  handle: string;
  authorName: string;
  skinType: SkinType;
  skinTone: string;
  caption: string;
  image: string;
  accentTone: string;
  productIds: string[];
  shadeName: string;
}

export interface CartItem {
  key: string;
  productId: string;
  shadeId: string;
  size: string;
  qty: number;
  isSubscription?: boolean;
}

export interface GiftOptions {
  enabled: boolean;
  boxStyle: 'ivory_gold' | 'pop_coral' | 'frosted_aqua';
  ribbonColor: string;
  waxInitial: string;
  message: string;
}

export interface OrderAddress {
  fullName: string;
  phone: string;
  province: string;
  city: string;
  addressLine: string;
  postalCode: string;
}

export interface OrderRecord {
  id: string;
  date: string;
  status: 'ثبت شده' | 'در حال بسته‌بندی' | 'تحویل به پیک' | 'تحویل داده شده';
  items: { productName: string; shadeName: string; size: string; qty: number; price: number }[];
  total: number;
  paymentMethod: 'پرداخت آنلاین' | 'پرداخت درب منزل';
  deliveryMethod: string;
  trackingCode: string;
}

export interface ShadeQuizInput {
  undertone: Undertone;
  depth: 'روشن' | 'روشن تا متوسط' | 'متوسط' | 'گندمی' | 'برنزه';
  skinType: SkinType;
  finish: FinishType;
  coverage: 'سبک' | 'متوسط' | 'کامل';
}

export type SkinConcern = 'کم‌آبی' | 'کدری و تیرگی' | 'چربی و منافذ' | 'حساسیت و قرمزی';

export interface RoutineStep {
  stepNumber: number;
  period: 'صبح' | 'شب' | 'صبح و شب';
  role: string;
  instruction: string;
  product: Product;
}
