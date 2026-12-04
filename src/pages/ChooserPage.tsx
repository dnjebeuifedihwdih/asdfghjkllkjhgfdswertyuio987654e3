import React, { useState } from 'react';
import { ArrowLeft, Droplets, Percent, ShoppingBag, Sparkles, Store } from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { SeoManager } from '../core/components/SeoManager';
import { ThemeDownloadButton } from '../core/components/ThemeDownloadButton';
import { GENERATED_ASSETS } from '../core/media';
import { useArkaStore } from '../core/store';
import type { SkinId } from '../core/types';
import { navigateWithTransition, toFa } from '../core/utils';

interface PanelConfig {
  id: SkinId;
  index: string;
  titleFa: string;
  titleLatin: string;
  tagline: string;
  description: string;
  image: string;
  bg: string;
  text: string;
  accent: string;
}

const PANELS: PanelConfig[] = [
  {
    id: 'modern',
    index: '۰۱',
    titleFa: 'ادیتوریال مدرن',
    titleLatin: 'Modern Editorial',
    tagline: 'کلاژ کج ادیتوریال، هدر و فوتر گرد',
    description:
      'طراحی پرانرژی با هدر و فوتر کپسولی گرد، کارت‌های کج دو‌بعدی، ست‌های ترکیبی، ۶ برند اختصاصی و روتین‌های صبح و شب.',
    image: GENERATED_ASSETS.modernHero,
    bg: '#FBF8F4',
    text: '#17120F',
    accent: '#C82854',
  },
  {
    id: 'classic',
    index: '۰۲',
    titleFa: 'آرکا مارکت · جامع',
    titleLatin: 'Arka Marketplace',
    tagline: 'فروشگاه چندبرندی، تخفیف‌ها و ریل برندها',
    description:
      'ویترین سفید تمیز با ریل دایره‌ای برندها، دسته‌بندی‌های صورتی، پیشنهادات شگفت‌انگیز و بنرهای کمپینی.',
    image: GENERATED_ASSETS.velvetLipstick,
    bg: '#FFFFFF',
    text: '#111113',
    accent: '#E12D67',
  },
  {
    id: 'glass',
    index: '۰۳',
    titleFa: 'آکوا گلس ترکیبی',
    titleLatin: 'Aqua Spatial Glass',
    tagline: 'ترکیب شفافیت نوری و سطوح تمیز',
    description:
      'تلفیق هوشمند سطوح پورسلین مات و عدسی‌های واقعی شیشه مایع با استوری‌های شیشه‌ای، ست‌های آبرسان و نظرات خریداران.',
    image: GENERATED_ASSETS.glassHero,
    bg: '#EFF5F7',
    text: '#0B1218',
    accent: '#2D9A95',
  },
];

export const ChooserPage: React.FC = () => {
  const [hovered, setHovered] = useState<SkinId | null>(null);
  const navigate = useNavigate();
  const cartCount = useArkaStore((s) => s.cart.reduce((sum, i) => sum + i.qty, 0));

  const handleSelect = (skin: SkinId) => {
    navigateWithTransition(() => navigate(`/${skin}`));
  };

  return (
    <main className="min-h-screen w-full bg-[#120F0E] text-[#FAF5EE] flex flex-col">
      <SeoManager
        title="آرکا بیوتی | انتخاب تجربه فروشگاه — ادیتوریال مدرن، مارکت جامع، آکوا گلس"
        description="فروشگاه تخصصی لوازم آرایشی، مراقبت از پوست و عطر آرکا بیوتی با سه طراحی کامل و تعاملی."
      />

      {/* Minimal Top Bar */}
      <header className="w-full px-6 lg:px-10 py-4 flex items-center justify-between border-b border-white/10">
        <div className="flex items-center gap-3">
          <span className="text-xl font-bold tracking-tight">آرکا بیوتی</span>
          <span className="hidden sm:inline text-xs text-white/55">· یک فروشگاه، سه تجربه طراحی پرچم‌دار</span>
        </div>
        <div className="flex items-center gap-3 sm:gap-4 text-xs text-white/80">
          {cartCount > 0 && (
            <span className="inline-flex items-center gap-1.5 tabular-nums">
              <ShoppingBag className="w-4 h-4 text-[#D9BA82]" />
              <span>{toFa(cartCount)} محصول در سبد</span>
            </span>
          )}
          <span className="hidden md:inline text-white/55">برای ورود یکی از سه فضا را برگزینید</span>
          <ThemeDownloadButton
            className="inline-flex items-center gap-2 rounded-full bg-[#C82854] hover:bg-[#b02048] text-white px-4 py-2 font-bold shadow-md transition-all cursor-pointer disabled:opacity-75"
            label="دانلود قالب وردپرس + ووکامرس + المنتور (.zip · ۸.۹ مگابایت)"
          />
        </div>
      </header>

      {/* Triptych 3-Skin Split Screen */}
      <section className="flex-1 flex flex-col lg:flex-row min-h-[calc(100vh-65px)]">
        {PANELS.map((panel) => {
          const isExpanded = hovered === panel.id;
          const isShrunk = hovered !== null && hovered !== panel.id;

          return (
            <article
              key={panel.id}
              onMouseEnter={() => setHovered(panel.id)}
              onMouseLeave={() => setHovered(null)}
              onClick={() => handleSelect(panel.id)}
              role="button"
              tabIndex={0}
              onKeyDown={(e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                  e.preventDefault();
                  handleSelect(panel.id);
                }
              }}
              aria-label={`ورود به دمو ${panel.titleFa}`}
              style={{
                backgroundColor: panel.bg,
                color: panel.text,
                flexGrow: isExpanded ? 1.55 : isShrunk ? 0.78 : 1,
              }}
              className="relative group cursor-pointer overflow-hidden border-b lg:border-b-0 lg:border-l border-black/15 transition-[flex-grow] duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] flex flex-col justify-between p-6 lg:p-9 min-h-[340px] lg:min-h-0"
            >
              {/* Layered background photography with measured scrim */}
              <div className="absolute inset-0 overflow-hidden pointer-events-none">
                <img
                  src={panel.image}
                  alt={panel.titleFa}
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover opacity-30 group-hover:opacity-50 group-hover:scale-105 transition-all duration-700"
                />
                <div
                  className="absolute inset-0"
                  style={{
                    background:
                      panel.id === 'modern'
                        ? 'linear-gradient(180deg, rgba(251,248,244,0.92) 0%, rgba(251,248,244,0.58) 55%, rgba(200,40,84,0.12) 100%)'
                        : panel.id === 'classic'
                          ? 'linear-gradient(180deg, rgba(255,255,255,0.94) 0%, rgba(255,246,248,0.68) 55%, rgba(225,45,103,0.14) 100%)'
                          : 'linear-gradient(180deg, rgba(239,245,247,0.9) 0%, rgba(239,245,247,0.45) 55%, rgba(45,154,149,0.22) 100%)',
                  }}
                />
              </div>

              {/* Top row */}
              <div className="relative z-10 flex items-start justify-between gap-4">
                <div>
                  <span className="text-xs opacity-65 tabular-nums">
                    {panel.index} · {panel.tagline}
                  </span>
                  <h2 className="mt-2 leading-tight text-3xl lg:text-4xl font-extrabold tracking-tight">
                    {panel.titleFa}
                  </h2>
                  <p className="text-sm mt-1 opacity-75 font-latin-sans tracking-wide">
                    {panel.titleLatin}
                  </p>
                </div>

                {panel.id === 'modern' && (
                  <div className="w-12 h-12 shrink-0 rounded-full border border-black/10 bg-white/85 backdrop-blur-md flex items-center justify-center shadow-sm -rotate-6">
                    <Sparkles className="w-4 h-4 text-[#C82854]" />
                  </div>
                )}
                {panel.id === 'classic' && (
                  <div className="w-12 h-12 shrink-0 rounded-2xl border border-[#F5CBD6] bg-[#FFF2F5] text-[#E12D67] flex items-center justify-center shadow-sm">
                    <Store className="w-4 h-4" />
                  </div>
                )}
                {panel.id === 'glass' && (
                  <div className="aqua-glass w-12 h-12 shrink-0 rounded-2xl flex items-center justify-center">
                    <Droplets className="w-4 h-4 text-[#2D9A95]" />
                  </div>
                )}
              </div>

              {/* Center Live 2D Preview */}
              <div className="relative z-10 my-6 flex items-center justify-center">
                {panel.id === 'modern' && (
                  <div className="relative flex items-center gap-4 bg-white/95 backdrop-blur-md border border-black/[0.08] rounded-[30px] p-4 shadow-[0_24px_55px_-20px_rgba(23,18,15,0.18)] -rotate-2 group-hover:rotate-0 transition-transform duration-500">
                    <div className="w-24 h-28 rounded-2xl bg-[#FBF6F0] overflow-hidden">
                      <img
                        src={GENERATED_ASSETS.velvetLipstick}
                        alt="رژلب مخملی سولاریس"
                        referrerPolicy="no-referrer"
                        className="w-full h-full object-cover"
                      />
                    </div>
                    <div className="space-y-2 text-right pl-2">
                      <span className="block text-[11px] text-[#17120F]/55">کالکشن ادیتوریال</span>
                      <span className="block text-sm font-bold text-[#17120F]">رژلب مخملی سولاریس</span>
                      <div className="flex items-center gap-1.5 pt-1">
                        {['#C82854', '#C47C6A', '#9E3342'].map((dot) => (
                          <span
                            key={dot}
                            className="w-4 h-4 rounded-full border border-white shadow-sm"
                            style={{ backgroundColor: dot }}
                          />
                        ))}
                      </div>
                    </div>
                  </div>
                )}

                {panel.id === 'classic' && (
                  <div className="relative flex items-center gap-3.5 bg-white border border-black/[0.08] rounded-[24px] p-4 shadow-[0_20px_50px_-20px_rgba(17,17,19,0.14)] transition-transform duration-500 group-hover:-translate-y-1.5">
                    <div className="w-24 h-28 rounded-2xl bg-[#FAFAFB] overflow-hidden relative">
                      <img
                        src={GENERATED_ASSETS.eyeMascaraPalette}
                        alt="ریمل حجم‌دهنده سولاریس"
                        referrerPolicy="no-referrer"
                        className="w-full h-full object-cover"
                      />
                      <span className="absolute top-1.5 right-1.5 px-1.5 py-0.5 rounded-full bg-[#E12D67] text-white text-[9px] font-bold flex items-center gap-0.5">
                        <Percent className="w-2.5 h-2.5" />
                        <span>۲۰٪</span>
                      </span>
                    </div>
                    <div className="space-y-1.5 text-right pl-1">
                      <span className="block text-[10px] font-bold text-[#E12D67]">پیشنهاد شگفت‌انگیز</span>
                      <span className="block text-sm font-extrabold text-[#111113]">ریمل حجم‌دهنده سولاریس</span>
                      <span className="block text-xs font-black text-[#111113] tabular-nums">۷۹۰,۰۰۰ تومان</span>
                    </div>
                  </div>
                )}

                {panel.id === 'glass' && (
                  <div className="aqua-glass-refract w-56 h-32 rounded-3xl p-3.5 flex items-center justify-center gap-3 transition-transform duration-500 group-hover:scale-105">
                    <div className="w-20 h-24 rounded-2xl bg-white/80 overflow-hidden">
                      <img
                        src={GENERATED_ASSETS.skincareSerum}
                        alt="سرم آکوا"
                        referrerPolicy="no-referrer"
                        className="w-full h-full object-cover"
                      />
                    </div>
                    <div className="text-right space-y-1">
                      <span className="block text-xs font-bold">سرم آکوا</span>
                      <span className="block text-[11px] opacity-70">شیشه + سطح مات</span>
                    </div>
                  </div>
                )}
              </div>

              {/* Bottom copy + enter button */}
              <div className="relative z-10 space-y-4">
                <p className="text-xs sm:text-sm leading-relaxed opacity-85 max-w-md">
                  {panel.description}
                </p>
                <div className="flex items-center justify-between pt-3 border-t border-black/10">
                  <span
                    className={`inline-flex items-center gap-2 text-xs sm:text-sm font-semibold px-5 py-2.5 rounded-full transition-all ${
                      panel.id === 'modern'
                        ? 'bg-[#17120F] text-white group-hover:bg-[#C82854]'
                        : panel.id === 'classic'
                          ? 'bg-[#111113] text-white group-hover:bg-[#E12D67]'
                          : 'bg-[#0B1218] text-white group-hover:bg-[#2D9A95]'
                    }`}
                  >
                    <span>ورود به دمو</span>
                    <ArrowLeft className="w-4 h-4 transition-transform group-hover:-translate-x-1" />
                  </span>
                  <span className="text-[11px] opacity-60 tabular-nums">۳۰ محصول آماده</span>
                </div>
              </div>
            </article>
          );
        })}
      </section>
    </main>
  );
};
