import React, { useState } from 'react';
import { ArrowLeft, Gift, Minus, Plus, ShoppingBag, Tag, Trash2, X } from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { PRODUCTS } from '../../core/catalog';
import { GENERATED_ASSETS } from '../../core/media';
import { getEffectivePrice } from '../../core/shopEngine';
import { computeCartTotals, useArkaStore } from '../../core/store';
import { formatToman, getEstimatedDeliveryRange, navigateWithTransition, toFa } from '../../core/utils';

export const ModernCartDrawer: React.FC = () => {
  const isOpen = useArkaStore((s) => s.isCartOpen);
  const setCartOpen = useArkaStore((s) => s.setCartOpen);
  const cart = useArkaStore((s) => s.cart);
  const discountCode = useArkaStore((s) => s.discountCode);
  const giftOptions = useArkaStore((s) => s.giftOptions);
  const updateCartQty = useArkaStore((s) => s.updateCartQty);
  const updateCartVariant = useArkaStore((s) => s.updateCartVariant);
  const removeFromCart = useArkaStore((s) => s.removeFromCart);
  const applyDiscountCode = useArkaStore((s) => s.applyDiscountCode);
  const setGiftOptions = useArkaStore((s) => s.setGiftOptions);
  const addToCart = useArkaStore((s) => s.addToCart);

  const [codeInput, setCodeInput] = useState(discountCode ?? '');
  const [codeFeedback, setCodeFeedback] = useState<{ ok: boolean; message: string } | null>(null);
  const navigate = useNavigate();

  if (!isOpen) return null;

  const totals = computeCartTotals(cart, discountCode);
  const upsells = PRODUCTS.filter((p) => !cart.some((c) => c.productId === p.id)).slice(0, 3);

  return (
    <div className="fixed inset-0 z-[90] flex justify-end bg-[#17120F]/40 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="سبد خرید">
      <div className="fixed inset-0" onClick={() => setCartOpen(false)} />
      <aside className="relative z-10 w-full max-w-md bg-[#FBF8F4] text-[#17120F] border-r border-black/10 h-full flex flex-col shadow-2xl">
        {/* Header */}
        <div className="px-6 py-5 border-b border-black/[0.08] flex items-center justify-between bg-white">
          <div className="flex items-center gap-2.5">
            <ShoppingBag className="w-5 h-5 text-[#C82854]" />
            <h2 className="text-lg font-bold tracking-tight">سبد خرید ({toFa(totals.itemCount)})</h2>
          </div>
          <button
            type="button"
            onClick={() => setCartOpen(false)}
            aria-label="بستن سبد"
            className="w-9 h-9 rounded-full bg-[#F5EFE8] hover:bg-[#17120F] hover:text-white flex items-center justify-center transition-colors"
          >
            <X className="w-4 h-4" />
          </button>
        </div>

        {/* Sleek Pigment Progress Bar */}
        <div className="px-6 py-3.5 bg-white/80 border-b border-black/[0.06] space-y-2">
          <div className="flex items-center justify-between text-xs font-medium">
            <span>
              {totals.qualifiesFreeShipping
                ? 'ارسال اکسپرس شما رایگان شد'
                : `${formatToman(totals.remainingForFreeShipping)} تا ارسال رایگان`}
            </span>
            <span className="tabular-nums font-bold text-[#C82854]">{toFa(totals.freeShippingProgress)}٪</span>
          </div>
          <div className="h-2 rounded-full bg-[#EFE8DF] overflow-hidden">
            <div
              className="h-full rounded-full bg-gradient-to-l from-[#C82854] to-[#E87358] transition-all duration-300"
              style={{ width: `${Math.max(4, totals.freeShippingProgress)}%` }}
            />
          </div>
        </div>

        {/* Cart Body */}
        <div className="flex-1 overflow-y-auto p-5 space-y-4">
          {cart.length === 0 ? (
            <div className="py-14 text-center space-y-4 bg-white border border-black/[0.07] rounded-3xl p-6">
              <div className="w-20 h-20 mx-auto rounded-2xl overflow-hidden">
                <img
                  src={GENERATED_ASSETS.luxuryGiftSet}
                  alt="سبد خرید آرکا"
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover"
                />
              </div>
              <h3 className="text-base font-bold">سبد خرید شما هنوز خالی است</h3>
              <p className="text-xs text-[#17120F]/65 leading-relaxed">
                از پرفروش‌ترین سرم‌ها و رژلب‌های مخملی دیدن کنید یا رنگ پوست خود را پیدا کنید.
              </p>
              <button
                type="button"
                onClick={() => {
                  setCartOpen(false);
                  navigateWithTransition(() => navigate('/modern/shop'));
                }}
                className="h-10 px-6 rounded-full bg-[#17120F] text-white text-xs font-semibold"
              >
                مشاهده فروشگاه
              </button>
            </div>
          ) : (
            <>
              {cart.map((item) => {
                const product = PRODUCTS.find((p) => p.id === item.productId);
                if (!product) return null;
                const shade = product.shades.find((s) => s.id === item.shadeId) ?? product.shades[0];
                const unitPrice = item.isSubscription
                  ? Math.round(getEffectivePrice(product) * 0.9)
                  : getEffectivePrice(product);

                return (
                  <div
                    key={item.key}
                    className="bg-white border border-black/[0.07] rounded-2xl p-3.5 flex gap-3.5"
                  >
                    <div className="w-20 h-20 rounded-xl bg-[#F7F3EE] overflow-hidden shrink-0">
                      <img
                        src={product.editorialImage || GENERATED_ASSETS.velvetLipstick}
                        alt={product.name}
                        referrerPolicy="no-referrer"
                        className="w-full h-full object-cover"
                      />
                    </div>
                    <div className="flex-1 min-w-0 space-y-2">
                      <div className="flex items-start justify-between gap-2">
                        <h4 className="text-sm font-bold leading-snug truncate">{product.name}</h4>
                        <button
                          type="button"
                          onClick={() => removeFromCart(item.key)}
                          aria-label="حذف کالا"
                          className="text-[#17120F]/45 hover:text-rose-600 p-1"
                        >
                          <Trash2 className="w-4 h-4" />
                        </button>
                      </div>

                      <div className="flex flex-wrap gap-1.5">
                        {product.shades.length > 1 && (
                          <select
                            aria-label="تغییر رنگ"
                            value={item.shadeId}
                            onChange={(e) => updateCartVariant(item.key, e.target.value, item.size)}
                            className="text-[11px] border border-black/15 rounded-lg px-2 py-1 bg-[#FBF8F4]"
                          >
                            {product.shades.map((s) => (
                              <option key={s.id} value={s.id}>
                                {s.name}
                              </option>
                            ))}
                          </select>
                        )}
                        {product.sizes.length > 1 && (
                          <select
                            aria-label="تغییر حجم"
                            value={item.size}
                            onChange={(e) => updateCartVariant(item.key, item.shadeId, e.target.value)}
                            className="text-[11px] border border-black/15 rounded-lg px-2 py-1 bg-[#FBF8F4]"
                          >
                            {product.sizes.map((sz) => (
                              <option key={sz} value={sz}>
                                {sz}
                              </option>
                            ))}
                          </select>
                        )}
                      </div>

                      <div className="flex items-center justify-between pt-1">
                        <div className="inline-flex items-center border border-black/15 rounded-full bg-[#FBF8F4]">
                          <button
                            type="button"
                            onClick={() => updateCartQty(item.key, item.qty - 1)}
                            aria-label="کاهش تعداد"
                            className="w-7 h-7 flex items-center justify-center hover:bg-black/5 rounded-full"
                          >
                            <Minus className="w-3 h-3" />
                          </button>
                          <span className="px-2.5 text-xs font-bold tabular-nums">{toFa(item.qty)}</span>
                          <button
                            type="button"
                            onClick={() => updateCartQty(item.key, item.qty + 1)}
                            aria-label="افزایش تعداد"
                            className="w-7 h-7 flex items-center justify-center hover:bg-black/5 rounded-full"
                          >
                            <Plus className="w-3 h-3" />
                          </button>
                        </div>

                        <span className="text-sm font-bold tabular-nums">
                          {formatToman(unitPrice * item.qty)}
                        </span>
                      </div>
                    </div>
                  </div>
                );
              })}

              {/* Gift option */}
              <div className="bg-white border border-black/[0.07] rounded-2xl p-3.5 space-y-2.5">
                <label className="flex items-center justify-between cursor-pointer">
                  <span className="flex items-center gap-2 text-xs font-semibold">
                    <Gift className="w-4 h-4 text-[#C82854]" />
                    <span>بسته‌بندی هدیه با کارت یادداشت (رایگان)</span>
                  </span>
                  <input
                    type="checkbox"
                    checked={giftOptions.enabled}
                    onChange={(e) => setGiftOptions({ enabled: e.target.checked })}
                    className="w-4 h-4 accent-[#17120F]"
                  />
                </label>
                {giftOptions.enabled && (
                  <textarea
                    rows={2}
                    value={giftOptions.message}
                    onChange={(e) => setGiftOptions({ message: e.target.value })}
                    placeholder="متن کارت هدیه را بنویسید..."
                    className="w-full text-xs border border-black/15 rounded-xl p-2.5 bg-[#FBF8F4]"
                  />
                )}
              </div>

              {/* Discount code */}
              <div className="space-y-1.5">
                <div className="flex gap-2">
                  <div className="relative flex-1">
                    <Tag className="w-4 h-4 absolute right-3 top-1/2 -translate-y-1/2 opacity-45" />
                    <input
                      type="text"
                      value={codeInput}
                      onChange={(e) => setCodeInput(e.target.value)}
                      placeholder="کد تخفیف (مثلاً ARKA10)"
                      className="w-full h-10 pr-9 pl-3 rounded-xl border border-black/15 bg-white text-xs"
                    />
                  </div>
                  <button
                    type="button"
                    onClick={() => setCodeFeedback(applyDiscountCode(codeInput))}
                    className="h-10 px-4 rounded-xl bg-[#17120F] text-white text-xs font-semibold whitespace-nowrap"
                  >
                    اعمال
                  </button>
                </div>
                {codeFeedback && (
                  <p className={`text-[11px] font-medium ${codeFeedback.ok ? 'text-emerald-700' : 'text-rose-600'}`}>
                    {codeFeedback.message}
                  </p>
                )}
              </div>

              {/* Upsell */}
              <div className="pt-2 space-y-2.5">
                <p className="text-xs font-bold opacity-75">معمولاً با این‌ها می‌خرند:</p>
                <div className="space-y-2">
                  {upsells.map((u) => (
                    <div key={u.id} className="flex items-center gap-2.5 bg-white border border-black/[0.07] rounded-xl p-2.5">
                      <div className="w-11 h-11 rounded-lg bg-[#F7F3EE] shrink-0 overflow-hidden">
                        <img
                          src={u.editorialImage || GENERATED_ASSETS.skincareSerum}
                          alt={u.name}
                          referrerPolicy="no-referrer"
                          className="w-full h-full object-cover"
                        />
                      </div>
                      <div className="flex-1 min-w-0">
                        <p className="text-xs font-bold truncate">{u.name}</p>
                        <p className="text-[11px] tabular-nums opacity-65">{formatToman(getEffectivePrice(u))}</p>
                      </div>
                      <button
                        type="button"
                        onClick={() => addToCart(u.id)}
                        className="h-8 px-3 rounded-full bg-[#F5EFE8] hover:bg-[#17120F] hover:text-white text-[11px] font-semibold transition-colors"
                      >
                        + افزودن
                      </button>
                    </div>
                  ))}
                </div>
              </div>
            </>
          )}
        </div>

        {/* Footer */}
        {cart.length > 0 && (
          <div className="p-5 bg-white border-t border-black/[0.08] space-y-3">
            <div className="space-y-1 text-xs">
              <div className="flex justify-between opacity-70">
                <span>جمع کل کالاها</span>
                <span className="tabular-nums">{formatToman(totals.subtotal)}</span>
              </div>
              {totals.discountAmount > 0 && (
                <div className="flex justify-between text-emerald-700 font-semibold">
                  <span>تخفیف ({discountCode})</span>
                  <span className="tabular-nums">- {formatToman(totals.discountAmount)}</span>
                </div>
              )}
              <div className="flex justify-between text-base font-bold pt-1 border-t border-black/[0.07]">
                <span>قابل پرداخت</span>
                <span className="tabular-nums">{formatToman(totals.finalTotal)}</span>
              </div>
              <p className="text-[11px] opacity-60">{getEstimatedDeliveryRange()}</p>
            </div>

            <button
              type="button"
              onClick={() => {
                setCartOpen(false);
                navigateWithTransition(() => navigate('/modern/checkout'));
              }}
              className="w-full h-12 rounded-full bg-[#17120F] hover:bg-[#C82854] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2"
            >
              <span>ادامه و ثبت سفارش</span>
              <ArrowLeft className="w-4 h-4" />
            </button>
          </div>
        )}
      </aside>
    </div>
  );
};
