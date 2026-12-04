import React, { useState } from 'react';
import { ArrowLeft, ArrowRight, Droplets, ShoppingBag, Sparkles } from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { SeoManager } from '../core/components/SeoManager';
import { GENERATED_ASSETS } from '../core/media';
import { getEffectivePrice, matchShadesFromQuiz } from '../core/shopEngine';
import { useArkaStore } from '../core/store';
import type { FinishType, ShadeQuizInput, SkinId, SkinType, Undertone } from '../core/types';
import { formatToman, navigateWithTransition, toFa } from '../core/utils';

interface QuizTryOnPageProps {
  skin: SkinId;
}

const DEPTH_OPTIONS: { label: ShadeQuizInput['depth']; hex: string }[] = [
  { label: 'روشن', hex: '#F3DCD1' },
  { label: 'روشن تا متوسط', hex: '#ECC8B4' },
  { label: 'متوسط', hex: '#E1B596' },
  { label: 'گندمی', hex: '#D3A07E' },
  { label: 'برنزه', hex: '#BA8360' },
];

export const QuizTryOnPage: React.FC<QuizTryOnPageProps> = ({ skin }) => {
  const navigate = useNavigate();
  const [step, setStep] = useState(0);
  const [input, setInput] = useState<ShadeQuizInput>({
    undertone: 'خنثی',
    depth: 'متوسط',
    skinType: 'مختلط',
    finish: 'طبیعی ساتین',
    coverage: 'متوسط',
  });
  const [showResult, setShowResult] = useState(false);

  const addToCart = useArkaStore((s) => s.addToCart);
  const setCartOpen = useArkaStore((s) => s.setCartOpen);

  const results = matchShadesFromQuiz(input);

  const shellClass =
    skin === 'glass'
      ? 'bg-white border border-[#0B1218]/[0.07] rounded-[32px] p-6 sm:p-10 shadow-[0_18px_45px_-20px_rgba(11,18,24,0.12)]'
      : skin === 'classic'
        ? 'bg-white border border-[#0D0B0C]/[0.08] rounded-[32px] p-6 sm:p-10 shadow-[0_18px_45px_-24px_rgba(13,11,12,0.14)]'
        : 'bg-white border border-black/[0.07] rounded-[32px] p-6 sm:p-10 shadow-[0_18px_45px_-20px_rgba(23,18,15,0.12)]';

  const handleAddAll = () => {
    results.forEach((r) => addToCart(r.product.id, r.shade.id));
    setCartOpen(true);
  };

  return (
    <div className="max-w-[1200px] mx-auto px-4 lg:px-8 py-10 space-y-12">
      <SeoManager
        title="کشف رنگ هوشمند و انتخاب سایه و کرم‌پودر | آرکا بیوتی"
        description="انتخاب دقیق رنگ کرم‌پودر، کانسیلر، رژگونه و رژلب متناسب با آندرتون و نوع پوست شما."
      />

      <div className="text-center max-w-2xl mx-auto space-y-2">
        <p className="text-xs font-bold opacity-70">مشاوره دقیق رنگ‌یابی آرکا</p>
        <h1
          className={`text-3xl sm:text-4xl ${
            skin === 'glass' ? 'font-light' : 'font-extrabold tracking-tight'
          }`}
        >
          آزمون هوشمند کشف رنگ پوست و محصول
        </h1>
      </div>

      {/* SHADE FINDER QUIZ */}
      <section className={shellClass}>
        {!showResult ? (
          <div className="space-y-8">
            <div className="flex items-center justify-between border-b border-current/15 pb-4">
              <span className="text-xs font-bold tabular-nums">مرحله {toFa(step + 1)} از ۳</span>
              <div className="flex gap-1.5 w-40">
                {[0, 1, 2].map((i) => (
                  <div
                    key={i}
                    className={`h-1.5 flex-1 rounded-full ${
                      i <= step ? 'bg-[#17120F]' : 'bg-black/15'
                    }`}
                  />
                ))}
              </div>
            </div>

            {step === 0 && (
              <div className="space-y-5">
                <h2 className="text-xl font-bold">۱. آندرتون (ته‌رنگ زیرپوستی) شما چیست؟</h2>
                <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                  {[
                    {
                      ut: 'سرد' as Undertone,
                      title: 'آندرتون سرد (Cool)',
                      clue: 'رگ مچ دست آبی یا بنفش، جواهرات نقره‌ای چهره را روشن‌تر می‌کند.',
                      veinColor: '#4F6CD9',
                    },
                    {
                      ut: 'خنثی' as Undertone,
                      title: 'آندرتون خنثی (Neutral)',
                      clue: 'رگ مچ دست ترکیبی از آبی و سبز، طلا و نقره هر دو هماهنگ هستند.',
                      veinColor: '#499F8D',
                    },
                    {
                      ut: 'گرم' as Undertone,
                      title: 'آندرتون گرم (Warm)',
                      clue: 'رگ مچ دست سبز یا زیتونی، جواهرات طلایی با پوست درخشش بیشتری دارند.',
                      veinColor: '#5B9A53',
                    },
                  ].map((item) => (
                    <button
                      key={item.ut}
                      type="button"
                      onClick={() => setInput({ ...input, undertone: item.ut })}
                      className={`p-5 rounded-2xl border text-right space-y-3 transition-all ${
                        input.undertone === item.ut
                          ? 'border-[#17120F] ring-1 ring-[#17120F] bg-[#FAF5EF]'
                          : 'border-black/10 bg-white/70 hover:border-black/25'
                      }`}
                    >
                      <div className="flex items-center justify-between">
                        <span className="font-bold text-sm">{item.title}</span>
                        <span className="w-5 h-5 rounded-full" style={{ backgroundColor: item.veinColor }} />
                      </div>
                      <p className="text-xs opacity-75 leading-relaxed">{item.clue}</p>
                    </button>
                  ))}
                </div>
              </div>
            )}

            {step === 1 && (
              <div className="space-y-5">
                <h2 className="text-xl font-bold">۲. عمق رنگ پوست خود را انتخاب کنید</h2>
                {skin === 'glass' ? (
                  <div className="space-y-4 bg-white/55 p-6 rounded-3xl">
                    <div className="flex items-center gap-2 text-xs font-bold">
                      <Droplets className="w-4 h-4 text-[#2D9A95]" />
                      <span>قطره رنگ‌یاب را روی تناژ پوست خود بلغزانید: {input.depth}</span>
                    </div>
                    <input
                      type="range"
                      min={0}
                      max={DEPTH_OPTIONS.length - 1}
                      value={DEPTH_OPTIONS.findIndex((d) => d.label === input.depth)}
                      onChange={(e) =>
                        setInput({ ...input, depth: DEPTH_OPTIONS[Number(e.target.value)].label })
                      }
                      className="w-full accent-[#2D9A95]"
                    />
                    <div className="grid grid-cols-5 gap-2">
                      {DEPTH_OPTIONS.map((d) => (
                        <button
                          key={d.label}
                          type="button"
                          onClick={() => setInput({ ...input, depth: d.label })}
                          className={`p-2 rounded-2xl text-center border ${
                            input.depth === d.label ? 'border-[#101418] bg-white font-bold' : 'border-transparent'
                          }`}
                        >
                          <span className="block w-8 h-8 mx-auto rounded-full mb-1" style={{ backgroundColor: d.hex }} />
                          <span className="text-[11px]">{d.label}</span>
                        </button>
                      ))}
                    </div>
                  </div>
                ) : (
                  <div className="grid grid-cols-2 sm:grid-cols-5 gap-3">
                    {DEPTH_OPTIONS.map((d) => (
                      <button
                        key={d.label}
                        type="button"
                        onClick={() => setInput({ ...input, depth: d.label })}
                        className={`p-4 rounded-2xl border text-center space-y-2 transition-all ${
                          input.depth === d.label ? 'border-[#17120F] ring-1 ring-[#17120F] bg-white shadow-sm' : 'border-black/10 bg-white/60 hover:border-black/25'
                        }`}
                      >
                        <div className="w-12 h-12 mx-auto rounded-full border border-black/15" style={{ backgroundColor: d.hex }} />
                        <span className="block text-xs font-bold">{d.label}</span>
                      </button>
                    ))}
                  </div>
                )}
              </div>
            )}

            {step === 2 && (
              <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div className="space-y-2">
                  <label className="text-xs font-bold block">نوع پوست:</label>
                  <div className="flex flex-wrap gap-2">
                    {(['خشک', 'نرمال', 'مختلط', 'چرب', 'حساس'] as SkinType[]).map((st) => (
                      <button
                        key={st}
                        type="button"
                        onClick={() => setInput({ ...input, skinType: st })}
                        className={`px-3 py-2 rounded-xl border text-xs ${
                          input.skinType === st ? 'bg-[#17120F] text-white border-[#17120F]' : 'bg-white/70 border-current/20'
                        }`}
                      >
                        {st}
                      </button>
                    ))}
                  </div>
                </div>

                <div className="space-y-2">
                  <label className="text-xs font-bold block">فینیش دلخواه:</label>
                  <div className="flex flex-wrap gap-2">
                    {(['طبیعی ساتین', 'مات مخملی', 'شفاف و مرطوب'] as FinishType[]).map((fn) => (
                      <button
                        key={fn}
                        type="button"
                        onClick={() => setInput({ ...input, finish: fn })}
                        className={`px-3 py-2 rounded-xl border text-xs ${
                          input.finish === fn ? 'bg-[#17120F] text-white border-[#17120F]' : 'bg-white/70 border-current/20'
                        }`}
                      >
                        {fn}
                      </button>
                    ))}
                  </div>
                </div>

                <div className="space-y-2">
                  <label className="text-xs font-bold block">میزان پوشانندگی:</label>
                  <div className="flex flex-wrap gap-2">
                    {(['سبک', 'متوسط', 'کامل'] as const).map((cv) => (
                      <button
                        key={cv}
                        type="button"
                        onClick={() => setInput({ ...input, coverage: cv })}
                        className={`px-3 py-2 rounded-xl border text-xs ${
                          input.coverage === cv ? 'bg-[#17120F] text-white border-[#17120F]' : 'bg-white/70 border-current/20'
                        }`}
                      >
                        {cv}
                      </button>
                    ))}
                  </div>
                </div>
              </div>
            )}

            <div className="flex items-center justify-between pt-4 border-t border-current/15">
              <button
                type="button"
                disabled={step === 0}
                onClick={() => setStep((s) => Math.max(0, s - 1))}
                className="h-10 px-4 rounded-xl border border-current/25 text-xs font-bold disabled:opacity-35 flex items-center gap-1"
              >
                <ArrowRight className="w-4 h-4" />
                <span>قبلی</span>
              </button>

              {step < 2 ? (
                <button
                  type="button"
                  onClick={() => setStep((s) => s + 1)}
                  className="h-11 px-6 rounded-xl bg-[#17120F] text-white text-xs font-bold flex items-center gap-1.5"
                >
                  <span>مرحله بعد</span>
                  <ArrowLeft className="w-4 h-4" />
                </button>
              ) : (
                <button
                  type="button"
                  onClick={() => setShowResult(true)}
                  className="h-11 px-6 rounded-full bg-[#17120F] hover:bg-[#C82854] transition-colors text-white text-xs font-semibold flex items-center gap-1.5"
                >
                  <Sparkles className="w-4 h-4" />
                  <span>نمایش رنگ‌های پیشنهادی من</span>
                </button>
              )}
            </div>
          </div>
        ) : (
          <div className="space-y-6">
            <div className="flex flex-wrap items-center justify-between gap-4 border-b border-current/15 pb-4">
              <div>
                <p className="text-xs opacity-65">پروفایل رنگی شما: {input.depth} · آندرتون {input.undertone}</p>
                <h2 className="text-2xl font-bold mt-1">۴ پیشنهاد دقیق برای تناژ شما</h2>
              </div>
              <div className="flex gap-2">
                <button
                  type="button"
                  onClick={() => {
                    setShowResult(false);
                    setStep(0);
                  }}
                  className="h-10 px-4 rounded-xl border border-current/25 text-xs font-bold"
                >
                  تکرار تست
                </button>
                <button
                  type="button"
                  onClick={handleAddAll}
                  className="h-10 px-5 rounded-xl bg-[#17120F] text-white text-xs font-bold flex items-center gap-1.5"
                >
                  <ShoppingBag className="w-4 h-4" />
                  <span>افزودن همه به سبد</span>
                </button>
              </div>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
              {results.map((r) => (
                <div key={r.product.id} className="p-4 rounded-2xl bg-white/80 border border-current/15 space-y-3 flex flex-col justify-between">
                  <div className="space-y-2">
                    <div className="flex items-center justify-between text-[11px] font-bold">
                      <span className="text-emerald-700 tabular-nums">{toFa(r.matchPercent)}٪ تطابق</span>
                      <span>{r.product.subCategory}</span>
                    </div>
                    <button
                      type="button"
                      onClick={() =>
                        navigateWithTransition(() => navigate(`/${skin}/product/${r.product.id}`))
                      }
                      className="w-full aspect-square rounded-2xl bg-[#FAF4EC] overflow-hidden block"
                    >
                      <img
                        src={r.product.editorialImage || GENERATED_ASSETS.foundationStudio}
                        alt={r.product.name}
                        referrerPolicy="no-referrer"
                        className="w-full h-full object-cover"
                      />
                    </button>
                    <h3 className="text-sm font-bold leading-snug">{r.product.name}</h3>
                    <div className="flex items-center gap-2 text-xs">
                      <span className="w-4 h-4 rounded-full border border-black/20" style={{ backgroundColor: r.shade.hex }} />
                      <span className="font-semibold">{r.shade.name}</span>
                    </div>
                    <p className="text-[11px] opacity-70">{r.reason}</p>
                  </div>

                  <button
                    type="button"
                    onClick={() => addToCart(r.product.id, r.shade.id)}
                    className="w-full h-9 rounded-xl bg-[#17120F] text-white text-xs font-bold"
                  >
                    + سبد ({formatToman(getEffectivePrice(r.product))})
                  </button>
                </div>
              ))}
            </div>
          </div>
        )}
      </section>
    </div>
  );
};
