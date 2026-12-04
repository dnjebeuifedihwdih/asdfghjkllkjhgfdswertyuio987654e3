import React from 'react';
import { Scale, ShoppingBag, Trash2, X } from 'lucide-react';
import { PRODUCTS } from '../catalog';
import { GENERATED_ASSETS } from '../media';
import { getEffectivePrice } from '../shopEngine';
import { useArkaStore } from '../store';
import { formatToman, toFa } from '../utils';

export const CompareModal: React.FC = () => {
  const isOpen = useArkaStore((s) => s.isCompareOpen);
  const setOpen = useArkaStore((s) => s.setCompareOpen);
  const compareIds = useArkaStore((s) => s.compareIds);
  const toggleCompare = useArkaStore((s) => s.toggleCompare);
  const addToCart = useArkaStore((s) => s.addToCart);
  const activeSkin = useArkaStore((s) => s.activeSkin);

  if (!isOpen) return null;

  const items = compareIds
    .map((id) => PRODUCTS.find((p) => p.id === id))
    .filter((p): p is NonNullable<typeof p> => Boolean(p));

  const shellClass =
    activeSkin === 'glass'
      ? 'bg-white border border-black/10 rounded-3xl text-[#0B1218] shadow-2xl'
      : activeSkin === 'classic'
        ? 'bg-[#FAF7F3] border border-[#0D0B0C]/12 rounded-3xl text-[#0D0B0C] shadow-2xl'
        : 'bg-[#FBF8F4] border border-black/10 rounded-3xl text-[#17120F] shadow-2xl';

  return (
    <div
      className="fixed inset-0 z-[95] bg-black/55 backdrop-blur-sm flex items-center justify-center p-4"
      role="dialog"
      aria-modal="true"
      aria-label="مقایسه محصولات"
    >
      <div className={`w-full max-w-4xl max-h-[88vh] overflow-y-auto p-6 ${shellClass}`}>
        <div className="flex items-center justify-between border-b border-black/10 pb-4 mb-5">
          <div className="flex items-center gap-2.5">
            <Scale className="w-5 h-5" />
            <h2 className="text-xl font-bold">مقایسه تخصصی محصولات ({toFa(items.length)} از ۳)</h2>
          </div>
          <button
            type="button"
            onClick={() => setOpen(false)}
            aria-label="بستن مقایسه"
            className="w-10 h-10 rounded-full hover:bg-black/10 flex items-center justify-center"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {items.length === 0 ? (
          <div className="py-16 text-center space-y-2">
            <p className="text-base font-semibold">هنوز محصولی برای مقایسه انتخاب نکرده‌اید.</p>
            <p className="text-sm opacity-70">از روی کارت هر محصول آیکون ترازو را بزنید تا اینجا کنار هم مقایسه شوند.</p>
          </div>
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-sm text-right border-collapse min-w-[600px]">
              <thead>
                <tr className="border-b border-black/10">
                  <th className="py-3 px-3 font-semibold opacity-70 w-36">مشخصات</th>
                  {items.map((p) => (
                    <th key={p.id} className="py-3 px-3 align-top">
                      <div className="flex flex-col items-start gap-2">
                        <div className="w-20 h-20 rounded-xl bg-white/80 overflow-hidden border border-black/10">
                          <img
                            src={p.editorialImage || GENERATED_ASSETS.velvetLipstick}
                            alt={p.name}
                            referrerPolicy="no-referrer"
                            className="w-full h-full object-cover"
                          />
                        </div>
                        <span className="text-xs opacity-65">{p.brand}</span>
                        <span className="font-bold leading-snug">{p.name}</span>
                        <button
                          type="button"
                          onClick={() => toggleCompare(p.id)}
                          className="text-xs text-rose-600 flex items-center gap-1 hover:underline"
                        >
                          <Trash2 className="w-3.5 h-3.5" />
                          <span>حذف</span>
                        </button>
                      </div>
                    </th>
                  ))}
                </tr>
              </thead>
              <tbody className="divide-y divide-black/10">
                <tr>
                  <td className="py-3 px-3 font-medium opacity-70">قیمت</td>
                  {items.map((p) => (
                    <td key={p.id} className="py-3 px-3 font-bold tabular-nums">
                      {formatToman(getEffectivePrice(p))}
                    </td>
                  ))}
                </tr>
                <tr>
                  <td className="py-3 px-3 font-medium opacity-70">امتیاز کاربران</td>
                  {items.map((p) => (
                    <td key={p.id} className="py-3 px-3 tabular-nums">
                      {toFa(p.rating)} از ۵ ({toFa(p.reviewCount)} نظر)
                    </td>
                  ))}
                </tr>
                <tr>
                  <td className="py-3 px-3 font-medium opacity-70">فینیش و بافت</td>
                  {items.map((p) => (
                    <td key={p.id} className="py-3 px-3">{p.finish}</td>
                  ))}
                </tr>
                <tr>
                  <td className="py-3 px-3 font-medium opacity-70">مناسب برای</td>
                  {items.map((p) => (
                    <td key={p.id} className="py-3 px-3">{p.skinTypes.join(' · ')}</td>
                  ))}
                </tr>
                <tr>
                  <td className="py-3 px-3 font-medium opacity-70">ترکیبات کلیدی</td>
                  {items.map((p) => (
                    <td key={p.id} className="py-3 px-3 text-xs leading-relaxed">
                      {p.ingredients.map((i) => i.persianName).join('، ')}
                    </td>
                  ))}
                </tr>
                <tr>
                  <td className="py-3 px-3 font-medium opacity-70">ویژگی‌ها</td>
                  {items.map((p) => (
                    <td key={p.id} className="py-3 px-3 text-xs">{p.tags.join(' · ')}</td>
                  ))}
                </tr>
                <tr>
                  <td className="py-3 px-3"></td>
                  {items.map((p) => (
                    <td key={p.id} className="py-3 px-3">
                      <button
                        type="button"
                        onClick={() => addToCart(p.id)}
                        className="h-10 px-4 rounded-xl bg-[#17120F] text-white text-xs font-semibold inline-flex items-center gap-1.5 hover:opacity-90 whitespace-nowrap"
                      >
                        <ShoppingBag className="w-3.5 h-3.5" />
                        <span>افزودن به سبد</span>
                      </button>
                    </td>
                  ))}
                </tr>
              </tbody>
            </table>
          </div>
        )}
      </div>
    </div>
  );
};
