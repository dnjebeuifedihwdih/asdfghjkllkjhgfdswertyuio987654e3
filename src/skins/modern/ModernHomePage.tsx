import React, { useEffect, useMemo, useRef, useState } from 'react';
import gsap from 'gsap';
import {
  ArrowLeft,
  CheckCircle2,
  Gift,
  Moon,
  Plus,
  Quote,
  RotateCcw,
  ShieldCheck,
  Sparkles,
  Star,
  Sun,
  Truck,
} from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { CATEGORIES, JOURNAL_ARTICLES, PRODUCTS, STORIES, UGC_POSTS } from '../../core/catalog';
import { SeoManager } from '../../core/components/SeoManager';
import { GENERATED_ASSETS } from '../../core/media';
import { getEffectivePrice } from '../../core/shopEngine';
import { useArkaStore } from '../../core/store';
import { formatToman, navigateWithTransition, toFa } from '../../core/utils';
import { MODERN_CONFIG } from './config';
import { ModernProductCard } from './ModernProductCard';

type ShelfFilter = 'all' | 'lips_face' | 'skincare' | 'eyes_fragrance';
type RoutineMode = 'morning' | 'night';

export const ModernHomePage: React.FC = () => {
  const navigate = useNavigate();
  const [heroShadeIdx, setHeroShadeIdx] = useState(0);
  const [shelfFilter, setShelfFilter] = useState<ShelfFilter>('all');
  const [routineMode, setRoutineMode] = useState<RoutineMode>('morning');
  const [activeRoutineStep, setActiveRoutineStep] = useState(0);
  const [activeLookbookIdx, setActiveLookbookIdx] = useState(0);
  const rootRef = useRef<HTMLDivElement>(null);

  const openStoryGroup = useArkaStore((s) => s.openStoryGroup);
  const addToCart = useArkaStore((s) => s.addToCart);
  const showToast = useArkaStore((s) => s.showToast);

  const activeHero = MODERN_CONFIG.heroShades[heroShadeIdx];
  const heroProduct = PRODUCTS.find((p) => p.id === activeHero.productId) ?? PRODUCTS[0];

  const shelfProducts = useMemo(() => {
    if (shelfFilter === 'lips_face') {
      return PRODUCTS.filter((p) => p.category === 'lips' || p.category === 'face').slice(0, 8);
    }
    if (shelfFilter === 'skincare') {
      return PRODUCTS.filter((p) => p.category === 'skincare' || p.category === 'sets').slice(0, 8);
    }
    if (shelfFilter === 'eyes_fragrance') {
      return PRODUCTS.filter((p) => p.category === 'eyes' || p.category === 'fragrance').slice(0, 8);
    }
    return PRODUCTS.filter((p) => p.isBestSeller || p.salePrice || p.isNew).slice(0, 8);
  }, [shelfFilter]);

  const newArrivals = useMemo(
    () => PRODUCTS.filter((p) => p.isNew || p.isBestSeller || p.salePrice).slice(0, 10),
    []
  );

  const highlightedReviews = useMemo(() => {
    const pickIds = ['lip-velvet-01', 'skin-serum-01', 'face-blush-03', 'frag-saffron-01'];
    return pickIds
      .map((id, idx) => {
        const product = PRODUCTS.find((p) => p.id === id);
        if (!product || product.reviews.length === 0) return null;
        return {
          product,
          review: product.reviews[0],
          tiltClass: idx % 2 === 0 ? 'lg:-rotate-2' : 'lg:rotate-2',
        };
      })
      .filter((item): item is NonNullable<typeof item> => item !== null);
  }, []);

  useEffect(() => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) return;

    const ctx = gsap.context(() => {
      gsap.fromTo(
        '.mod-stagger',
        { y: 18, opacity: 0 },
        {
          y: 0,
          opacity: 1,
          duration: 0.55,
          stagger: 0.07,
          ease: 'power3.out',
          clearProps: 'transform,opacity',
        }
      );
    }, rootRef);
    return () => ctx.revert();
  }, [heroShadeIdx]);

  const routineModesData = {
    morning: [
      {
        num: '۰۱',
        period: 'پاک‌سازی ملایم',
        title: 'ژل شستشوی آمینو با pH ۵.۵',
        desc: 'پوست را بدون ایجاد احساس کشیدگی تمیز کرده و تعادل سد رطوبتی را برای جذب سرم آماده می‌کند.',
        ingredient: 'سورفکتانت آمینو نارگیل + عصاره سنتلا',
        product: PRODUCTS.find((p) => p.id === 'skin-cleanser-04') ?? PRODUCTS[0],
        surface: '#EEF6F5',
      },
      {
        num: '۰۲',
        period: 'آبرسانی سه‌لایه',
        title: 'سرم هیالورونیک و پپتید ۳ بعدی',
        desc: 'سه وزن مولکولی هیالورونیک اسید به همراه ویتامین B5 رطوبت را در لایه‌های سطحی پوست قفل می‌کنند.',
        ingredient: 'هیالورونیک ۲٪ + پانتنول ۳٪ + تری‌پپتید',
        product: PRODUCTS.find((p) => p.id === 'skin-serum-01') ?? PRODUCTS[0],
        surface: '#F4F1FA',
      },
      {
        num: '۰۳',
        period: 'محافظت نامرئی',
        title: 'ضدآفتاب فلوئید آکوا SPF50',
        desc: 'بافت فوق‌سبک بدون کوچک‌ترین رد سفیدی که در ۵ ثانیه جذب شده و پایه بی‌نقصی زیر آرایش می‌سازد.',
        ingredient: 'فیلتر طیف وسیع + نیاسینامید',
        product: PRODUCTS.find((p) => p.id === 'skin-sunscreen-03') ?? PRODUCTS[0],
        surface: '#FBF3EC',
      },
    ],
    night: [
      {
        num: '۰۱',
        period: 'پاک‌سازی آرایش روز',
        title: 'ژل شستشوی آمینو و بابونه',
        desc: 'آلودگی‌ها و باقی‌مانده ضدآفتاب را به نرمی بدون آسیب به سد چربی طبیعی پاک می‌کند.',
        ingredient: 'عصاره بابونه + سورفکتانت گیاهی',
        product: PRODUCTS.find((p) => p.id === 'skin-cleanser-04') ?? PRODUCTS[0],
        surface: '#EEF6F5',
      },
      {
        num: '۰۲',
        period: 'تغذیه سد رطوبتی',
        title: 'کرم ابری سرامید و جو دوسر',
        desc: 'با ۵ سرامید هم‌جنس پوست، رطوبت شبانه را حفظ کرده و التهاب و خشکی روز را آرام می‌سازد.',
        ingredient: 'سرامید NP + عصاره جو دوسر',
        product: PRODUCTS.find((p) => p.id === 'skin-cream-02') ?? PRODUCTS[0],
        surface: '#F5EFE9',
      },
      {
        num: '۰۳',
        period: 'درخشش صبحگاهی',
        title: 'ماسک شب رز کاشان و نیاسینامید',
        desc: 'بافت ژل-کرم خنک بدون لک روی بالش که پوست را تا صبح نرم، پرطراوت و روشن نگه می‌دارد.',
        ingredient: 'نیاسینامید ۵٪ + عصاره رز محمدی',
        product: PRODUCTS.find((p) => p.id === 'skin-mask-05') ?? PRODUCTS[0],
        surface: '#FDF1F4',
      },
    ],
  };

  const currentRoutineSteps = routineModesData[routineMode];
  const activeStepItem = currentRoutineSteps[activeRoutineStep] ?? currentRoutineSteps[0];

  const featuredCategories = [
    { ...CATEGORIES[0], count: 5, image: GENERATED_ASSETS.velvetLipstick, tilt: 'lg:-rotate-2' },
    { ...CATEGORIES[3], count: 5, image: GENERATED_ASSETS.skincareSerum, tilt: 'lg:rotate-1' },
    { ...CATEGORIES[2], count: 6, image: GENERATED_ASSETS.foundationStudio, tilt: 'lg:-rotate-1' },
    { ...CATEGORIES[4], count: 4, image: GENERATED_ASSETS.botanicalFragrance, tilt: 'lg:rotate-2' },
  ];

  const polaroidTilts = ['-rotate-2', 'rotate-2', '-rotate-1'];

  return (
    <div ref={rootRef} className="overflow-x-clip">
      <SeoManager
        title="آرکا بیوتی | استودیو مدرن لوازم آرایشی و مراقبت از پوست"
        description="تجربه مدرن و جسورانه آرکا بیوتی: کلاژ ادیتوریال، انتخاب رنگ هوشمند، ست‌های ترکیبی، روتین‌های صبح و شب و گالری محصولات."
      />

      {/* 1. ASYMMETRIC TILTED COLLAGE HERO */}
      <section
        className="relative -mt-20 pt-24 pb-14 lg:pb-20 border-b border-black/[0.07] transition-colors duration-700"
        style={{ backgroundColor: activeHero.surface }}
      >
        <div
          className="pointer-events-none absolute inset-0 transition-all duration-700"
          style={{
            background: `radial-gradient(60% 60% at 22% 35%, ${activeHero.tintGlow}, transparent 70%)`,
          }}
        />

        <div className="relative z-10 max-w-[1440px] mx-auto px-4 lg:px-10 py-6 lg:py-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          {/* Editorial Copy & Shade Switcher */}
          <div className="lg:col-span-6 space-y-6">
            <div className="mod-stagger inline-flex items-center gap-3 px-4 py-1.5 rounded-full bg-white/85 border border-black/[0.07] text-xs text-[#17120F]/75 shadow-sm">
              <span className="font-bold" style={{ color: activeHero.accentText }}>
                کالکشن استودیو آرکا
              </span>
              <span aria-hidden="true">·</span>
              <span className="font-latin-sans">{activeHero.latin}</span>
            </div>

            <h1 className="mod-stagger text-4xl sm:text-5xl lg:text-[3.7rem] font-black leading-[1.12] tracking-tight text-balance">
              {activeHero.headline}
            </h1>

            <p className="mod-stagger text-sm sm:text-base text-[#17120F]/75 leading-relaxed max-w-xl">
              {activeHero.subheadline}
            </p>

            {/* Sleek Shade Selector Pills */}
            <div className="mod-stagger space-y-2.5 pt-1">
              <p className="text-xs font-semibold text-[#17120F]/60">انتخاب حال‌وهوا و رنگ شاخص:</p>
              <div className="flex flex-wrap gap-2.5">
                {MODERN_CONFIG.heroShades.map((sh, idx) => {
                  const active = idx === heroShadeIdx;
                  return (
                    <button
                      key={sh.id}
                      type="button"
                      onClick={() => setHeroShadeIdx(idx)}
                      className={`h-11 px-4 rounded-full border flex items-center gap-2.5 text-xs font-bold transition-all ${
                        active
                          ? 'bg-[#17120F] text-white border-[#17120F] shadow-md'
                          : 'bg-white/90 text-[#17120F] border-black/10 hover:border-black/30'
                      }`}
                    >
                      <span
                        className="w-4 h-4 rounded-full border border-white/60 shrink-0"
                        style={{ backgroundColor: sh.hex }}
                      />
                      <span>{sh.name}</span>
                    </button>
                  );
                })}
              </div>
            </div>

            <div className="mod-stagger flex flex-wrap items-center gap-3 pt-2">
              <button
                type="button"
                onClick={() =>
                  navigateWithTransition(() => navigate(`/modern/product/${heroProduct.id}`))
                }
                className="h-12 px-7 rounded-full text-white font-bold text-sm transition-transform hover:-translate-y-0.5 flex items-center gap-2 shadow-lg"
                style={{ backgroundColor: activeHero.hex }}
              >
                <span>خرید {heroProduct.subCategory} ستاره</span>
                <ArrowLeft className="w-4 h-4" />
              </button>

              <button
                type="button"
                onClick={() => navigateWithTransition(() => navigate('/modern/quiz'))}
                className="h-12 px-6 rounded-full bg-white border border-black/10 text-sm font-bold hover:border-black/30 transition-colors flex items-center gap-2"
              >
                <Sparkles className="w-4 h-4" style={{ color: activeHero.hex }} />
                <span>آزمون کشف رنگ</span>
              </button>
            </div>

            {/* Clean Proof Metric Cards */}
            <div className="mod-stagger pt-4 grid grid-cols-3 gap-3 max-w-lg text-xs">
              <div className="bg-white/85 rounded-2xl p-3 border border-black/[0.06] shadow-sm">
                <p className="font-black text-base tabular-nums">٪۱۰۰ وگان</p>
                <p className="text-[11px] opacity-65 mt-0.5">بدون تست حیوانی</p>
              </div>
              <div className="bg-white/85 rounded-2xl p-3 border border-black/[0.06] shadow-sm">
                <p className="font-black text-base tabular-nums">۴.۹ ★</p>
                <p className="text-[11px] opacity-65 mt-0.5">رضایت خریداران</p>
              </div>
              <div className="bg-white/85 rounded-2xl p-3 border border-black/[0.06] shadow-sm">
                <p className="font-black text-base">همان روز</p>
                <p className="text-[11px] opacity-65 mt-0.5">اکسپرس تهران</p>
              </div>
            </div>
          </div>

          {/* Stacked Tilted 2D Photo Collage */}
          <div className="lg:col-span-6 relative py-4">
            <div className="relative max-w-[540px] mx-auto">
              {/* Background Angled Secondary Card */}
              <div className="hidden sm:block absolute -top-5 -left-4 w-48 h-60 rounded-[32px] overflow-hidden border-4 border-white shadow-xl rotate-6 bg-white z-0">
                <img
                  src={activeHero.secondaryImage}
                  alt={activeHero.name}
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover"
                />
              </div>

              {/* Rotating 2D Studio Seal SVG */}
              <div
                aria-hidden="true"
                className="hidden sm:flex absolute -top-8 -right-6 z-20 w-24 h-24 rounded-full bg-white border border-black/10 shadow-lg items-center justify-center -rotate-12"
              >
                <div className="text-center leading-tight">
                  <span className="block text-[10px] font-black" style={{ color: activeHero.accentText }}>
                    FORMULA
                  </span>
                  <span className="block text-xs font-black text-[#17120F]">پوستِ زنده</span>
                  <span className="block text-[10px] opacity-55 tabular-nums">۱۴۰۳</span>
                </div>
              </div>

              {/* Primary Tilted Editorial Photo Frame */}
              <div className="relative z-10 aspect-[4/3.7] rounded-[38px] overflow-hidden border-[5px] border-white shadow-[0_34px_75px_-24px_rgba(23,18,15,0.28)] bg-white -rotate-2 hover:rotate-0 transition-transform duration-500">
                <img
                  src={activeHero.image}
                  alt={activeHero.headline}
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover transition-all duration-700"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent pointer-events-none" />
              </div>

              {/* Tilted Floating Spotlight Product Card */}
              <div className="mod-stagger relative sm:absolute -bottom-6 right-2 sm:right-6 z-20 mt-4 sm:mt-0 bg-white/95 backdrop-blur-xl border border-black/[0.08] rounded-[28px] p-3.5 shadow-[0_22px_50px_-15px_rgba(23,18,15,0.24)] flex items-center gap-3.5 max-w-[320px] rotate-2 hover:rotate-0 transition-transform duration-300">
                <div className="w-16 h-16 rounded-2xl bg-[#F7F3EE] shrink-0 overflow-hidden">
                  <img
                    src={heroProduct.editorialImage || activeHero.image}
                    alt={heroProduct.name}
                    referrerPolicy="no-referrer"
                    className="w-full h-full object-cover"
                  />
                </div>
                <div className="min-w-0 flex-1">
                  <p className="text-[11px] font-bold" style={{ color: activeHero.accentText }}>
                    {activeHero.name}
                  </p>
                  <p className="text-xs font-extrabold truncate mt-0.5">{heroProduct.name}</p>
                  <div className="flex items-center justify-between gap-2 mt-1.5">
                    <span className="text-xs font-black tabular-nums">
                      {formatToman(getEffectivePrice(heroProduct))}
                    </span>
                    <button
                      type="button"
                      onClick={() => addToCart(heroProduct.id, activeHero.shadeId)}
                      className="h-7 px-3 rounded-full bg-[#17120F] hover:bg-[#C82854] text-white text-[11px] font-bold transition-colors"
                    >
                      + سبد
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* 2. CRISS-CROSS SLANTED KINETIC RIBBONS */}
      <section aria-label="تعهدات استودیو آرکا" className="relative py-8 my-2 overflow-hidden">
        <div className="bg-[#C82854] text-white py-3 rotate-1 shadow-md">
          <div className="animate-marquee-rtl flex items-center gap-10 text-xs font-bold tracking-wide whitespace-nowrap">
            {[...Array(2)].map((_, repeatIdx) => (
              <div key={repeatIdx} className="flex items-center gap-10 px-4">
                <span>رنگ‌های مهندسی‌شده برای تناژ پوست ایرانی</span>
                <span>✦</span>
                <span>تضمین کتبی اصالت با کد سری ساخت</span>
                <span>✦</span>
                <span>بسته‌بندی هدیه مومی و کارت اختصاصی</span>
                <span>✦</span>
                <span>مشاوره رایگان شید پیش از خرید</span>
                <span>✦</span>
              </div>
            ))}
          </div>
        </div>

        <div className="bg-[#17120F] text-[#FBF8F4] py-3 -rotate-1 -mt-2 shadow-lg">
          <div className="animate-marquee-rtl flex items-center gap-10 text-xs font-medium tracking-wide whitespace-nowrap">
            {[...Array(2)].map((_, repeatIdx) => (
              <div key={repeatIdx} className="flex items-center gap-10 px-4">
                <span>فرمولاسیون وگان و بدون تست حیوانی</span>
                <span className="text-[#E87358]">·</span>
                <span>ارسال اکسپرس همان روز تهران</span>
                <span className="text-[#E87358]">·</span>
                <span>مرجوعی آسان تا ۷ روز</span>
                <span className="text-[#E87358]">·</span>
                <span>کد ۱۰٪ اولین خرید: ARKA10</span>
                <span className="text-[#E87358]">·</span>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* 3. INTERACTIVE STAGGERED STORIES RAIL */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-10 pt-6 pb-4">
        <div className="flex items-center justify-between mb-5">
          <div>
            <span className="text-xs font-bold text-[#C82854]">داستان‌های تعاملی امروز</span>
            <h2 className="text-xl sm:text-2xl font-black tracking-tight mt-0.5">آموزش سریع و پشت صحنه استودیو</h2>
          </div>
          <span className="text-[11px] text-[#17120F]/55 hidden sm:inline">روی هر کارت کلیک کنید</span>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 py-2">
          {STORIES.map((story, idx) => (
            <button
              key={story.id}
              type="button"
              onClick={() => openStoryGroup(idx)}
              className="group flex items-center gap-3.5 p-3 rounded-[26px] bg-white border border-black/[0.08] hover:border-[#17120F] shadow-sm hover:shadow-md transition-all duration-300"
            >
              <div
                className="w-16 h-16 rounded-2xl p-[2.5px] shrink-0 transition-transform group-hover:scale-105"
                style={{ background: `linear-gradient(135deg, ${story.ringColor}, #E87358)` }}
              >
                <div className="w-full h-full rounded-[14px] overflow-hidden border-2 border-white bg-white">
                  {story.coverImage && (
                    <img
                      src={story.coverImage}
                      alt={story.title}
                      referrerPolicy="no-referrer"
                      className="w-full h-full object-cover"
                    />
                  )}
                </div>
              </div>
              <div className="text-right min-w-0 flex-1">
                <span className="block text-sm font-extrabold truncate group-hover:text-[#C82854] transition-colors">
                  {story.title}
                </span>
                <span className="block text-xs opacity-60 truncate mt-0.5">{story.subtitle}</span>
              </div>
              <ArrowLeft className="w-4 h-4 opacity-40 group-hover:opacity-100 transition-opacity shrink-0" />
            </button>
          ))}
        </div>
      </section>

      {/* 4. FILTERABLE BEST-SELLERS SHOWCASE (8 CARDS GRID) */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-10 py-12">
        <div className="flex flex-wrap items-end justify-between gap-5 mb-8">
          <div>
            <p className="text-xs font-bold text-[#C82854]">ویترین پرفروش‌های آتلیه</p>
            <h2 className="text-2xl sm:text-3xl font-black tracking-tight mt-1">
              محبوب‌ترین فرمول‌های انتخاب‌شده
            </h2>
          </div>

          <div className="flex flex-wrap items-center gap-2">
            {(
              [
                { id: 'all', label: 'همه برگزیده‌ها' },
                { id: 'lips_face', label: 'آرایش لب و صورت' },
                { id: 'skincare', label: 'مراقبت از پوست و ست' },
                { id: 'eyes_fragrance', label: 'چشم و عطر' },
              ] as { id: ShelfFilter; label: string }[]
            ).map((tab) => (
              <button
                key={tab.id}
                type="button"
                onClick={() => setShelfFilter(tab.id)}
                className={`h-10 px-4 rounded-full text-xs font-bold transition-all ${
                  shelfFilter === tab.id
                    ? 'bg-[#17120F] text-white shadow-sm'
                    : 'bg-white border border-black/10 text-[#17120F]/80 hover:border-black/30'
                }`}
              >
                {tab.label}
              </button>
            ))}
          </div>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          {shelfProducts.map((product) => (
            <ModernProductCard key={product.id} product={product} />
          ))}
        </div>

        <div className="mt-8 flex justify-center">
          <button
            type="button"
            onClick={() => navigateWithTransition(() => navigate('/modern/shop'))}
            className="h-12 px-8 rounded-full bg-white border border-black/15 hover:bg-[#17120F] hover:text-white text-sm font-bold flex items-center gap-2 transition-colors shadow-sm"
          >
            <span>مشاهده هر ۳۰ محصول در فروشگاه</span>
            <ArrowLeft className="w-4 h-4" />
          </button>
        </div>
      </section>

      {/* 5. NEW SECTION: TILTED COMBO BUNDLE STUDIO (1-CLICK ADD SETS) */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-10 py-10">
        <div className="flex flex-wrap items-end justify-between gap-4 mb-8">
          <div>
            <p className="text-xs font-bold text-[#C82854]">ست‌های ترکیبی با صرفه‌جویی ویژه</p>
            <h2 className="text-2xl sm:text-3xl font-black tracking-tight mt-1">
              کالکشن‌های جفت‌شده آرایشگران آرکا
            </h2>
          </div>
          <button
            type="button"
            onClick={() => navigateWithTransition(() => navigate('/modern/routine'))}
            className="text-xs font-bold underline underline-offset-4 hover:text-[#C82854]"
          >
            ساخت ست هدیه اختصاصی ←
          </button>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-3 gap-7">
          {MODERN_CONFIG.combos.map((combo) => {
            const items = combo.productIds
              .map((pid) => PRODUCTS.find((p) => p.id === pid))
              .filter((p): p is NonNullable<typeof p> => Boolean(p));
            const rawTotal = items.reduce((sum, p) => sum + getEffectivePrice(p), 0);
            const bundleTotal = Math.round(rawTotal * (1 - combo.discountPercent / 100));

            return (
              <article
                key={combo.id}
                style={{ backgroundColor: combo.surface }}
                className="rounded-[34px] border border-black/[0.08] p-6 flex flex-col justify-between gap-6 shadow-[0_22px_55px_-25px_rgba(23,18,15,0.18)] hover:-translate-y-1 transition-all duration-300"
              >
                <div className="space-y-4">
                  <div className="flex items-center justify-between gap-2">
                    <span
                      className="text-xs font-extrabold"
                      style={{ color: combo.accent }}
                    >
                      {combo.badge}
                    </span>
                    <span className="px-3 py-1 rounded-full bg-white text-xs font-black tabular-nums shadow-sm">
                      ٪{toFa(combo.discountPercent)} تخفیف ست
                    </span>
                  </div>

                  {/* Stacked Tilted Mini Product Photos */}
                  <div className="flex items-center justify-center py-4">
                    {items.map((prod, i) => (
                      <button
                        key={prod.id}
                        type="button"
                        onClick={() =>
                          navigateWithTransition(() => navigate(`/modern/product/${prod.id}`))
                        }
                        title={prod.name}
                        className={`w-24 h-28 sm:w-28 sm:h-32 rounded-[22px] overflow-hidden border-4 border-white shadow-lg bg-white transition-transform hover:scale-105 hover:z-20 ${
                          i === 0
                            ? '-rotate-6 -ml-4 z-10'
                            : i === 1
                              ? 'rotate-3 z-20'
                              : '-rotate-3 -mr-4 z-10'
                        }`}
                      >
                        <img
                          src={prod.editorialImage || GENERATED_ASSETS.luxuryGiftSet}
                          alt={prod.name}
                          referrerPolicy="no-referrer"
                          className="w-full h-full object-cover"
                        />
                      </button>
                    ))}
                  </div>

                  <div className="space-y-1.5">
                    <h3 className="text-xl font-black leading-snug">{combo.title}</h3>
                    <p className="text-xs text-[#17120F]/75 leading-relaxed">{combo.subtitle}</p>
                  </div>

                  <ul className="space-y-1.5 pt-1">
                    {items.map((item) => (
                      <li key={item.id} className="text-xs flex items-center justify-between gap-2 bg-white/75 rounded-xl px-3 py-1.5">
                        <span className="truncate font-semibold">{item.name}</span>
                        <span className="text-[11px] opacity-65 shrink-0">{item.subCategory}</span>
                      </li>
                    ))}
                  </ul>
                </div>

                <div className="flex items-center justify-between gap-3 pt-4 border-t border-black/[0.08]">
                  <div>
                    <span className="block text-[11px] line-through opacity-50 tabular-nums">
                      {formatToman(rawTotal)}
                    </span>
                    <span className="text-base font-black tabular-nums">
                      {formatToman(bundleTotal)}
                    </span>
                  </div>
                  <button
                    type="button"
                    onClick={() => {
                      items.forEach((p) => addToCart(p.id));
                      showToast(`${combo.title} به سبد خرید اضافه شد`);
                    }}
                    className="h-11 px-5 rounded-full bg-[#17120F] hover:bg-[#C82854] text-white text-xs font-bold flex items-center gap-1.5 transition-colors whitespace-nowrap"
                  >
                    <Plus className="w-4 h-4" />
                    <span>افزودن کل ست</span>
                  </button>
                </div>
              </article>
            );
          })}
        </div>
      </section>

      {/* 6. ASYMMETRIC TILTED CATEGORY LOOKBOOK (ALL 8 CATEGORIES) */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-10 py-12">
        <div className="flex flex-wrap items-end justify-between gap-4 mb-8">
          <div>
            <p className="text-xs font-bold text-[#C82854]">دنیای محصولات آرکا</p>
            <h2 className="text-2xl sm:text-3xl font-black tracking-tight mt-1">
              انتخاب بر اساس دسته‌بندی و بافت
            </h2>
          </div>
          <button
            type="button"
            onClick={() => navigateWithTransition(() => navigate('/modern/shop'))}
            className="text-xs font-bold underline underline-offset-4 hover:text-[#C82854]"
          >
            مشاهده کل کاتالوگ (۳۰ محصول)
          </button>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          {featuredCategories.map((cat) => (
            <button
              key={cat.id}
              type="button"
              onClick={() => navigateWithTransition(() => navigate(`/modern/shop?cat=${cat.id}`))}
              className="group relative aspect-[4/4.5] rounded-[32px] overflow-hidden text-right bg-[#17120F] border-4 border-white shadow-lg hover:-translate-y-1 transition-all duration-300"
            >
              <img
                src={cat.image}
                alt={cat.title}
                referrerPolicy="no-referrer"
                className="w-full h-full object-cover opacity-85 group-hover:scale-105 transition-transform duration-700"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent" />
              <div className="absolute bottom-5 inset-x-5 text-white space-y-1">
                <p className="font-classic-latin italic text-xs text-white/75">{cat.latinTitle}</p>
                <div className="flex items-center justify-between">
                  <h3 className="text-xl font-black">{cat.title}</h3>
                  <span className="text-xs text-white/85 tabular-nums">{toFa(cat.count)} محصول</span>
                </div>
                <p className="text-xs text-white/75 line-clamp-1">{cat.subtitle}</p>
              </div>
            </button>
          ))}
        </div>

        {/* Remaining 4 Category Cards */}
        <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-7">
          {CATEGORIES.filter((c) => !featuredCategories.some((fc) => fc.id === c.id)).map((cat) => (
            <button
              key={cat.id}
              type="button"
              onClick={() => navigateWithTransition(() => navigate(`/modern/shop?cat=${cat.id}`))}
              className="p-5 rounded-[26px] bg-white border border-black/[0.08] hover:border-[#17120F] text-right flex items-center justify-between transition-all shadow-sm hover:-translate-y-0.5"
            >
              <div>
                <span className="block text-base font-extrabold">{cat.title}</span>
                <span className="block text-[11px] opacity-60 font-latin-sans">{cat.latinTitle}</span>
              </div>
              <span
                className="w-10 h-10 rounded-2xl flex items-center justify-center text-white shrink-0"
                style={{ backgroundColor: cat.accent }}
              >
                <ArrowLeft className="w-4 h-4" />
              </span>
            </button>
          ))}
        </div>
      </section>

      {/* 7. NEW SECTION: BRAND SPOTLIGHTS (6 HOUSE BRANDS) */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-10 py-10">
        <div className="mb-8">
          <p className="text-xs font-bold text-[#C82854]">خانه‌های فرمولاسیون و برندهای همکار</p>
          <h2 className="text-2xl sm:text-3xl font-black tracking-tight mt-1">
            ۶ برند تخصصی آتلیه آرکا
          </h2>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          {MODERN_CONFIG.brandSpotlights.map((b) => {
            const count = PRODUCTS.filter((p) => p.brand === b.id).length;
            return (
              <button
                key={b.id}
                type="button"
                onClick={() =>
                  navigateWithTransition(() =>
                    navigate(`/modern/shop?brand=${encodeURIComponent(b.id)}`)
                  )
                }
                className="group bg-white border border-black/[0.08] rounded-[30px] p-4 flex items-center gap-4 text-right shadow-sm hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300"
              >
                <div className="w-24 h-24 rounded-[22px] overflow-hidden bg-[#F7F3EE] shrink-0">
                  <img
                    src={b.image}
                    alt={b.id}
                    referrerPolicy="no-referrer"
                    className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  />
                </div>
                <div className="min-w-0 flex-1 space-y-1">
                  <div className="flex items-center justify-between gap-2">
                    <span className="font-classic-latin italic text-xs" style={{ color: b.accent }}>
                      {b.latin}
                    </span>
                    <span className="text-[11px] font-bold opacity-55 tabular-nums">
                      {toFa(count)} محصول
                    </span>
                  </div>
                  <h3 className="text-lg font-black group-hover:text-[#C82854] transition-colors">
                    {b.id}
                  </h3>
                  <p className="text-xs opacity-70 line-clamp-2 leading-relaxed">{b.tagline}</p>
                </div>
              </button>
            );
          })}
        </div>
      </section>

      {/* 8. DUAL-MODE 3-STEP ROUTINE STORYTELLING (MORNING / NIGHT + TILTED FRAME) */}
      <section className="max-w-[1440px] mx-auto px-3 sm:px-6 my-8">
        <div className="bg-[#F3EDE4] border border-black/[0.07] rounded-[38px] sm:rounded-[48px] px-5 sm:px-10 py-12 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div className="lg:col-span-5 space-y-5">
            <div className="inline-flex p-1 rounded-full bg-white border border-black/10 gap-1">
              <button
                type="button"
                onClick={() => {
                  setRoutineMode('morning');
                  setActiveRoutineStep(0);
                }}
                className={`h-9 px-4 rounded-full text-xs font-bold flex items-center gap-1.5 transition-colors ${
                  routineMode === 'morning' ? 'bg-[#17120F] text-white' : 'text-[#17120F]/70'
                }`}
              >
                <Sun className="w-3.5 h-3.5" />
                <span>روتین صبحگاهی</span>
              </button>
              <button
                type="button"
                onClick={() => {
                  setRoutineMode('night');
                  setActiveRoutineStep(0);
                }}
                className={`h-9 px-4 rounded-full text-xs font-bold flex items-center gap-1.5 transition-colors ${
                  routineMode === 'night' ? 'bg-[#17120F] text-white' : 'text-[#17120F]/70'
                }`}
              >
                <Moon className="w-3.5 h-3.5" />
                <span>روتین شبانه</span>
              </button>
            </div>

            <h2 className="text-3xl sm:text-4xl font-black tracking-tight leading-tight text-balance">
              {routineMode === 'morning'
                ? 'آماده‌سازی پوست شفاف پیش از آرایش'
                : 'بازسازی و آبرسانی عمیق در طول شب'}
            </h2>
            <p className="text-sm text-[#17120F]/70 leading-relaxed">
              سه مرحله هماهنگ با فرمولاسیون سبک، بدون تداخل ترکیبات و مناسب پوست‌های خشک تا مختلط.
            </p>

            <div className="space-y-3 pt-2">
              {currentRoutineSteps.map((step, idx) => (
                <button
                  key={`${routineMode}-${step.num}`}
                  type="button"
                  onClick={() => setActiveRoutineStep(idx)}
                  className={`w-full text-right p-4 rounded-2xl border transition-all ${
                    activeRoutineStep === idx
                      ? 'bg-white border-[#17120F] shadow-md'
                      : 'bg-white/60 border-black/[0.06] hover:bg-white'
                  }`}
                >
                  <div className="flex items-center justify-between">
                    <span className="text-sm font-extrabold">{step.title}</span>
                    <span className="text-xs font-bold opacity-55 tabular-nums">
                      {step.num} · {step.period}
                    </span>
                  </div>
                  <p className="text-xs opacity-75 mt-1.5 leading-relaxed">{step.desc}</p>
                </button>
              ))}
            </div>

            <div className="flex flex-wrap gap-3 pt-2">
              <button
                type="button"
                onClick={() => {
                  currentRoutineSteps.forEach((s) => addToCart(s.product.id));
                  showToast('هر ۳ محصول روتین به سبد خرید اضافه شد');
                }}
                className="h-11 px-6 rounded-full bg-[#17120F] text-white text-xs font-bold hover:bg-[#C82854] transition-colors"
              >
                افزودن کل روتین ۳ مرحله‌ای به سبد
              </button>
              <button
                type="button"
                onClick={() => navigateWithTransition(() => navigate('/modern/routine'))}
                className="h-11 px-5 rounded-full bg-white border border-black/10 text-xs font-bold"
              >
                شخصی‌سازی روتین و ست هدیه
              </button>
            </div>
          </div>

          <div className="lg:col-span-7">
            <div
              className="rounded-[36px] p-6 sm:p-10 border-4 border-white grid grid-cols-1 sm:grid-cols-2 gap-6 items-center transition-all duration-500 shadow-xl"
              style={{ backgroundColor: activeStepItem.surface }}
            >
              <div className="aspect-square rounded-[28px] bg-white overflow-hidden shadow-md">
                <img
                  src={activeStepItem.product.editorialImage || GENERATED_ASSETS.skincareSerum}
                  alt={activeStepItem.product.name}
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover"
                />
              </div>
              <div className="space-y-3">
                <span className="text-xs font-extrabold text-[#C82854]">
                  گام {activeStepItem.num} · {activeStepItem.period}
                </span>
                <h3 className="text-xl font-black leading-snug">{activeStepItem.product.name}</h3>
                <p className="text-xs opacity-75 leading-relaxed">
                  {activeStepItem.product.shortDescription}
                </p>
                <p className="text-[11px] bg-white/90 rounded-2xl px-3.5 py-2.5 border border-black/[0.06]">
                  ترکیبات کلیدی: {activeStepItem.ingredient}
                </p>
                <div className="flex items-center justify-between pt-2">
                  <span className="text-base font-black tabular-nums">
                    {formatToman(getEffectivePrice(activeStepItem.product))}
                  </span>
                  <button
                    type="button"
                    onClick={() => addToCart(activeStepItem.product.id)}
                    className="h-10 px-4 rounded-full bg-[#17120F] hover:bg-[#C82854] text-white text-xs font-bold flex items-center gap-1 transition-colors"
                  >
                    <Plus className="w-3.5 h-3.5" />
                    <span>افزودن</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* 9. EXPANDED NEW ARRIVALS HORIZONTAL SHOWCASE (10 CARDS RAIL) */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-10 py-12">
        <div className="flex items-end justify-between mb-6">
          <div>
            <p className="text-xs font-bold text-[#C82854]">عرضه‌های تازه و شگفت‌انگیز</p>
            <h2 className="text-2xl sm:text-3xl font-black tracking-tight mt-1">
              ۱۰ محصول برگزیده و جدید فصل
            </h2>
          </div>
          <span className="text-xs opacity-55 hidden sm:inline">اسکرول افقی کنید ←</span>
        </div>

        <div className="flex gap-5 overflow-x-auto pb-4 snap-x snap-mandatory no-scrollbar">
          {newArrivals.map((product) => (
            <div key={product.id} className="w-[270px] sm:w-[300px] shrink-0 snap-start">
              <ModernProductCard product={product} />
            </div>
          ))}
        </div>
      </section>

      {/* 10. TILTED POLAROID UGC LOOKBOOK ("آرکا روی پوست شما") */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-10 py-10">
        <div className="flex flex-wrap items-end justify-between gap-4 mb-8">
          <div>
            <p className="text-xs font-bold text-[#C82854]">گالری پلاروید واقعی بدون رتوش</p>
            <h2 className="text-2xl sm:text-3xl font-black tracking-tight mt-1">آرکا روی پوست شما</h2>
          </div>
          <div className="flex flex-wrap gap-2">
            {UGC_POSTS.map((p, idx) => (
              <button
                key={p.id}
                type="button"
                onClick={() => setActiveLookbookIdx(idx)}
                className={`px-3.5 py-1.5 rounded-full text-xs font-bold border transition-all ${
                  activeLookbookIdx === idx
                    ? 'bg-[#17120F] text-white border-[#17120F]'
                    : 'bg-white border-black/10 hover:border-black/30'
                }`}
              >
                {p.authorName.split('،')[0]}
              </button>
            ))}
          </div>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-7 items-center">
          {/* Active Spotlight Polaroid */}
          <div className="lg:col-span-5 bg-white border-4 border-white rounded-[32px] overflow-hidden shadow-[0_24px_60px_-24px_rgba(23,18,15,0.22)] lg:-rotate-1 hover:rotate-0 transition-transform duration-300">
            <div className="aspect-[4/3.5] overflow-hidden relative rounded-[26px] m-2">
              <img
                src={UGC_POSTS[activeLookbookIdx].image}
                alt={UGC_POSTS[activeLookbookIdx].authorName}
                referrerPolicy="no-referrer"
                className="w-full h-full object-cover"
              />
              <span className="absolute top-3 right-3 px-3 py-1 rounded-full bg-white/95 backdrop-blur-md text-xs font-bold shadow-sm">
                {UGC_POSTS[activeLookbookIdx].handle}
              </span>
            </div>
            <div className="p-5 space-y-3">
              <p className="text-xs opacity-60 font-semibold">
                {UGC_POSTS[activeLookbookIdx].authorName} · {UGC_POSTS[activeLookbookIdx].skinTone}
              </p>
              <p className="text-sm font-bold leading-relaxed">
                {UGC_POSTS[activeLookbookIdx].caption}
              </p>
              {(() => {
                const p = PRODUCTS.find((x) => x.id === UGC_POSTS[activeLookbookIdx].productIds[0]);
                if (!p) return null;
                return (
                  <button
                    type="button"
                    onClick={() => navigateWithTransition(() => navigate(`/modern/product/${p.id}`))}
                    className="w-full h-11 px-4 rounded-2xl bg-[#F7F3EE] hover:bg-[#17120F] hover:text-white text-xs font-extrabold flex items-center justify-between transition-colors"
                  >
                    <span>خرید ترکیب: {UGC_POSTS[activeLookbookIdx].shadeName}</span>
                    <ArrowLeft className="w-4 h-4" />
                  </button>
                );
              })()}
            </div>
          </div>

          {/* Remaining 3 Tilted Polaroid Frames */}
          <div className="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-6">
            {UGC_POSTS.filter((_, idx) => idx !== activeLookbookIdx).map((post, idx) => {
              const linkedProduct = PRODUCTS.find((p) => p.id === post.productIds[0]);
              return (
                <article
                  key={post.id}
                  className={`bg-white border border-black/[0.06] rounded-[28px] p-2.5 shadow-[0_18px_45px_-20px_rgba(23,18,15,0.2)] flex flex-col justify-between transition-transform duration-300 ${
                    polaroidTilts[idx % polaroidTilts.length]
                  } hover:rotate-0`}
                >
                  <div className="aspect-[4/4.2] overflow-hidden rounded-[22px] bg-[#F7F3EE]">
                    <img
                      src={post.image}
                      alt={post.authorName}
                      referrerPolicy="no-referrer"
                      className="w-full h-full object-cover"
                    />
                  </div>
                  <div className="p-3 space-y-1.5">
                    <p className="text-xs font-black">{post.handle}</p>
                    <p className="text-[11px] opacity-60">
                      {post.skinType} · {post.skinTone}
                    </p>
                    <p className="text-xs opacity-85 line-clamp-2 leading-relaxed">
                      {post.caption}
                    </p>
                    {linkedProduct && (
                      <button
                        type="button"
                        onClick={() =>
                          navigateWithTransition(() =>
                            navigate(`/modern/product/${linkedProduct.id}`)
                          )
                        }
                        className="text-xs font-extrabold text-[#C82854] underline pt-1"
                      >
                        مشاهده محصول
                      </button>
                    )}
                  </div>
                </article>
              );
            })}
          </div>
        </div>
      </section>

      {/* 11. NEW SECTION: REAL CUSTOMER REVIEWS COLLAGE + JOURNAL & ROUNDED TRUST */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-10 py-12 space-y-14">
        <div>
          <div className="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
              <p className="text-xs font-bold text-[#C82854]">نظرات تاییدشده خریداران</p>
              <h2 className="text-2xl sm:text-3xl font-black tracking-tight mt-1">
                تجربه واقعی بعد از استفاده
              </h2>
            </div>
            <span className="text-xs opacity-60">ثبت‌شده توسط مشتریان با پوست و تناژ واقعی</span>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 py-3">
            {highlightedReviews.map(({ product, review }, idx) => {
              const reviewTilts = [
                '-rotate-2 lg:-translate-y-2',
                'rotate-3 lg:translate-y-2',
                '-rotate-3 lg:-translate-y-1',
                'rotate-2 lg:translate-y-2',
              ];
              return (
                <article
                  key={review.id}
                  className={`bg-white border border-black/[0.08] rounded-[28px] p-5 flex flex-col justify-between gap-4 shadow-[0_18px_42px_-20px_rgba(23,18,15,0.2)] hover:shadow-xl transition-all duration-300 ${reviewTilts[idx % reviewTilts.length]} hover:rotate-0 hover:translate-y-0`}
                >
                <div className="space-y-3">
                  <div className="flex items-center justify-between">
                    <Quote className="w-5 h-5 text-[#C82854]/60" />
                    <div className="flex items-center gap-0.5 text-[#E87358]">
                      {[...Array(review.rating)].map((_, i) => (
                        <Star key={i} className="w-3.5 h-3.5 fill-current" />
                      ))}
                    </div>
                  </div>
                  <p className="text-xs sm:text-[13px] font-medium leading-relaxed text-[#17120F]/90">
                    «{review.comment}»
                  </p>
                </div>

                <div className="space-y-3 pt-3 border-t border-black/[0.06]">
                  <div className="text-[11px]">
                    <span className="font-extrabold block">{review.author}</span>
                    <span className="opacity-60">
                      پوست {review.skinType} · {review.skinTone}
                    </span>
                  </div>

                  <button
                    type="button"
                    onClick={() =>
                      navigateWithTransition(() => navigate(`/modern/product/${product.id}`))
                    }
                    className="w-full flex items-center gap-2.5 p-2 rounded-2xl bg-[#F7F3EE] hover:bg-[#17120F] hover:text-white transition-colors text-right"
                  >
                    <img
                      src={product.editorialImage || GENERATED_ASSETS.velvetLipstick}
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
              );
            })}
          </div>
        </div>

        {/* Journal Trio */}
        <div>
          <div className="flex items-end justify-between mb-7">
            <div>
              <p className="text-xs font-bold text-[#C82854]">مجله استودیو آرکا</p>
              <h2 className="text-2xl sm:text-3xl font-black tracking-tight mt-1">
                مجله و یادداشت‌های زیبایی
              </h2>
            </div>
            <button
              type="button"
              onClick={() => navigateWithTransition(() => navigate('/modern/journal'))}
              className="text-xs font-bold underline underline-offset-4 hover:text-[#C82854]"
            >
              خواندن همه مقالات
            </button>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            {JOURNAL_ARTICLES.map((art, idx) => (
              <article
                key={art.id}
                onClick={() => navigateWithTransition(() => navigate('/modern/journal'))}
                className={`cursor-pointer group bg-white border border-black/[0.08] rounded-[30px] overflow-hidden hover:shadow-xl transition-all duration-300 ${
                  idx === 1 ? 'md:-translate-y-2' : ''
                }`}
              >
                <div className="aspect-[16/10] overflow-hidden">
                  <img
                    src={art.image}
                    alt={art.title}
                    referrerPolicy="no-referrer"
                    className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  />
                </div>
                <div className="p-5 space-y-2">
                  <p className="text-[11px] opacity-55">
                    {art.category} · {toFa(art.readMinutes)} دقیقه مطالعه
                  </p>
                  <h3 className="text-base font-extrabold leading-snug group-hover:text-[#C82854] transition-colors">
                    {art.title}
                  </h3>
                  <p className="text-xs opacity-70 line-clamp-2">{art.excerpt}</p>
                </div>
              </article>
            ))}
          </div>
        </div>

        {/* Rounded Pill Trust Bar */}
        <div className="bg-white border border-black/[0.08] rounded-[36px] p-6 sm:p-8 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-5 text-center shadow-sm">
          {[
            { icon: ShieldCheck, title: 'اصالت تضمین‌شده', sub: 'بارکد و سری ساخت معتبر' },
            { icon: Truck, title: 'ارسال سریع', sub: 'همان روز در تهران' },
            { icon: Gift, title: 'بسته‌بندی هدیه', sub: 'همراه کارت اختصاصی' },
            { icon: RotateCcw, title: 'مرجوعی ۷ روزه', sub: 'در صورت پلمب کالا' },
            { icon: CheckCircle2, title: 'پرداخت درب منزل', sub: 'تهران و کرج' },
          ].map((item) => (
            <div key={item.title} className="flex flex-col items-center gap-2">
              <div className="w-11 h-11 rounded-2xl bg-[#FDF1F4] flex items-center justify-center">
                <item.icon className="w-5 h-5 text-[#C82854]" />
              </div>
              <span className="text-xs font-extrabold">{item.title}</span>
              <span className="text-[11px] opacity-60">{item.sub}</span>
            </div>
          ))}
        </div>
      </section>
    </div>
  );
};
