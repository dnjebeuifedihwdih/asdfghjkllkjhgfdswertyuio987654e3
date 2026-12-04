import React from 'react';
import { Award, Heart, Package, ShoppingBag, Trash2 } from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { PRODUCTS } from '../core/catalog';
import { GENERATED_ASSETS } from '../core/media';
import { SeoManager } from '../core/components/SeoManager';
import { getEffectivePrice } from '../core/shopEngine';
import { useArkaStore } from '../core/store';
import type { SkinId } from '../core/types';
import { formatNumberFa, formatToman, navigateWithTransition, toFa } from '../core/utils';

interface WishlistAccountPageProps {
  skin: SkinId;
  mode: 'wishlist' | 'account';
}

export const WishlistAccountPage: React.FC<WishlistAccountPageProps> = ({ skin, mode }) => {
  const navigate = useNavigate();
  const wishlist = useArkaStore((s) => s.wishlist);
  const toggleWishlist = useArkaStore((s) => s.toggleWishlist);
  const addToCart = useArkaStore((s) => s.addToCart);
  const loyaltyPoints = useArkaStore((s) => s.loyaltyPoints);
  const orders = useArkaStore((s) => s.orders);
  const account = useArkaStore((s) => s.account);

  const wishedProducts = wishlist
    .map((id) => PRODUCTS.find((p) => p.id === id))
    .filter((p): p is NonNullable<typeof p> => Boolean(p));

  const panelClass =
    skin === 'glass'
      ? 'bg-white border border-[#0B1218]/[0.07] rounded-[32px] p-6 sm:p-8 shadow-[0_18px_45px_-20px_rgba(11,18,24,0.12)]'
      : skin === 'classic'
        ? 'bg-white border border-[#0D0B0C]/[0.08] rounded-[32px] p-6 sm:p-8 shadow-[0_18px_45px_-24px_rgba(13,11,12,0.14)]'
        : 'bg-white border border-black/[0.07] rounded-[32px] p-6 sm:p-8 shadow-[0_18px_45px_-20px_rgba(23,18,15,0.12)]';

  if (mode === 'wishlist') {
    return (
      <div className="max-w-[1440px] mx-auto px-4 lg:px-8 py-10 space-y-6">
        <SeoManager title="علاقه‌مندی‌ها | آرکا بیوتی" description="محصولات منتخب شما در آرکا بیوتی." />
        <div className="flex items-center justify-between">
          <div>
            <p className="text-xs opacity-65">فهرست علاقه‌مندی‌ها</p>
            <h1 className="text-3xl font-bold mt-1">علاقه‌مندی‌های من ({toFa(wishedProducts.length)})</h1>
          </div>
        </div>

        {wishedProducts.length === 0 ? (
          <div className={`${panelClass} text-center py-16 space-y-4`}>
            <Heart className="w-10 h-10 mx-auto opacity-40" />
            <p className="text-base font-bold">هنوز محصولی به لیست علاقه‌مندی‌ها اضافه نکرده‌اید</p>
            <button
              type="button"
              onClick={() => navigateWithTransition(() => navigate(`/${skin}/shop`))}
              className="h-10 px-6 rounded-full bg-[#17120F] text-white text-xs font-bold"
            >
              گشت‌وگذار در فروشگاه
            </button>
          </div>
        ) : (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            {wishedProducts.map((p) => (
              <div
                key={p.id}
                className={`${panelClass} flex flex-col justify-between gap-4`}
              >
                <div className="space-y-3">
                  <button
                    type="button"
                    onClick={() => navigateWithTransition(() => navigate(`/${skin}/product/${p.id}`))}
                    className="w-full aspect-square rounded-2xl bg-[#FAF4EC] overflow-hidden block"
                  >
                    <img
                      src={p.editorialImage || GENERATED_ASSETS.velvetLipstick}
                      alt={p.name}
                      referrerPolicy="no-referrer"
                      className="w-full h-full object-cover"
                    />
                  </button>
                  <p className="text-xs opacity-65">{p.brand}</p>
                  <h3 className="text-sm font-bold leading-snug">{p.name}</h3>
                  <p className="text-sm font-extrabold tabular-nums">{formatToman(getEffectivePrice(p))}</p>
                </div>
                <div className="flex gap-2">
                  <button
                    type="button"
                    onClick={() => addToCart(p.id)}
                    className="flex-1 h-9 rounded-xl bg-[#17120F] text-white text-xs font-bold flex items-center justify-center gap-1"
                  >
                    <ShoppingBag className="w-3.5 h-3.5" />
                    <span>افزودن</span>
                  </button>
                  <button
                    type="button"
                    onClick={() => toggleWishlist(p.id)}
                    aria-label="حذف"
                    className="w-9 h-9 rounded-xl border border-current/25 flex items-center justify-center hover:text-rose-600"
                  >
                    <Trash2 className="w-4 h-4" />
                  </button>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    );
  }

  return (
    <div className="max-w-[1280px] mx-auto px-4 lg:px-8 py-10 space-y-8">
      <SeoManager title="حساب کاربری و باشگاه مشتریان آرکا | آرکا بیوتی" description="امتیازات باشگاه آرکا، پروفایل پوستی و تاریخچه سفارش‌ها." />

      <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {/* Profile & Loyalty Widget */}
        <div className={`lg:col-span-5 space-y-5 ${panelClass}`}>
          <div>
            <p className="text-xs opacity-65">پروفایل زیبایی</p>
            <h1 className="text-2xl font-bold mt-0.5">{account.name}</h1>
            <p className="text-xs opacity-70 mt-1">
              {account.phone} · پوست {account.skinType} · آندرتون {account.undertone}
            </p>
          </div>

          <div className="p-5 rounded-2xl bg-[#17120F] text-white space-y-3">
            <div className="flex items-center justify-between">
              <span className="flex items-center gap-2 text-sm font-bold">
                <Award className="w-5 h-5 text-[#FFA478]" />
                <span>باشگاه مشتریان آرکا</span>
              </span>
              <span className="text-xs text-[#FFA478]">سطح طلایی</span>
            </div>
            <p className="text-2xl font-extrabold tabular-nums">{formatNumberFa(loyaltyPoints)} امتیاز</p>
            <div className="h-2 rounded-full bg-white/20 overflow-hidden">
              <div className="h-full bg-[#FFA478]" style={{ width: `${Math.min(100, (loyaltyPoints / 2000) * 100)}%` }} />
            </div>
            <p className="text-[11px] text-white/75">
              با هر خرید امتیاز بگیرید و از کدهای هدیه فصلی استفاده کنید.
            </p>
          </div>

          <div className="text-xs space-y-1.5 pt-2 border-t border-current/15">
            <p className="font-bold">نشانی پیش‌فرض:</p>
            <p className="opacity-80">{account.savedAddress.province}، {account.savedAddress.city} — {account.savedAddress.addressLine}</p>
          </div>
        </div>

        {/* Order History */}
        <div className={`lg:col-span-7 space-y-5 ${panelClass}`}>
          <div className="flex items-center gap-2">
            <Package className="w-5 h-5" />
            <h2 className="text-xl font-bold">تاریخچه سفارش‌ها ({toFa(orders.length)})</h2>
          </div>

          <div className="space-y-3">
            {orders.map((ord) => (
              <div key={ord.id} className="p-4 rounded-2xl bg-white/75 border border-current/15 space-y-2.5 text-xs">
                <div className="flex flex-wrap items-center justify-between gap-2 border-b border-current/10 pb-2">
                  <span className="font-bold tabular-nums">سفارش {ord.id}</span>
                  <span className="font-bold text-emerald-700">{ord.status}</span>
                </div>
                {ord.items.map((it, idx) => (
                  <div key={idx} className="flex justify-between opacity-85">
                    <span>{it.productName} ({it.shadeName}) × {toFa(it.qty)}</span>
                    <span className="tabular-nums">{formatToman(it.price * it.qty)}</span>
                  </div>
                ))}
                <div className="flex flex-wrap justify-between pt-2 border-t border-current/10 font-bold">
                  <span>کد رهگیری: {ord.trackingCode}</span>
                  <span className="tabular-nums">کل: {formatToman(ord.total)}</span>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
};
