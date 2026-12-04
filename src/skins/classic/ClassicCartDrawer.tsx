import React, { useState } from 'react';
import { ArrowLeft, Minus, Plus, ShoppingBag, Trash2, X } from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { PRODUCTS } from '../../core/catalog';
import { GENERATED_ASSETS } from '../../core/media';
import { getEffectivePrice } from '../../core/shopEngine';
import { computeCartTotals, useArkaStore } from '../../core/store';
import { formatToman, navigateWithTransition, toFa } from '../../core/utils';

export const ClassicCartDrawer: React.FC = () => {
  const isOpen = useArkaStore((s) => s.isCartOpen);
  const setCartOpen = useArkaStore((s) => s.setCartOpen);
  const cart = useArkaStore((s) => s.cart);
  const discountCode = useArkaStore((s) => s.discountCode);
  const giftOptions = useArkaStore((s) => s.giftOptions);
  const updateCartQty = useArkaStore((s) => s.updateCartQty);
  const removeFromCart = useArkaStore((s) => s.removeFromCart);
  const applyDiscountCode = useArkaStore((s) => s.applyDiscountCode);
  const setGiftOptions = useArkaStore((s) => s.setGiftOptions);

  const [codeInput, setCodeInput] = useState(discountCode ?? '');
  const [codeMsg, setCodeMsg] = useState<string | null>(null);
  const navigate = useNavigate();

  if (!isOpen) return null;
  const totals = computeCartTotals(cart, discountCode);

  return (
    <div
      className="fixed inset-0 z-[90] flex justify-end bg-black/45 backdrop-blur-xs"
      role="dialog"
      aria-modal="true"
      aria-label="سبد خرید"
    >
      <div className="fixed inset-0" onClick={() => setCartOpen(false)} />
      <aside className="relative z-10 w-full max-w-md bg-white text-[#111113] h-full flex flex-col shadow-2xl">
        <div className="px-6 py-4 flex items-center justify-between border-b border-black/[0.08]">
          <div className="flex items-center gap-2.5">
            <ShoppingBag className="w-5 h-5 text-[#E12D67]" />
            <h2 className="text-base font-extrabold">سبد خرید شما ({toFa(totals.itemCount)})</h2>
          </div>
          <button
            type="button"
            onClick={() => setCartOpen(false)}
            aria-label="بستن"
            className="w-9 h-9 rounded-full bg-[#F4F4F6] hover:bg-black/10 flex items-center justify-center transition-colors"
          >
            <X className="w-4 h-4" />
          </button>
        </div>

        <div className="px-6 py-3 bg-[#FFF4F7] border-b border-[#E12D67]/15 space-y-1.5">
          <div className="flex justify-between text-xs">
            <span>
              {totals.qualifiesFreeShipping
                ? 'ارسال رایگان فعال شد!'
                : `${formatToman(totals.remainingForFreeShipping)} تا ارسال رایگان`}
            </span>
            <span className="tabular-nums text-[#E12D67] font-bold">{toFa(totals.freeShippingProgress)}٪</span>
          </div>
          <div className="h-1.5 rounded-full bg-white overflow-hidden">
            <div
              className="h-full bg-[#E12D67] transition-all duration-300"
              style={{ width: `${totals.freeShippingProgress}%` }}
            />
          </div>
        </div>

        <div className="flex-1 overflow-y-auto p-5 space-y-3">
          {cart.length === 0 ? (
            <div className="py-14 text-center space-y-4 rounded-2xl bg-[#FAFAFB] p-6">
              <ShoppingBag className="w-10 h-10 mx-auto text-[#E12D67]/50" />
              <p className="text-sm font-bold">سبد خرید شما خالی است</p>
              <button
                type="button"
                onClick={() => {
                  setCartOpen(false);
                  navigateWithTransition(() => navigate('/classic/shop'));
                }}
                className="h-10 px-6 rounded-full bg-[#111113] text-white text-xs font-bold"
              >
                مشاهده محصولات
              </button>
            </div>
          ) : (
            <>
              {cart.map((item) => {
                const product = PRODUCTS.find((p) => p.id === item.productId);
                if (!product) return null;
                const shade = product.shades.find((s) => s.id === item.shadeId) ?? product.shades[0];
                const unitPrice = getEffectivePrice(product);
                return (
                  <div
                    key={item.key}
                    className="bg-[#FAFAFB] rounded-2xl border border-black/[0.06] p-3 flex gap-3"
                  >
                    <div className="w-16 h-16 rounded-xl bg-white overflow-hidden shrink-0">
                      <img
                        src={product.editorialImage || GENERATED_ASSETS.velvetLipstick}
                        alt={product.name}
                        referrerPolicy="no-referrer"
                        className="w-full h-full object-cover"
                      />
                    </div>
                    <div className="flex-1 min-w-0 space-y-1">
                      <div className="flex justify-between gap-2">
                        <h4 className="text-xs font-bold truncate">{product.name}</h4>
                        <button
                          type="button"
                          onClick={() => removeFromCart(item.key)}
                          aria-label="حذف"
                          className="opacity-45 hover:opacity-100 hover:text-[#E12D67]"
                        >
                          <Trash2 className="w-3.5 h-3.5" />
                        </button>
                      </div>
                      <p className="text-[11px] opacity-60">{shade?.name} · {item.size}</p>
                      <div className="flex items-center justify-between pt-1">
                        <div className="inline-flex items-center rounded-full bg-white border border-black/10">
                          <button type="button" onClick={() => updateCartQty(item.key, item.qty - 1)} className="w-7 h-7 flex items-center justify-center"><Minus className="w-3 h-3" /></button>
                          <span className="px-2 text-xs tabular-nums">{toFa(item.qty)}</span>
                          <button type="button" onClick={() => updateCartQty(item.key, item.qty + 1)} className="w-7 h-7 flex items-center justify-center"><Plus className="w-3 h-3" /></button>
                        </div>
                        <span className="text-xs font-extrabold tabular-nums">{formatToman(unitPrice * item.qty)}</span>
                      </div>
                    </div>
                  </div>
                );
              })}

              <div className="bg-[#FAFAFB] rounded-2xl border border-black/[0.06] p-3.5 space-y-2">
                <label className="flex items-center justify-between text-xs font-semibold cursor-pointer">
                  <span>بسته‌بندی هدیه رایگان آرکا</span>
                  <input
                    type="checkbox"
                    checked={giftOptions.enabled}
                    onChange={(e) => setGiftOptions({ enabled: e.target.checked })}
                    className="accent-[#E12D67]"
                  />
                </label>
                {giftOptions.enabled && (
                  <input
                    type="text"
                    value={giftOptions.message}
                    onChange={(e) => setGiftOptions({ message: e.target.value })}
                    placeholder="متن کارت تبریک..."
                    className="w-full h-9 px-3 rounded-xl bg-white border border-black/10 text-xs"
                  />
                )}
              </div>

              <div className="flex gap-2">
                <input
                  type="text"
                  value={codeInput}
                  onChange={(e) => setCodeInput(e.target.value)}
                  placeholder="کد تخفیف (ARKA10)"
                  className="flex-1 h-10 px-3.5 rounded-full bg-[#F4F4F6] text-xs"
                />
                <button
                  type="button"
                  onClick={() => setCodeMsg(applyDiscountCode(codeInput).message)}
                  className="h-10 px-4 rounded-full bg-[#111113] text-white text-xs font-bold"
                >
                  اعمال
                </button>
              </div>
              {codeMsg && <p className="text-[11px] font-semibold text-[#E12D67]">{codeMsg}</p>}
            </>
          )}
        </div>

        {cart.length > 0 && (
          <div className="p-5 bg-white border-t border-black/[0.08] space-y-3">
            <div className="flex justify-between text-sm font-extrabold">
              <span>مبلغ قابل پرداخت</span>
              <span className="tabular-nums">{formatToman(totals.finalTotal)}</span>
            </div>
            <button
              type="button"
              onClick={() => {
                setCartOpen(false);
                navigateWithTransition(() => navigate('/classic/checkout'));
              }}
              className="w-full h-11 rounded-full bg-[#111113] hover:bg-[#E12D67] text-white text-sm font-bold flex items-center justify-center gap-2 transition-colors"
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
