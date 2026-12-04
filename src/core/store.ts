import { create } from 'zustand';
import { PRODUCTS, STORIES } from './catalog';
import { getEffectivePrice } from './shopEngine';
import type { CartItem, GiftOptions, OrderAddress, OrderRecord, SkinId } from './types';
import { DISCOUNT_CODES, FREE_SHIPPING_THRESHOLD } from './utils';

interface ArkaStoreState {
  activeSkin: SkinId;
  cart: CartItem[];
  wishlist: string[];
  compareIds: string[];
  recentlyViewed: string[];
  recentSearches: string[];
  discountCode: string | null;
  giftOptions: GiftOptions;
  loyaltyPoints: number;
  orders: OrderRecord[];
  account: {
    name: string;
    phone: string;
    email: string;
    skinType: string;
    undertone: string;
    savedAddress: OrderAddress;
  };
  activeStoryGroupIndex: number | null;
  isCartOpen: boolean;
  isSearchOpen: boolean;
  isCompareOpen: boolean;
  toastMessage: string | null;

  setActiveSkin: (skin: SkinId) => void;
  addToCart: (productId: string, shadeId?: string, size?: string, qty?: number, isSubscription?: boolean) => void;
  updateCartQty: (key: string, qty: number) => void;
  updateCartVariant: (key: string, shadeId: string, size: string) => void;
  removeFromCart: (key: string) => void;
  clearCart: () => void;
  toggleWishlist: (productId: string) => void;
  toggleCompare: (productId: string) => void;
  recordView: (productId: string) => void;
  recordSearch: (query: string) => void;
  applyDiscountCode: (code: string) => { ok: boolean; message: string };
  setGiftOptions: (patch: Partial<GiftOptions>) => void;
  placeOrder: (params: {
    address: OrderAddress;
    paymentMethod: 'پرداخت آنلاین' | 'پرداخت درب منزل';
    deliveryMethod: string;
    deliveryFee: number;
  }) => OrderRecord;
  openStoryGroup: (index: number) => void;
  closeStories: () => void;
  setCartOpen: (open: boolean) => void;
  setSearchOpen: (open: boolean) => void;
  setCompareOpen: (open: boolean) => void;
  showToast: (msg: string) => void;
}

const INITIAL_CART: CartItem[] = [
  {
    key: 'lip-velvet-01__sh-crimson__۳.۵ گرم',
    productId: 'lip-velvet-01',
    shadeId: 'sh-crimson',
    size: '۳.۵ گرم',
    qty: 1,
  },
  {
    key: 'skin-serum-01__sh-clear-serum__۳۰ میل',
    productId: 'skin-serum-01',
    shadeId: 'sh-clear-serum',
    size: '۳۰ میل',
    qty: 1,
  },
];

const INITIAL_ORDERS: OrderRecord[] = [
  {
    id: 'ARK-1403-8421',
    date: '۱۴۰۳/۰۸/۱۹',
    status: 'تحویل داده شده',
    items: [
      {
        productName: 'ادو پرفیوم «زعفران و رز کاشان»',
        shadeName: 'شیشه کریستالی ۵۰ میل',
        size: '۵۰ میل',
        qty: 1,
        price: 3_450_000,
      },
    ],
    total: 3_450_000,
    paymentMethod: 'پرداخت آنلاین',
    deliveryMethod: 'پیک اکسپرس آرکا (تهران)',
    trackingCode: 'TRK-994102',
  },
];

let toastTimer: ReturnType<typeof setTimeout> | null = null;

export const useArkaStore = create<ArkaStoreState>((set, get) => ({
  activeSkin: 'modern',
  cart: INITIAL_CART,
  wishlist: ['lip-velvet-01', 'frag-saffron-01', 'skin-serum-01'],
  compareIds: ['face-foundation-01', 'skin-serum-01'],
  recentlyViewed: ['lip-velvet-01', 'face-foundation-01', 'skin-serum-01', 'frag-saffron-01'],
  recentSearches: ['رژلب مخملی', 'سرم هیالورونیک', 'ضدآفتاب', 'زعفران و رز'],
  discountCode: null,
  giftOptions: {
    enabled: false,
    boxStyle: 'ivory_gold',
    ribbonColor: '#B8923F',
    waxInitial: 'آ',
    message: '',
  },
  loyaltyPoints: 1240,
  orders: INITIAL_ORDERS,
  account: {
    name: 'نازنین فرهادی',
    phone: '۰۹۱۲۳۴۵۶۷۸۹',
    email: 'nazanin@arka.beauty',
    skinType: 'مختلط',
    undertone: 'خنثی',
    savedAddress: {
      fullName: 'نازنین فرهادی',
      phone: '۰۹۱۲۳۴۵۶۷۸۹',
      province: 'تهران',
      city: 'تهران',
      addressLine: 'خیابان فرشته، نبش کوچه مریم، پلاک ۱۸، واحد ۴',
      postalCode: '۱۹۶۵۸۳۴۱۱۲',
    },
  },
  activeStoryGroupIndex: null,
  isCartOpen: false,
  isSearchOpen: false,
  isCompareOpen: false,
  toastMessage: null,

  setActiveSkin: (skin) => set({ activeSkin: skin }),

  addToCart: (productId, shadeId, size, qty = 1, isSubscription = false) => {
    const product = PRODUCTS.find((p) => p.id === productId);
    if (!product) return;
    const chosenShade = shadeId || product.shades[0]?.id || 'default';
    const chosenSize = size || product.defaultSize;
    const key = `${productId}__${chosenShade}__${chosenSize}`;

    set((state) => {
      const existing = state.cart.find((item) => item.key === key);
      const nextCart = existing
        ? state.cart.map((item) =>
            item.key === key
              ? { ...item, qty: item.qty + qty, isSubscription: isSubscription || item.isSubscription }
              : item,
          )
        : [...state.cart, { key, productId, shadeId: chosenShade, size: chosenSize, qty, isSubscription }];
      return { cart: nextCart };
    });
    get().showToast(`«${product.name}» به سبد خرید اضافه شد`);
  },

  updateCartQty: (key, qty) => {
    set((state) => ({
      cart:
        qty <= 0
          ? state.cart.filter((item) => item.key !== key)
          : state.cart.map((item) => (item.key === key ? { ...item, qty } : item)),
    }));
  },

  updateCartVariant: (key, shadeId, size) => {
    set((state) => ({
      cart: state.cart.map((item) =>
        item.key === key
          ? {
              ...item,
              shadeId,
              size,
              key: `${item.productId}__${shadeId}__${size}`,
            }
          : item,
      ),
    }));
  },

  removeFromCart: (key) => {
    set((state) => ({
      cart: state.cart.filter((item) => item.key !== key),
    }));
  },

  clearCart: () => set({ cart: [], discountCode: null }),

  toggleWishlist: (productId) => {
    const product = PRODUCTS.find((p) => p.id === productId);
    const exists = get().wishlist.includes(productId);
    set((state) => ({
      wishlist: exists
        ? state.wishlist.filter((id) => id !== productId)
        : [productId, ...state.wishlist],
    }));
    if (product) {
      get().showToast(
        exists ? `«${product.name}» از علاقه‌مندی‌ها حذف شد` : `«${product.name}» به علاقه‌مندی‌ها اضافه شد`,
      );
    }
  },

  toggleCompare: (productId) => {
    const exists = get().compareIds.includes(productId);
    if (!exists && get().compareIds.length >= 3) {
      get().showToast('حداکثر ۳ محصول را هم‌زمان می‌توانید مقایسه کنید');
      return;
    }
    set((state) => ({
      compareIds: exists
        ? state.compareIds.filter((id) => id !== productId)
        : [...state.compareIds, productId],
    }));
    get().showToast(exists ? 'از فهرست مقایسه حذف شد' : 'به فهرست مقایسه اضافه شد');
  },

  recordView: (productId) => {
    set((state) => ({
      recentlyViewed: [productId, ...state.recentlyViewed.filter((id) => id !== productId)].slice(0, 8),
    }));
  },

  recordSearch: (query) => {
    const clean = query.trim();
    if (!clean) return;
    set((state) => ({
      recentSearches: [clean, ...state.recentSearches.filter((q) => q !== clean)].slice(0, 6),
    }));
  },

  applyDiscountCode: (code) => {
    const normalized = code.trim().toUpperCase();
    if (!normalized) {
      set({ discountCode: null });
      return { ok: false, message: 'لطفاً کد تخفیف را وارد کنید.' };
    }
    const found = DISCOUNT_CODES[normalized];
    if (!found) {
      return { ok: false, message: 'کد تخفیف معتبر نیست. کد ARKA10 را امتحان کنید.' };
    }
    set({ discountCode: normalized });
    return { ok: true, message: `${found.label} با موفقیت اعمال شد.` };
  },

  setGiftOptions: (patch) =>
    set((state) => ({
      giftOptions: { ...state.giftOptions, ...patch },
    })),

  placeOrder: ({ address, paymentMethod, deliveryMethod, deliveryFee }) => {
    const state = get();
    const { subtotal, finalTotal } = computeCartTotals(state.cart, state.discountCode);
    const items = state.cart
      .map((item) => {
        const product = PRODUCTS.find((p) => p.id === item.productId);
        if (!product) return null;
        const shade = product.shades.find((s) => s.id === item.shadeId);
        return {
          productName: product.name,
          shadeName: shade?.name ?? 'استاندارد',
          size: item.size,
          qty: item.qty,
          price: getEffectivePrice(product),
        };
      })
      .filter((x): x is NonNullable<typeof x> => Boolean(x));

    const order: OrderRecord = {
      id: `ARK-1403-${Math.floor(1000 + Math.random() * 9000)}`,
      date: '۱۴۰۳/۰۹/۱۲',
      status: 'ثبت شده',
      items,
      total: finalTotal + deliveryFee,
      paymentMethod,
      deliveryMethod,
      trackingCode: `TRK-${Math.floor(100000 + Math.random() * 900000)}`,
    };

    const earnedPoints = Math.round(subtotal / 10_000);
    set({
      orders: [order, ...state.orders],
      cart: [],
      discountCode: null,
      loyaltyPoints: state.loyaltyPoints + earnedPoints,
      account: { ...state.account, savedAddress: address },
    });
    return order;
  },

  openStoryGroup: (index) => {
    if (index >= 0 && index < STORIES.length) {
      set({ activeStoryGroupIndex: index });
    }
  },
  closeStories: () => set({ activeStoryGroupIndex: null }),
  setCartOpen: (open) => set({ isCartOpen: open }),
  setSearchOpen: (open) => set({ isSearchOpen: open }),
  setCompareOpen: (open) => set({ isCompareOpen: open }),

  showToast: (msg) => {
    if (toastTimer) clearTimeout(toastTimer);
    set({ toastMessage: msg });
    toastTimer = setTimeout(() => {
      set({ toastMessage: null });
    }, 3200);
  },
}));

export function computeCartTotals(cart: CartItem[], discountCode: string | null) {
  let subtotal = 0;
  let itemCount = 0;
  for (const item of cart) {
    const product = PRODUCTS.find((p) => p.id === item.productId);
    if (!product) continue;
    const base = getEffectivePrice(product);
    const unitPrice = item.isSubscription ? Math.round(base * 0.9) : base;
    subtotal += unitPrice * item.qty;
    itemCount += item.qty;
  }

  const discountRate = discountCode ? DISCOUNT_CODES[discountCode]?.rate ?? 0 : 0;
  const discountAmount = Math.round(subtotal * discountRate);
  const finalTotal = Math.max(0, subtotal - discountAmount);
  const remainingForFreeShipping = Math.max(0, FREE_SHIPPING_THRESHOLD - finalTotal);
  const freeShippingProgress = Math.min(100, Math.round((finalTotal / FREE_SHIPPING_THRESHOLD) * 100));

  return {
    subtotal,
    itemCount,
    discountAmount,
    finalTotal,
    remainingForFreeShipping,
    freeShippingProgress,
    qualifiesFreeShipping: finalTotal >= FREE_SHIPPING_THRESHOLD,
  };
}
