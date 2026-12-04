import React, { useMemo, useState } from 'react';
import {
  ArrowLeft,
  CheckCircle2,
  Droplets,
  Gift,
  Moon,
  Play,
  Plus,
  Quote,
  RotateCcw,
  ShieldCheck,
  Sparkles,
  Star,
  Truck,
} from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { CATEGORIES, JOURNAL_ARTICLES, PRODUCTS, STORIES, UGC_POSTS } from '../../core/catalog';
import { SeoManager } from '../../core/components/SeoManager';
import { GENERATED_ASSETS } from '../../core/media';
import { getEffectivePrice } from '../../core/shopEngine';
import { useArkaStore } from '../../core/store';
import { formatToman, navigateWithTransition, toFa } from '../../core/utils';
import { GLASS_CONFIG } from './config';
import { GlassProductCard } from './GlassProductCard';

type GlassShelfTab = 'all' | 'hydration' | 'glow_lips' | 'eyes_scent';
type ReviewSkinFilter = 'all' | 'خشک' | 'چرب_مختلط' | 'حساس';

export const GlassHomePage: React.FC = () => {
  const navigate = useNavigate();
  const [moodIdx, setMoodIdx] = useState(0);
  const [storyPointer, setStoryPointer] = useState({ x: 50, y: 35 });
  const [pointer, setPointer] = useState({ x: 50, y: 40 });
  const [refractionIntensity, setRefractionIntensity] = useState(85);
  const [shelfTab, setShelfTab] = useState<GlassShelfTab>('all');
  const [reviewFilter, setReviewFilter] = useState<ReviewSkinFilter>('all');

  const openStoryGroup = useArkaStore((s) => s.openStoryGroup);
  const addToCart = useArkaStore((s) => s.addToCart);
  const showToast = useArkaStore((s) => s.showToast);

  const mood = GLASS_CONFIG.moods[moodIdx];
  const heroTrio = [
    PRODUCTS.find((p) => p.id === 'skin-serum-01') ?? PRODUCTS[0],
    PRODUCTS.find((p) => p.id === 'face-highlighter-04') ?? PRODUCTS[0],
    PRODUCTS.find((p) => p.id === 'lip-gloss-02') ?? PRODUCTS[0],
  ];

  const shelfProducts = useMemo(() => {
    if (shelfTab === 'hydration') {
      return PRODUCTS.filter((p) => p.category === 'skincare' || p.category === 'sets').slice(0, 8);
    }
    if (shelfTab === 'glow_lips') {
      return PRODUCTS.filter((p) => p.category === 'lips' || p.category === 'face').slice(0, 8);
    }
    if (shelfTab === 'eyes_scent') {
      return PRODUCTS.filter((p) => p.category === 'eyes' || p.category === 'fragrance').slice(0, 8);
    }
    return PRODUCTS.filter((p) => p.isBestSeller || p.isNew || p.salePrice).slice(0, 8);
  }, [shelfTab]);

  const newArrivals = useMemo(
    () => PRODUCTS.filter((p) => p.isNew || p.salePrice || p.rating >= 4.9).slice(0, 8),
    []
  );

  const nightProducts = [
    PRODUCTS.find((p) => p.id === 'skin-mask-05') ?? PRODUCTS[0],
    PRODUCTS.find((p) => p.id === 'lip-balm-03') ?? PRODUCTS[0],
    PRODUCTS.find((p) => p.id === 'nail-oil-02') ?? PRODUCTS[0],
  ];

  const featuredCategories = [
    { ...CATEGORIES[3], image: GENERATED_ASSETS.skincareSerum, count: 5 },
    { ...CATEGORIES[0], image: GENERATED_ASSETS.velvetLipstick, count: 5 },
    { ...CATEGORIES[2], image: GENERATED_ASSETS.foundationStudio, count: 6 },
    { ...CATEGORIES[4], image: GENERATED_ASSETS.botanicalFragrance, count: 4 },
  ];

  const curatedReviews = useMemo(() => {
    const allEntries = PRODUCTS.flatMap((product) =>
      product.reviews.map((review) => ({ product, review }))
    );

    const filtered = allEntries.filter(({ review }) => {
      if (reviewFilter === 'all') return true;
      if (reviewFilter === 'خشک') return review.skinType.includes('خشک');
      if (reviewFilter === 'حساس') return review.skinType.includes('حساس');
      return review.skinType.includes('چرب') || review.skinType.includes('مختلط');
    });

    // Ensure diverse products across visible review cards
    const seenProducts = new Set<string>();
    const uniqueByProduct: typeof filtered = [];
    for (const entry of filtered) {
      if (!seenProducts.has(entry.product.id)) {
        seenProducts.add(entry.product.id);
        uniqueByProduct.push(entry);
      }
      if (uniqueByProduct.length === 4) break;
    }
    return uniqueByProduct.length > 0 ? uniqueByProduct : filtered.slice(0, 4);
  }, [reviewFilter]);

  return (
    <div className="overflow-x-clip">
      <SeoManager
        title="آرکا آکوا | تجربه ترکیبی لیکویید گلس و طراحی مدرن"
        description="تجربه کنترل‌شده لیکویید گلس آرکا بیوتی: عدسی شکست نور، استوری‌های کریستال آکوا، ست‌های آبرسان و نظرات خریداران با پوست واقعی."
      />

      {/* 0. TOP TRENDY LIQUID GLASS KINETIC STORY STRIP (No preview pane) */}
      <section className="max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8 pt-5 pb-1">
        <div
          onPointerMove={(e) => {
            const rect = e.currentTarget.getBoundingClientRect();
            setStoryPointer({
              x: Math.round(((e.clientX - rect.left) / rect.width) * 100),
              y: Math.round(((e.clientY - rect.top) / rect.height) * 100),
            });
          }}
          className="relative rounded-[28px] p-3.5 sm:p-4 overflow-hidden bg-gradient-to-br from-[#E4F6F6] via-[#F5F9FC] to-[#EFE8FC] border border-white/95 shadow-[0_22px_55px_-26px_rgba(11,18,24,0.16)]"
        >
          {/* Pointer-Tracked Soft Optical Prism Sheen */}
          <div
            aria-hidden="true"
            className="pointer-events-none absolute inset-0 transition-opacity duration-300"
            style={{
              background: `radial-gradient(520px circle at ${storyPointer.x}% ${storyPointer.y}%, rgba(255,255,255,0.9), rgba(140,224,220,0.22) 40%, transparent 72%)`,
            }}
          />
          <div
            aria-hidden="true"
            className="pointer-events-none absolute -top-16 right-16 w-56 h-56 rounded-full opacity-50 blur-3xl"
            style={{ background: 'radial-gradient(circle, #8CE0DC 0%, transparent 70%)' }}
          />
          <div
            aria-hidden="true"
            className="pointer-events-none absolute -bottom-16 left-16 w-56 h-56 rounded-full opacity-40 blur-3xl"
            style={{ background: 'radial-gradient(circle, #C9A7FF 0%, transparent 70%)' }}
          />

          <div className="relative z-10 flex flex-wrap items-center justify-between gap-2.5 mb-3.5 px-1">
            <div className="flex items-center gap-2.5">
              <span className="w-8 h-8 rounded-xl aqua-glass flex items-center justify-center text-[#1D7E7A] shadow-sm">
                <Sparkles className="w-3.5 h-3.5" />
              </span>
              <div>
                <h2 className="text-xs sm:text-sm font-black text-[#0B1218]">
                  استوری‌های کریستال آکوا
                </h2>
                <p className="text-[10.5px] text-[#0B1218]/65">
                  برش‌های کوتاه و واقعی از بافت، شید و درخشش پوست شیشه‌ای
                </p>
              </div>
            </div>

            <button
              type="button"
              onClick={() => openStoryGroup(0)}
              className="h-8 px-3.5 rounded-full bg-[#0B1218] hover:bg-[#1D7E7A] text-white text-[11px] font-bold transition-colors flex items-center gap-1.5 shadow-sm"
            >
              <Play className="w-3 h-3 fill-current" />
              <span>پخش استوری‌ها</span>
            </button>
          </div>

          <div className="relative z-10 w-fit max-w-full mx-auto flex items-center gap-3 overflow-x-auto no-scrollbar snap-x snap-mandatory pb-1">
            {STORIES.map((story, idx) => (
              <button
                key={story.id}
                type="button"
                onClick={() => openStoryGroup(idx)}
                className="group relative w-[168px] sm:w-[205px] shrink-0 snap-start rounded-[24px] p-[1.5px] bg-gradient-to-br from-white via-[#8CE0DC]/65 to-[#C9A7FF]/60 shadow-[0_14px_32px_-16px_rgba(11,18,24,0.26)] hover:shadow-[0_22px_45px_-16px_rgba(45,154,149,0.42)] hover:-translate-y-1 transition-all duration-500 text-right"
              >
                <div className="relative h-[190px] sm:h-[210px] w-full rounded-[22px] overflow-hidden bg-[#0B1218] p-2.5 flex flex-col justify-between">
                  {story.coverImage && (
                    <img
                      src={story.coverImage}
                      alt={story.title}
                      referrerPolicy="no-referrer"
                      className="absolute inset-0 w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-700"
                    />
                  )}
                  <div
                    aria-hidden="true"
                    className="absolute inset-0 bg-gradient-to-t from-[#0B1218]/88 via-[#0B1218]/18 to-[#0B1218]/35"
                  />
                  {/* Diagonal Glass Caustic Reflection */}
                  <div
                    aria-hidden="true"
                    className="pointer-events-none absolute -top-10 -right-10 w-32 h-32 rounded-full opacity-40 group-hover:opacity-75 transition-opacity duration-500"
                    style={{
                      background:
                        'radial-gradient(circle, rgba(255,255,255,0.72) 0%, transparent 70%)',
                    }}
                  />

                  {/* Top Multi-Segment Story Progress Bars & Header */}
                  <div className="relative z-10 space-y-2 w-full">
                    <div className="flex items-center gap-1">
                      {story.slides.map((sl, sIdx) => (
                        <span
                          key={sl.id}
                          className={`h-[3px] flex-1 rounded-full transition-all duration-300 ${
                            sIdx === 0
                              ? 'bg-white shadow-[0_0_8px_rgba(255,255,255,0.85)]'
                              : 'bg-white/35 group-hover:bg-white/65'
                          }`}
                        />
                      ))}
                    </div>

                    <div className="flex items-center justify-between gap-2">
                      <span className="font-latin-sans text-[10px] font-bold tracking-widest text-white/85 tabular-nums">
                        {toFa(idx + 1).padStart(2, '۰')}
                      </span>
                      <span className="w-7 h-7 rounded-full aqua-glass flex items-center justify-center text-[#0B1218] group-hover:bg-[#8CE0DC] group-hover:scale-110 transition-all duration-300 shadow-sm">
                        <Play className="w-3 h-3 fill-current" />
                      </span>
                    </div>
                  </div>

                  {/* Bottom Frosted Liquid Glass Capsule Dock */}
                  <div className="relative z-10 aqua-glass rounded-[16px] p-2 text-[#0B1218] flex items-center gap-2 group-hover:border-white transition-colors">
                    <div
                      className="w-8 h-8 rounded-full p-[2px] shrink-0 shadow-sm"
                      style={{
                        background: `conic-gradient(from 0deg, ${story.ringColor}, #8CE0DC, #C9A7FF, ${story.ringColor})`,
                      }}
                    >
                      <div className="w-full h-full rounded-full overflow-hidden border-[1.5px] border-white bg-white">
                        {story.coverImage && (
                          <img
                            src={story.coverImage}
                            alt=""
                            referrerPolicy="no-referrer"
                            className="w-full h-full object-cover"
                          />
                        )}
                      </div>
                    </div>

                    <div className="min-w-0 flex-1">
                      <h3 className="text-[11px] sm:text-xs font-black truncate group-hover:text-[#1D7E7A] transition-colors">
                        {story.title}
                      </h3>
                      <p className="text-[9.5px] text-[#0B1218]/70 truncate mt-0.5">
                        {story.subtitle} · {toFa(story.slides.length)} اسلاید
                      </p>
                    </div>

                    <ArrowLeft className="w-3 h-3 shrink-0 opacity-60 group-hover:opacity-100 group-hover:-translate-x-0.5 transition-all" />
                  </div>
                </div>
              </button>
            ))}
          </div>
        </div>
      </section>

      {/* 1. HERO: SHARP ARCHITECTURAL LAYOUT + FOCAL REFRACTIVE LIQUID GLASS LENS */}
      <section className="max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8 pt-4 pb-10">
        <div
          onPointerMove={(e) => {
            const rect = e.currentTarget.getBoundingClientRect();
            setPointer({
              x: Math.round(((e.clientX - rect.left) / rect.width) * 100),
              y: Math.round(((e.clientY - rect.top) / rect.height) * 100),
            });
          }}
          className="relative rounded-[36px] overflow-hidden min-h-[560px] flex items-center bg-[#0B1218] text-white shadow-2xl"
        >
          <img
            src={mood.scene}
            alt="صحنه آکوا گلس"
            referrerPolicy="no-referrer"
            className="absolute inset-0 w-full h-full object-cover opacity-80 transition-all duration-700"
          />
          <div
            className="absolute inset-0 transition-colors duration-700"
            style={{
              background:
                'linear-gradient(90deg, rgba(11,18,24,0.35) 0%, rgba(11,18,24,0.84) 100%)',
            }}
          />

          <div className="relative z-10 w-full p-6 sm:p-10 lg:p-14 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div className="lg:col-span-6 space-y-5">
              <div className="flex flex-wrap items-center gap-2 text-xs font-medium text-white/80">
                <Droplets className="w-4 h-4 text-[#8CE0DC]" />
                <span>تلاقی شفافیت آب و طراحی مینیمال</span>
                <span>·</span>
                <span style={{ color: mood.accent }}>{mood.label}</span>
              </div>

              <h1 className="text-3xl sm:text-5xl lg:text-[3.4rem] font-extralight leading-[1.18] text-balance">
                شفافیتِ هوشمند، <span className="font-extrabold">درخششِ پوستِ زنده</span>
              </h1>

              <p className="text-sm sm:text-base text-white/80 leading-relaxed max-w-lg">
                سرم‌های سبک هیالورونیک و رنگ‌های شفاف که جای سنگینی آرایش، رطوبت و لطافت طبیعی پوست را برجسته می‌کنند.
              </p>

              <div className="flex flex-wrap items-center gap-2 pt-1">
                {GLASS_CONFIG.moods.map((m, idx) => (
                  <button
                    key={m.id}
                    type="button"
                    onClick={() => setMoodIdx(idx)}
                    className={`h-9 px-3.5 rounded-full text-xs font-semibold transition-all border ${
                      idx === moodIdx
                        ? 'bg-white text-[#0B1218] border-white'
                        : 'bg-white/10 text-white border-white/25 hover:bg-white/20'
                    }`}
                  >
                    {m.label}
                  </button>
                ))}
              </div>

              <div className="flex flex-wrap gap-3 pt-2">
                <button
                  type="button"
                  onClick={() => navigateWithTransition(() => navigate('/glass/shop'))}
                  className="h-12 px-7 rounded-full bg-white text-[#0B1218] hover:bg-[#8CE0DC] text-sm font-bold flex items-center gap-2 transition-colors"
                >
                  <span>کاوش محصولات</span>
                  <ArrowLeft className="w-4 h-4" />
                </button>
                <button
                  type="button"
                  onClick={() => navigateWithTransition(() => navigate('/glass/quiz'))}
                  className="h-12 px-6 rounded-full border border-white/35 hover:bg-white/15 text-white text-sm font-semibold flex items-center gap-2 transition-colors"
                >
                  <Sparkles className="w-4 h-4 text-[#8CE0DC]" />
                  <span>قطره رنگ‌یاب</span>
                </button>
              </div>
            </div>

            {/* FOCAL LIQUID GLASS OPTICAL CAPSULE */}
            <div className="lg:col-span-6 flex items-center justify-center">
              <div
                className="aqua-glass rounded-[38px] p-6 sm:p-7 w-full max-w-lg relative overflow-hidden text-[#0B1218]"
                style={{
                  backdropFilter: `blur(${Math.round((refractionIntensity / 100) * 24)}px) saturate(165%)`,
                }}
              >
                <div
                  className="pointer-events-none absolute inset-1 rounded-[34px] border border-white/65 aqua-glass-refract"
                  style={{ opacity: refractionIntensity / 130 }}
                />
                <div
                  className="pointer-events-none absolute inset-0"
                  style={{
                    background: `radial-gradient(280px circle at ${pointer.x}% ${pointer.y}%, rgba(255,255,255,0.62), transparent 70%)`,
                  }}
                />

                <div className="relative z-10 flex items-center justify-between text-[11px] font-semibold mb-4">
                  <span>عدسی سه‌گانه درخشش شیشه‌ای</span>
                  <div className="flex items-center gap-2">
                    <span className="opacity-70">وضوح عدسی</span>
                    <input
                      type="range"
                      min={25}
                      max={100}
                      value={refractionIntensity}
                      onChange={(e) => setRefractionIntensity(Number(e.target.value))}
                      aria-label="تنظیم شفافیت عدسی شیشه‌ای"
                      className="w-20 accent-[#0B1218]"
                    />
                  </div>
                </div>

                <div className="relative z-10 grid grid-cols-3 gap-3 items-end">
                  {heroTrio.map((item, i) => (
                    <button
                      key={item.id}
                      type="button"
                      onClick={() =>
                        navigateWithTransition(() => navigate(`/glass/product/${item.id}`))
                      }
                      className={`group text-center space-y-2 p-3 rounded-2xl bg-white/85 hover:bg-white transition-all shadow-sm ${
                        i === 1 ? '-translate-y-2.5' : ''
                      }`}
                    >
                      <div className="aspect-square rounded-xl overflow-hidden bg-[#F6F8FA]">
                        <img
                          src={item.editorialImage || GENERATED_ASSETS.skincareSerum}
                          alt={item.name}
                          referrerPolicy="no-referrer"
                          className="w-full h-full object-cover"
                        />
                      </div>
                      <span className="block text-[11px] font-bold truncate">
                        {item.subCategory}
                      </span>
                    </button>
                  ))}
                </div>

                <div className="relative z-10 mt-4 pt-3 border-t border-white/70 flex items-center justify-between text-xs">
                  <span className="font-semibold">ست روزانه پوست شیشه‌ای</span>
                  <button
                    type="button"
                    onClick={() => {
                      heroTrio.forEach((p) => addToCart(p.id));
                      showToast('هر ۳ محصول پوست شیشه‌ای به سبد اضافه شد');
                    }}
                    className="h-8 px-3.5 rounded-full bg-[#0B1218] text-white text-[11px] font-bold hover:bg-[#2D9A95] transition-colors"
                  >
                    + افزودن هر سه
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* 2. CATEGORY GLASS LOOKBOOK (ALL 8 CATEGORIES) */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8 py-6 space-y-8">
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          {featuredCategories.map((cat) => (
            <button
              key={cat.id}
              type="button"
              onClick={() => navigateWithTransition(() => navigate(`/glass/shop?cat=${cat.id}`))}
              className="group relative aspect-[4/3.8] rounded-[28px] overflow-hidden text-right bg-[#0B1218] shadow-sm hover:-translate-y-1 transition-all duration-300"
            >
              <img
                src={cat.image}
                alt={cat.title}
                referrerPolicy="no-referrer"
                className="w-full h-full object-cover opacity-85 group-hover:scale-105 transition-transform duration-700"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-[#0B1218]/70 via-transparent to-transparent" />
              <div className="aqua-glass absolute bottom-3 inset-x-3 rounded-2xl p-3.5 text-[#0B1218]">
                <div className="flex items-center justify-between">
                  <h3 className="text-base font-extrabold">{cat.title}</h3>
                  <span className="text-[11px] font-bold opacity-75 tabular-nums">
                    {toFa(cat.count)} محصول
                  </span>
                </div>
                <p className="text-[11px] opacity-75 line-clamp-1 mt-0.5">{cat.subtitle}</p>
              </div>
            </button>
          ))}
        </div>

        <div className="flex flex-wrap gap-2 justify-center">
          {CATEGORIES.map((cat) => (
            <button
              key={cat.id}
              type="button"
              onClick={() => navigateWithTransition(() => navigate(`/glass/shop?cat=${cat.id}`))}
              className="bg-white border border-[#0B1218]/[0.08] hover:border-[#0B1218] hover:bg-[#0B1218] hover:text-white rounded-full px-5 py-2 text-xs font-semibold transition-colors"
            >
              {cat.title}
            </button>
          ))}
        </div>
      </section>

      {/* 3. FILTERABLE BEST SELLERS SHOWCASE (8 CARDS) */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8 py-10">
        <div className="flex flex-wrap items-end justify-between gap-4 mb-7">
          <div>
            <p className="text-xs text-[#2D9A95] font-semibold">فرمولاسیون سبک و تنفس‌پذیر</p>
            <h2 className="text-2xl sm:text-3xl font-light mt-0.5">
              محبوب‌ترین <span className="font-extrabold">انتخاب‌های آکوا</span>
            </h2>
          </div>

          <div className="flex flex-wrap items-center gap-2">
            {(
              [
                { id: 'all', label: 'همه منتخب‌ها' },
                { id: 'hydration', label: 'آبرسان و پوست' },
                { id: 'glow_lips', label: 'لب و گونه' },
                { id: 'eyes_scent', label: 'چشم و عطر' },
              ] as { id: GlassShelfTab; label: string }[]
            ).map((tab) => (
              <button
                key={tab.id}
                type="button"
                onClick={() => setShelfTab(tab.id)}
                className={`h-9 px-4 rounded-full text-xs font-semibold transition-all border ${
                  shelfTab === tab.id
                    ? 'bg-[#0B1218] text-white border-[#0B1218]'
                    : 'bg-white border-[#0B1218]/10 hover:border-[#0B1218]/35'
                }`}
              >
                {tab.label}
              </button>
            ))}
          </div>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          {shelfProducts.map((p) => (
            <GlassProductCard key={p.id} product={p} />
          ))}
        </div>
      </section>

      {/* 5. HYDRATION & GLASS-SKIN CURATED KITS */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8 py-10">
        <div className="flex flex-wrap items-end justify-between gap-4 mb-6">
          <div>
            <p className="text-xs text-[#2D9A95] font-semibold">پکیج‌های هماهنگ با تخفیف ویژه</p>
            <h2 className="text-2xl sm:text-3xl font-light mt-0.5">
              ست‌های <span className="font-extrabold">پوست شیشه‌ای و آبرسانی</span>
            </h2>
          </div>
          <button
            type="button"
            onClick={() => navigateWithTransition(() => navigate('/glass/routine'))}
            className="text-xs font-bold underline"
          >
            روتین‌ساز اختصاصی آکوا ←
          </button>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
          {GLASS_CONFIG.hydrationKits.map((kit) => {
            const kitItems = kit.productIds
              .map((pid) => PRODUCTS.find((p) => p.id === pid))
              .filter((p): p is NonNullable<typeof p> => Boolean(p));
            const rawSum = kitItems.reduce((sum, p) => sum + getEffectivePrice(p), 0);
            const kitPrice = Math.round(rawSum * (1 - kit.discountPercent / 100));

            return (
              <article
                key={kit.id}
                className="bg-white border border-[#0B1218]/[0.08] rounded-[30px] p-6 flex flex-col justify-between gap-5 shadow-[0_18px_42px_-24px_rgba(11,18,24,0.16)] hover:-translate-y-1 transition-all duration-300"
              >
                <div className="space-y-4">
                  <div className="flex items-center justify-between">
                    <span className="text-xs font-bold" style={{ color: kit.accent }}>
                      {kit.badge}
                    </span>
                    <span className="px-3 py-1 rounded-full bg-[#EFF7F7] text-[#0B1218] text-[11px] font-bold tabular-nums">
                      ٪{toFa(kit.discountPercent)} تخفیف ست
                    </span>
                  </div>

                  <div className="grid grid-cols-3 gap-2.5 bg-[#F6F8FA] p-3 rounded-2xl">
                    {kitItems.map((item) => (
                      <button
                        key={item.id}
                        type="button"
                        onClick={() =>
                          navigateWithTransition(() => navigate(`/glass/product/${item.id}`))
                        }
                        className="aspect-square rounded-xl overflow-hidden bg-white border border-black/[0.06] hover:scale-105 transition-transform"
                        title={item.name}
                      >
                        <img
                          src={item.editorialImage || GENERATED_ASSETS.skincareSerum}
                          alt={item.name}
                          referrerPolicy="no-referrer"
                          className="w-full h-full object-cover"
                        />
                      </button>
                    ))}
                  </div>

                  <div>
                    <h3 className="text-lg font-extrabold">{kit.title}</h3>
                    <p className="text-xs text-[#0B1218]/70 mt-1 leading-relaxed">{kit.subtitle}</p>
                  </div>
                </div>

                <div className="flex items-center justify-between pt-4 border-t border-[#0B1218]/[0.07]">
                  <div>
                    <span className="block text-[11px] line-through opacity-45 tabular-nums">
                      {formatToman(rawSum)}
                    </span>
                    <span className="text-base font-extrabold tabular-nums">
                      {formatToman(kitPrice)}
                    </span>
                  </div>
                  <button
                    type="button"
                    onClick={() => {
                      kitItems.forEach((p) => addToCart(p.id));
                      showToast(`${kit.title} به سبد خرید اضافه شد`);
                    }}
                    className="h-10 px-4 rounded-full bg-[#0B1218] hover:bg-[#2D9A95] text-white text-xs font-bold flex items-center gap-1.5 transition-colors"
                  >
                    <Plus className="w-3.5 h-3.5" />
                    <span>افزودن کل ست</span>
                  </button>
                </div>
              </article>
            );
          })}
        </div>
      </section>

      {/* 6. NEW SECTION: HORIZONTAL TRENDING & NEW ARRIVALS RAIL (8 CARDS) */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8 py-8">
        <div className="flex items-end justify-between mb-6">
          <div>
            <p className="text-xs text-[#2D9A95] font-semibold">تازه‌ترین فرمول‌های آزمایشگاه آکوا</p>
            <h2 className="text-2xl sm:text-3xl font-light mt-0.5">
              عرضه‌های جدید و <span className="font-extrabold">محصولات پرفروش</span>
            </h2>
          </div>
          <span className="text-xs opacity-55 hidden sm:inline">اسکرول افقی کنید ←</span>
        </div>

        <div className="flex gap-5 overflow-x-auto pb-4 snap-x snap-mandatory no-scrollbar">
          {newArrivals.map((p) => (
            <div key={p.id} className="w-[260px] sm:w-[290px] shrink-0 snap-start">
              <GlassProductCard product={p} />
            </div>
          ))}
        </div>
      </section>

      {/* 7. ADAPTIVE DARK LIQUID GLASS NIGHT CHAPTER */}
      <section className="max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8 py-8">
        <div className="relative rounded-[36px] overflow-hidden bg-[#0B1218] text-white p-7 sm:p-12">
          <img
            src={GENERATED_ASSETS.skincareSerum}
            alt="روتین شب آکوا"
            referrerPolicy="no-referrer"
            className="absolute inset-0 w-full h-full object-cover opacity-30"
          />
          <div className="relative z-10 space-y-8">
            <div className="flex flex-wrap items-end justify-between gap-4">
              <div>
                <p className="text-xs text-[#8CE0DC] flex items-center gap-1.5">
                  <Moon className="w-4 h-4" />
                  <span>شیشه تیره تطبیقی · روتین بازسازی شبانه</span>
                </p>
                <h2 className="text-2xl sm:text-4xl font-light mt-1">
                  مراقبت آرام <span className="font-extrabold">در طول خواب</span>
                </h2>
              </div>
              <button
                type="button"
                onClick={() => navigateWithTransition(() => navigate('/glass/routine'))}
                className="h-10 px-5 rounded-full bg-white text-[#0B1218] hover:bg-[#8CE0DC] text-xs font-bold transition-colors"
              >
                ساخت روتین شب شخصی
              </button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
              {nightProducts.map((np) => (
                <div key={np.id} className="aqua-glass-dark rounded-3xl p-5 flex items-center gap-4">
                  <button
                    type="button"
                    onClick={() => navigateWithTransition(() => navigate(`/glass/product/${np.id}`))}
                    className="w-20 h-20 rounded-2xl bg-white/10 overflow-hidden shrink-0"
                  >
                    <img
                      src={np.editorialImage || GENERATED_ASSETS.skincareSerum}
                      alt={np.name}
                      referrerPolicy="no-referrer"
                      className="w-full h-full object-cover"
                    />
                  </button>
                  <div className="flex-1 min-w-0 space-y-1.5">
                    <p className="text-[11px] text-[#8CE0DC]">{np.subCategory}</p>
                    <h3 className="text-sm font-bold truncate">{np.name}</h3>
                    <div className="flex items-center justify-between pt-1">
                      <span className="text-xs tabular-nums">
                        {formatToman(getEffectivePrice(np))}
                      </span>
                      <button
                        type="button"
                        onClick={() => addToCart(np.id)}
                        className="h-8 px-3.5 rounded-full bg-white text-[#0B1218] hover:bg-[#8CE0DC] text-[11px] font-bold transition-colors"
                      >
                        + سبد
                      </button>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* 8. NEW SECTION: 6 BRAND SPOTLIGHTS PORCELAIN GRID */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8 py-10">
        <div className="flex flex-wrap items-end justify-between gap-4 mb-6">
          <div>
            <p className="text-xs text-[#2D9A95] font-semibold">خانه‌های تخصصی همکار آرکا</p>
            <h2 className="text-2xl sm:text-3xl font-light mt-0.5">
              کاوش بر اساس <span className="font-extrabold">۶ برند کلکسیونی</span>
            </h2>
          </div>
          <button
            type="button"
            onClick={() => navigateWithTransition(() => navigate('/glass/shop'))}
            className="text-xs font-bold underline"
          >
            همه محصولات
          </button>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
          {GLASS_CONFIG.brandSpotlights.map((b) => {
            const count = PRODUCTS.filter((p) => p.brand === b.id).length;
            return (
              <button
                key={b.id}
                type="button"
                onClick={() =>
                  navigateWithTransition(() =>
                    navigate(`/glass/shop?brand=${encodeURIComponent(b.id)}`)
                  )
                }
                className="group bg-white border border-[#0B1218]/[0.07] hover:border-[#2D9A95] rounded-[26px] p-4 flex items-center gap-4 text-right shadow-[0_12px_30px_-22px_rgba(11,18,24,0.14)] hover:-translate-y-0.5 transition-all"
              >
                <div className="w-20 h-20 rounded-2xl overflow-hidden bg-[#EFF4F6] shrink-0">
                  <img
                    src={b.image}
                    alt={b.id}
                    referrerPolicy="no-referrer"
                    className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  />
                </div>
                <div className="min-w-0 flex-1 space-y-1">
                  <div className="flex items-center justify-between gap-2">
                    <span className="text-[11px] font-latin-sans" style={{ color: b.accent }}>
                      {b.latin}
                    </span>
                    <span className="text-[11px] opacity-55 tabular-nums">
                      {toFa(count)} محصول
                    </span>
                  </div>
                  <h3 className="text-base font-extrabold group-hover:text-[#2D9A95] transition-colors">
                    {b.id}
                  </h3>
                  <p className="text-xs opacity-70 truncate">{b.specialty}</p>
                </div>
              </button>
            );
          })}
        </div>
      </section>

      {/* 9. NEW SECTION: CUSTOMER REVIEWS WITH SKIN-TYPE FILTER ("تجربه واقعی مشتریان") */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8 py-10">
        <div className="bg-[#EAF2F4] border border-[#0B1218]/[0.06] rounded-[36px] p-6 sm:p-10 space-y-8">
          <div className="flex flex-wrap items-end justify-between gap-5">
            <div>
              <p className="text-xs text-[#2D9A95] font-bold">نظرات ثبت‌شده بر اساس نوع پوست</p>
              <h2 className="text-2xl sm:text-3xl font-light mt-1">
                تجربه واقعی <span className="font-extrabold">خریداران آکوا</span>
              </h2>
              <p className="text-xs text-[#0B1218]/65 mt-1.5 tabular-nums">
                میانگین امتیاز ۴.۹ ★ بر پایه بیش از ۱٬۸۰۰ نظر تاییدشده
              </p>
            </div>

            <div className="flex flex-wrap items-center gap-2">
              {(
                [
                  { id: 'all', label: 'همه انواع پوست' },
                  { id: 'خشک', label: 'پوست خشک' },
                  { id: 'چرب_مختلط', label: 'چرب و مختلط' },
                  { id: 'حساس', label: 'پوست حساس' },
                ] as { id: ReviewSkinFilter; label: string }[]
              ).map((filter) => (
                <button
                  key={filter.id}
                  type="button"
                  onClick={() => setReviewFilter(filter.id)}
                  className={`h-9 px-4 rounded-full text-xs font-semibold transition-all border ${
                    reviewFilter === filter.id
                      ? 'bg-[#0B1218] text-white border-[#0B1218]'
                      : 'bg-white border-black/10 hover:border-[#2D9A95]'
                  }`}
                >
                  {filter.label}
                </button>
              ))}
            </div>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            {curatedReviews.map(({ product, review }) => (
              <article
                key={`${product.id}-${review.id}`}
                className="bg-white border border-[#0B1218]/[0.07] rounded-[28px] p-5 flex flex-col justify-between gap-4 shadow-[0_14px_34px_-22px_rgba(11,18,24,0.14)]"
              >
                <div className="space-y-3">
                  <div className="flex items-center justify-between">
                    <Quote className="w-5 h-5 text-[#2D9A95]/65" />
                    <div className="flex items-center gap-0.5 text-[#E06E4B]">
                      {[...Array(review.rating)].map((_, i) => (
                        <Star key={i} className="w-3.5 h-3.5 fill-current" />
                      ))}
                    </div>
                  </div>
                  <p className="text-xs sm:text-[13px] leading-relaxed text-[#0B1218]/90 font-medium">
                    «{review.comment}»
                  </p>
                </div>

                <div className="space-y-3 pt-3 border-t border-[#0B1218]/[0.06]">
                  <div className="space-y-0.5 text-[11px]">
                    <div className="flex items-center justify-between gap-2">
                      <span className="font-extrabold">{review.author}</span>
                      <span className="text-[#2D9A95] font-semibold">خرید تاییدشده</span>
                    </div>
                    <p className="opacity-65">
                      پوست {review.skinType} · {review.skinTone}
                    </p>
                    {review.shadeBought && (
                      <p className="text-[10px] opacity-75">رنگ منتخب: {review.shadeBought}</p>
                    )}
                  </div>

                  <button
                    type="button"
                    onClick={() =>
                      navigateWithTransition(() => navigate(`/glass/product/${product.id}`))
                    }
                    className="w-full flex items-center gap-2.5 p-2 rounded-2xl bg-[#F6F8FA] hover:bg-[#0B1218] hover:text-white transition-colors text-right"
                  >
                    <img
                      src={product.editorialImage || GENERATED_ASSETS.skincareSerum}
                      alt={product.name}
                      referrerPolicy="no-referrer"
                      className="w-10 h-10 rounded-xl object-cover shrink-0"
                    />
                    <div className="min-w-0 flex-1">
                      <span className="block text-[11px] font-bold truncate">{product.name}</span>
                      <span className="block text-[10px] opacity-65">مشاهده محصول ←</span>
                    </div>
                  </button>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* 10. NEW SECTION: REAL SKIN GALLERY (UGC LOOKBOOK) */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8 py-8">
        <div className="flex items-end justify-between mb-6">
          <div>
            <p className="text-xs text-[#2D9A95] font-semibold">گالری شفافیت بدون فیلتر</p>
            <h2 className="text-2xl sm:text-3xl font-light mt-0.5">
              درخشش آکوا <span className="font-extrabold">روی پوست شما</span>
            </h2>
          </div>
          <button
            type="button"
            onClick={() => navigateWithTransition(() => navigate('/glass/journal'))}
            className="text-xs font-bold underline"
          >
            گالری کامل ←
          </button>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          {UGC_POSTS.map((post) => {
            const linkedProduct = PRODUCTS.find((p) => p.id === post.productIds[0]);
            return (
              <article
                key={post.id}
                className="bg-white border border-[#0B1218]/[0.07] rounded-[28px] overflow-hidden flex flex-col justify-between shadow-[0_14px_34px_-22px_rgba(11,18,24,0.14)]"
              >
                <div className="aspect-[4/4.2] relative overflow-hidden">
                  <img
                    src={post.image}
                    alt={post.authorName}
                    referrerPolicy="no-referrer"
                    className="w-full h-full object-cover"
                  />
                  <span className="aqua-glass absolute top-3 right-3 px-3 py-1 rounded-full text-[11px] font-bold text-[#0B1218]">
                    {post.handle}
                  </span>
                </div>
                <div className="p-4 space-y-2">
                  <p className="text-[11px] opacity-60">
                    {post.authorName} · پوست {post.skinType}
                  </p>
                  <p className="text-xs font-medium leading-relaxed line-clamp-2">{post.caption}</p>
                  {linkedProduct && (
                    <button
                      type="button"
                      onClick={() =>
                        navigateWithTransition(() =>
                          navigate(`/glass/product/${linkedProduct.id}`)
                        )
                      }
                      className="w-full h-9 rounded-xl bg-[#EFF4F6] hover:bg-[#0B1218] hover:text-white text-[11px] font-bold flex items-center justify-between px-3 transition-colors"
                    >
                      <span className="truncate">خرید: {post.shadeName}</span>
                      <ArrowLeft className="w-3.5 h-3.5 shrink-0" />
                    </button>
                  )}
                </div>
              </article>
            );
          })}
        </div>
      </section>

      {/* 11. CRISP MATTE JOURNAL & TRUST BAR */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8 py-10 space-y-10">
        <div className="flex items-end justify-between">
          <h2 className="text-2xl sm:text-3xl font-light">
            مجله <span className="font-extrabold">علم و شفافیت پوست</span>
          </h2>
          <button
            type="button"
            onClick={() => navigateWithTransition(() => navigate('/glass/journal'))}
            className="text-xs font-bold underline"
          >
            همه مقالات
          </button>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
          {JOURNAL_ARTICLES.map((art) => (
            <article
              key={art.id}
              onClick={() => navigateWithTransition(() => navigate('/glass/journal'))}
              className="cursor-pointer bg-white border border-[#0B1218]/[0.07] rounded-3xl overflow-hidden hover:-translate-y-1 transition-all shadow-[0_14px_34px_-22px_rgba(11,18,24,0.12)]"
            >
              <div className="aspect-[16/10] overflow-hidden">
                <img
                  src={art.image}
                  alt={art.title}
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover"
                />
              </div>
              <div className="p-5 space-y-1.5">
                <p className="text-[11px] text-[#0B1218]/55">
                  {art.category} · {toFa(art.readMinutes)} دقیقه
                </p>
                <h3 className="text-sm sm:text-base font-bold leading-snug">{art.title}</h3>
                <p className="text-xs text-[#0B1218]/70 line-clamp-2">{art.excerpt}</p>
              </div>
            </article>
          ))}
        </div>

        <div className="bg-white border border-[#0B1218]/[0.07] rounded-3xl p-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 text-center">
          {[
            { icon: ShieldCheck, title: 'اصالت تضمین‌شده', sub: 'کد رهگیری و سری ساخت' },
            { icon: Truck, title: 'ارسال سریع', sub: 'تهران همان روز' },
            { icon: Gift, title: 'بسته‌بندی هدیه', sub: 'جعبه شفاف و کارت' },
            { icon: RotateCcw, title: 'مرجوعی ۷ روزه', sub: 'در شرایط پلمب' },
            { icon: CheckCircle2, title: 'پرداخت درب منزل', sub: 'تهران و کرج' },
          ].map((item) => (
            <div key={item.title} className="flex flex-col items-center gap-1.5">
              <item.icon className="w-5 h-5 text-[#2D9A95]" />
              <span className="text-xs font-bold">{item.title}</span>
              <span className="text-[11px] opacity-65">{item.sub}</span>
            </div>
          ))}
        </div>
      </section>
    </div>
  );
};
