import React, { useState } from 'react';
import { ArrowLeft, Minus, Plus, ShoppingBag, Trash2, X } from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { PRODUCTS } from '../../core/catalog';
import { GENERATED_ASSETS } from '../../core/media';
import { getEffectivePrice } from '../../core/shopEngine';
import { computeCartTotals, useArkaStore } from '../../core/store';
import { formatToman, navigateWithTransition, toFa } from '../../core/utils';

export const GlassCartDrawer: React.FC = () => {
  const isOpen = useArkaStore((s) => s.isCartOpen);
  const setCartOpen = useArkaStore((s) => s.setCartOpen);
  const cart = useArkaStore((s) => s.cart);
  const discountCode = useArkaStore((s) => s.discountCode);
  const updateCartQty = useArkaStore((s) => s.updateCartQty);
  const removeFromCart = useArkaStore((s) => s.removeFromCart);
  const applyDiscountCode = useArkaStore((s) => s.applyDiscountCode);

  const [codeInput, setCodeInput] = useState(discountCode ?? '');
  const [msg, setMsg] = useState<string | null>(null);
  const navigate = useNavigate();

  if (!isOpen) return null;
  const totals = computeCartTotals(cart, discountCode);

  return (
    <div className="fixed inset-0 z-[90] flex justify-end bg-[#0B1218]/45 backdrop-blur-sm p-0 sm:p-3" role="dialog" aria-modal="true" aria-label="سبد خرید">
      <div className="fixed inset-0" onClick={() => setCartOpen(false)} />
      <aside className="relative z-10 w-full max-w-md bg-white sm:rounded-[28px] h-full flex flex-col text-[#0B1218] shadow-2xl overflow-hidden border border-black/10">
        <div className="px-5 py-4 border-b border-black/[0.08] flex items-center justify-between bg-[#F6F8FA]">
          <div className="flex items-center gap-2">
            <ShoppingBag className="w-5 h-5 text-[#2D9A95]" />
            <h2 className="text-lg font-bold">سبد آکوا ({toFa(totals.itemCount)})</h2>
          </div>
          <button
            type="button"
            onClick={() => setCartOpen(false)}
            aria-label="بستن"
            className="w-9 h-9 rounded-full bg-white border border-black/10 flex items-center justify-center"
          >
            <X className="w-4 h-4" />
          </button>
        </div>

        <div className="px-5 py-3 bg-[#EFF6F6] border-b border-black/[0.06] space-y-1.5">
          <div className="flex justify-between text-xs">
            <span>
              {totals.qualifiesFreeShipping
                ? 'ارسال خنک‌کننده رایگان فعال شد'
                : `${formatToman(totals.remainingForFreeShipping)} تا ارسال رایگان`}
            </span>
            <span className="tabular-nums font-bold text-[#2D9A95]">{toFa(totals.freeShippingProgress)}٪</span>
          </div>
          <div className="h-1.5 rounded-full bg-black/10 overflow-hidden">
            <div
              className="h-full rounded-full bg-[#2D9A95] transition-all duration-300"
              style={{ width: `${totals.freeShippingProgress}%` }}
            />
          </div>
        </div>

        <div className="flex-1 overflow-y-auto p-5 space-y-3">
          {cart.length === 0 ? (
            <div className="py-14 text-center space-y-4 bg-[#F6F8FA] rounded-3xl p-6">
              <div className="w-20 h-20 mx-auto rounded-2xl overflow-hidden">
                <img
                  src={GENERATED_ASSETS.skincareSerum}
                  alt="سبد آکوا"
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover"
                />
              </div>
              <p className="text-sm font-semibold">سبد خرید هنوز خالی است</p>
              <button
                type="button"
                onClick={() => {
                  setCartOpen(false);
                  navigateWithTransition(() => navigate('/glass/shop'));
                }}
                className="h-10 px-5 rounded-full bg-[#0B1218] text-white text-xs font-medium"
              >
                مرور محصولات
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
                  <div key={item.key} className="bg-[#F6F8FA] rounded-2xl p-3 border border-black/[0.06] flex gap-3">
                    <div className="w-16 h-16 rounded-xl bg-white overflow-hidden shrink-0">
                      <img
                        src={product.editorialImage || GENERATED_ASSETS.skincareSerum}
                        alt={product.name}
                        referrerPolicy="no-referrer"
                        className="w-full h-full object-cover"
                      />
                    </div>
                    <div className="flex-1 min-w-0 space-y-1.5">
                      <div className="flex justify-between gap-2">
                        <h4 className="text-xs font-bold truncate">{product.name}</h4>
                        <button type="button" onClick={() => removeFromCart(item.key)} aria-label="حذف" className="opacity-50 hover:opacity-100">
                          <Trash2 className="w-3.5 h-3.5" />
                        </button>
                      </div>
                      <p className="text-[11px] opacity-65">{shade?.name} · {item.size}</p>
                      <div className="flex items-center justify-between pt-1">
                        <div className="inline-flex items-center bg-white rounded-full border border-black/10">
                          <button type="button" onClick={() => updateCartQty(item.key, item.qty - 1)} className="w-7 h-7 flex items-center justify-center"><Minus className="w-3 h-3" /></button>
                          <span className="px-2 text-xs tabular-nums">{toFa(item.qty)}</span>
                          <button type="button" onClick={() => updateCartQty(item.key, item.qty + 1)} className="w-7 h-7 flex items-center justify-center"><Plus className="w-3 h-3" /></button>
                        </div>
                        <span className="text-xs font-bold tabular-nums">{formatToman(unitPrice * item.qty)}</span>
                      </div>
                    </div>
                  </div>
                );
              })}

              <div className="flex gap-2 pt-2">
                <input
                  type="text"
                  value={codeInput}
                  onChange={(e) => setCodeInput(e.target.value)}
                  placeholder="کد تخفیف (ARKA10)"
                  className="flex-1 h-10 px-3 rounded-full bg-[#F6F8FA] border border-black/10 text-xs"
                />
                <button
                  type="button"
                  onClick={() => setMsg(applyDiscountCode(codeInput).message)}
                  className="h-10 px-4 rounded-full bg-[#0B1218] text-white text-xs font-semibold"
                >
                  اعمال
                </button>
              </div>
              {msg && <p className="text-[11px] font-medium text-[#2D9A95]">{msg}</p>}
            </>
          )}
        </div>

        {cart.length > 0 && (
          <div className="p-5 bg-[#F6F8FA] border-t border-black/[0.08] space-y-3">
            <div className="flex justify-between text-sm font-bold">
              <span>مبلغ قابل پرداخت</span>
              <span className="tabular-nums">{formatToman(totals.finalTotal)}</span>
            </div>
            <button
              type="button"
              onClick={() => {
                setCartOpen(false);
                navigateWithTransition(() => navigate('/glass/checkout'));
              }}
              className="w-full h-11 rounded-full bg-[#0B1218] hover:bg-[#2D9A95] text-white text-sm font-semibold flex items-center justify-center gap-2 transition-colors"
            >
              <span>ادامه پرداخت آرام</span>
              <ArrowLeft className="w-4 h-4" />
            </button>
          </div>
        )}
      </aside>
    </div>
  );
};
