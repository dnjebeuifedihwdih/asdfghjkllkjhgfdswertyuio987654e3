const PERSIAN_DIGITS = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

export function toFa(value: number | string): string {
  return String(value).replace(/\d/g, (digit) => PERSIAN_DIGITS[Number(digit)] ?? digit);
}

export function formatNumberFa(amount: number): string {
  const rounded = Math.round(amount);
  const formatted = rounded.toLocaleString('en-US');
  return toFa(formatted).replace(/,/g, '٬');
}

export function formatToman(amount: number): string {
  return `${formatNumberFa(amount)} تومان`;
}

export function navigateWithTransition(callback: () => void): void {
  const doc = document as Document & {
    startViewTransition?: (cb: () => void) => { finished: Promise<void> };
  };
  const prefersReduced =
    typeof window !== 'undefined' &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (!prefersReduced && typeof doc.startViewTransition === 'function') {
    doc.startViewTransition(() => {
      callback();
    });
  } else {
    callback();
  }
}

export const FREE_SHIPPING_THRESHOLD = 2_500_000;

export const DISCOUNT_CODES: Record<string, { rate: number; label: string }> = {
  ARKA10: { rate: 0.1, label: '۱۰٪ تخفیف ویژه آرکا' },
  ARKA15: { rate: 0.15, label: '۱۵٪ تخفیف باشگاه مشتریان' },
};

export const PROVINCES_CITIES: Record<string, string[]> = {
  تهران: ['تهران', 'شمیرانات', 'شهریار', 'ری', 'پردیس', 'لواسان'],
  البرز: ['کرج', 'فردیس', 'مهرشهر', 'هشتگرد'],
  اصفهان: ['اصفهان', 'کاشان', 'نجف‌آباد', 'شاهین‌شهر'],
  فارس: ['شیراز', 'مرودشت', 'جهرم', 'فسا'],
  'خراسان رضوی': ['مشهد', 'نیشابور', 'سبزوار', 'طرقبه'],
  گیلان: ['رشت', 'بندر انزلی', 'لاهیجان', 'ماسوله'],
  مازندران: ['ساری', 'بابل', 'آمل', 'رامسر', 'نوشهر'],
  'آذربایجان شرقی': ['تبریز', 'مراغه', 'مرند'],
};

export function getEstimatedDeliveryRange(): string {
  return 'ارسال اکسپرس ۱ تا ۲ روز کاری (تهران همان روز)';
}
