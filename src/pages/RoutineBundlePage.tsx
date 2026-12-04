import React, { useState } from 'react';
import { Check, Gift, ShoppingBag, Sparkles } from 'lucide-react';
import { PRODUCTS } from '../core/catalog';
import { GENERATED_ASSETS } from '../core/media';
import { SeoManager } from '../core/components/SeoManager';
import { buildRoutineByConcerns, getEffectivePrice } from '../core/shopEngine';
import { useArkaStore } from '../core/store';
import type { SkinConcern, SkinId } from '../core/types';
import { formatToman, toFa } from '../core/utils';

interface RoutineBundlePageProps {
  skin: SkinId;
}

const CONCERNS: SkinConcern[] = ['کم‌آبی', 'کدری و تیرگی', 'چربی و منافذ', 'حساسیت و قرمزی'];

export const RoutineBundlePage: React.FC<RoutineBundlePageProps> = ({ skin }) => {
  const [selectedConcerns, setSelectedConcerns] = useState<SkinConcern[]>(['کم‌آبی']);
  const [bundleIds, setBundleIds] = useState<string[]>(['lip-velvet-01', 'face-blush-03']);
  const [bundleMsg, setBundleMsg] = useState('');

  const addToCart = useArkaStore((s) => s.addToCart);
  const setCartOpen = useArkaStore((s) => s.setCartOpen);
  const setGiftOptions = useArkaStore((s) => s.setGiftOptions);

  const routineSteps = buildRoutineByConcerns(selectedConcerns);
  const routineTotal = routineSteps.reduce((sum, s) => sum + getEffectivePrice(s.product), 0);

  const bundlePool = PRODUCTS.filter((p) => p.category !== 'sets').slice(0, 9);
  const bundleRawTotal = bundleIds.reduce((sum, id) => {
    const p = PRODUCTS.find((x) => x.id === id);
    return sum + (p ? getEffectivePrice(p) : 0);
  }, 0);
  const bundleComplete = bundleIds.length === 3;
  const bundleFinalTotal = bundleComplete ? Math.round(bundleRawTotal * 0.85) : bundleRawTotal;

  const toggleConcern = (c: SkinConcern) => {
    setSelectedConcerns((prev) =>
      prev.includes(c)
        ? prev.length > 1
          ? prev.filter((x) => x !== c)
          : prev
        : [...prev, c],
    );
  };

  const toggleBundleItem = (id: string) => {
    setBundleIds((prev) =>
      prev.includes(id)
        ? prev.filter((x) => x !== id)
        : prev.length < 3
          ? [...prev, id]
          : prev,
    );
  };

  const cardClass =
    skin === 'glass'
      ? 'bg-white border border-[#0B1218]/[0.07] rounded-[32px] p-6 sm:p-8 shadow-[0_18px_45px_-20px_rgba(11,18,24,0.12)]'
      : skin === 'classic'
        ? 'bg-white border border-[#0D0B0C]/[0.08] rounded-[32px] p-6 sm:p-8 shadow-[0_18px_45px_-24px_rgba(13,11,12,0.14)]'
        : 'bg-white border border-black/[0.07] rounded-[32px] p-6 sm:p-8 shadow-[0_18px_45px_-20px_rgba(23,18,15,0.12)]';

  return (
    <div className="max-w-[1440px] mx-auto px-4 lg:px-8 py-10 space-y-12">
      <SeoManager
        title="روتین‌ساز پوست و ساخت ست هدیه دلخواه | آرکا بیوتی"
        description="انتخاب روتین صبح و شب متناسب با نیاز پوست و ساخت ست ۳ عددی با ۱۵٪ تخفیف بسته."
      />

      {/* ROUTINE BUILDER */}
      <section className={cardClass}>
        <div className="flex flex-wrap items-end justify-between gap-4 border-b border-current/15 pb-5 mb-6">
          <div>
            <p className="text-xs opacity-65">مراقبت روزانه بدون پیچیدگی</p>
            <h1 className="text-2xl sm:text-3xl font-bold mt-1">روتین‌ساز صبح و شب آرکا</h1>
          </div>
          <div className="text-left">
            <span className="text-xs opacity-70 block">جمع کل روتین ({toFa(routineSteps.length)} محصول)</span>
            <span className="text-lg font-extrabold tabular-nums">{formatToman(routineTotal)}</span>
          </div>
        </div>

        <div className="space-y-3 mb-7">
          <p className="text-xs font-bold">نیازهای اصلی پوست خود را انتخاب کنید:</p>
          <div className="flex flex-wrap gap-2">
            {CONCERNS.map((c) => (
              <button
                key={c}
                type="button"
                onClick={() => toggleConcern(c)}
                className={`h-10 px-4 rounded-full text-xs font-bold border transition-colors ${
                  selectedConcerns.includes(c)
                    ? 'bg-[#17120F] text-white border-[#17120F]'
                    : 'bg-white/75 border-current/25'
                }`}
              >
                {c}
              </button>
            ))}
          </div>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          {routineSteps.map((st) => (
            <div key={st.stepNumber} className="p-4 rounded-2xl bg-white/75 border border-current/15 flex flex-col justify-between gap-3">
              <div className="space-y-2">
                <div className="flex items-center justify-between text-[11px] font-bold">
                  <span>گام {toFa(st.stepNumber)} · {st.role}</span>
                  <span className="opacity-65">{st.period}</span>
                </div>
                <div className="h-32 rounded-xl bg-[#FAF4EC] overflow-hidden">
                  <img
                    src={st.product.editorialImage || GENERATED_ASSETS.skincareSerum}
                    alt={st.product.name}
                    referrerPolicy="no-referrer"
                    className="w-full h-full object-cover"
                  />
                </div>
                <h3 className="text-sm font-bold leading-snug">{st.product.name}</h3>
                <p className="text-[11px] opacity-75 leading-relaxed">{st.instruction}</p>
              </div>
              <p className="text-xs font-bold tabular-nums">{formatToman(getEffectivePrice(st.product))}</p>
            </div>
          ))}
        </div>

        <div className="pt-6 flex justify-end">
          <button
            type="button"
            onClick={() => {
              routineSteps.forEach((s) => addToCart(s.product.id));
              setCartOpen(true);
            }}
            className="h-12 px-7 rounded-2xl bg-[#17120F] text-white text-sm font-bold flex items-center gap-2"
          >
            <Sparkles className="w-4 h-4" />
            <span>افزودن کل روتین به سبد ({formatToman(routineTotal)})</span>
          </button>
        </div>
      </section>

      {/* BUILD YOUR OWN 3-OF-N GIFT SET */}
      <section className={cardClass}>
        <div className="flex flex-wrap items-end justify-between gap-4 border-b border-current/15 pb-5 mb-6">
          <div>
            <p className="text-xs opacity-65">۱۵٪ تخفیف پکیج اختصاصی</p>
            <h2 className="text-2xl sm:text-3xl font-bold mt-1">ساخت ست هدیه دلخواه (۳ از ۹ محصول)</h2>
          </div>
          <div className="text-xs font-bold tabular-nums">
            انتخاب‌شده: {toFa(bundleIds.length)} از ۳ {bundleComplete ? '· ۱۵٪ تخفیف فعال شد!' : ''}
          </div>
        </div>

        <div className="h-2.5 rounded-full bg-black/10 overflow-hidden mb-6">
          <div
            className="h-full bg-[#C82854] transition-all duration-300"
            style={{ width: `${(bundleIds.length / 3) * 100}%` }}
          />
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div className="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-3.5">
            {bundlePool.map((p) => {
              const selected = bundleIds.includes(p.id);
              return (
                <button
                  key={p.id}
                  type="button"
                  onClick={() => toggleBundleItem(p.id)}
                  className={`p-3 rounded-2xl border text-right transition-all flex flex-col justify-between gap-2 ${
                    selected ? 'border-[#17120F] ring-1 ring-[#17120F] bg-[#FAF5EF]' : 'border-black/10 bg-white/70 hover:border-black/25'
                  }`}
                >
                  <div className="flex items-center justify-between text-[11px]">
                    <span className="opacity-70">{p.subCategory}</span>
                    <span className={`w-5 h-5 rounded-full flex items-center justify-center ${selected ? 'bg-[#17120F] text-white' : 'border border-black/20'}`}>
                      {selected && <Check className="w-3 h-3" />}
                    </span>
                  </div>
                  <div className="h-24 rounded-xl overflow-hidden bg-[#FAF4EC]">
                    <img
                      src={p.editorialImage || GENERATED_ASSETS.luxuryGiftSet}
                      alt={p.name}
                      referrerPolicy="no-referrer"
                      className="w-full h-full object-cover"
                    />
                  </div>
                  <p className="text-xs font-bold line-clamp-2">{p.name}</p>
                  <span className="text-[11px] tabular-nums opacity-75">{formatToman(getEffectivePrice(p))}</span>
                </button>
              );
            })}
          </div>

          <div className="lg:col-span-4 p-5 rounded-2xl bg-white/80 border border-current/20 flex flex-col justify-between gap-4">
            <div className="space-y-3">
              <div className="flex items-center gap-2 text-sm font-bold">
                <Gift className="w-4 h-4 text-[#C82854]" />
                <span>پکیج هدیه شما</span>
              </div>
              <textarea
                rows={3}
                value={bundleMsg}
                onChange={(e) => setBundleMsg(e.target.value)}
                placeholder="پیام تبریک روی کارت هدیه..."
                className="w-full p-3 rounded-xl border border-current/20 bg-white text-xs"
              />
              <div className="text-xs space-y-1 pt-2 border-t border-current/15">
                <div className="flex justify-between">
                  <span>جمع تکی کالاها</span>
                  <span className="tabular-nums">{formatToman(bundleRawTotal)}</span>
                </div>
                <div className="flex justify-between font-extrabold text-sm">
                  <span>قیمت ست</span>
                  <span className="tabular-nums">{formatToman(bundleFinalTotal)}</span>
                </div>
              </div>
            </div>

            <button
              type="button"
              disabled={!bundleComplete}
              onClick={() => {
                bundleIds.forEach((id) => addToCart(id));
                if (bundleMsg.trim()) {
                  setGiftOptions({ enabled: true, message: bundleMsg });
                }
                setCartOpen(true);
              }}
              className="w-full h-11 rounded-2xl bg-[#17120F] text-white text-xs font-bold disabled:opacity-40 flex items-center justify-center gap-2"
            >
              <ShoppingBag className="w-4 h-4" />
              <span>{bundleComplete ? 'افزودن ست ۳ عددی به سبد' : '۳ محصول انتخاب کنید'}</span>
            </button>
          </div>
        </div>
      </section>
    </div>
  );
};
