import React, { useEffect, useRef, useState } from 'react';
import gsap from 'gsap';
import {
  ChevronLeft,
  ChevronRight,
  Crown,
  Headphones,
  Layers,
  Percent,
  ShieldCheck,
  Sparkles,
  Tag,
  Truck,
} from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { BRANDS, CATEGORIES, PRODUCTS, STORIES } from '../../core/catalog';
import { SeoManager } from '../../core/components/SeoManager';
import { GENERATED_ASSETS } from '../../core/media';
import { useArkaStore } from '../../core/store';
import type { CategoryId, Product } from '../../core/types';
import { navigateWithTransition, toFa } from '../../core/utils';
import { ClassicProductCard } from './ClassicProductCard';
import { CLASSIC_CONFIG } from './config';

const CATEGORY_PHOTOS: Record<CategoryId, string> = {
  lips: GENERATED_ASSETS.velvetLipstick,
  eyes: GENERATED_ASSETS.eyeMascaraPalette,
  face: GENERATED_ASSETS.foundationStudio,
  skincare: GENERATED_ASSETS.skincareSerum,
  fragrance: GENERATED_ASSETS.botanicalFragrance,
  nails: GENERATED_ASSETS.nailToolsBrushes,
  tools: GENERATED_ASSETS.blushPowderCompact,
  sets: GENERATED_ASSETS.luxuryGiftSet,
};

interface ShelfProps {
  title: string;
  subtitle?: string;
  products: Product[];
  onViewAll: () => void;
}

const MarketplaceProductShelf: React.FC<ShelfProps> = ({
  title,
  subtitle,
  products,
  onViewAll,
}) => {
  const railRef = useRef<HTMLDivElement>(null);

  const scrollRail = (dir: 'next' | 'prev') => {
    if (!railRef.current) return;
    const offset = dir === 'next' ? -320 : 320;
    railRef.current.scrollBy({ left: offset, behavior: 'smooth' });
  };

  return (
    <section className="max-w-[1440px] mx-auto px-4 lg:px-8">
      <div className="flex items-center justify-between mb-4">
        <div className="flex items-center gap-2.5">
          <span className="w-8 h-8 rounded-xl bg-[#FFF2F5] border border-[#F8D6E0] flex items-center justify-center text-[#E12D67]">
            <Sparkles className="w-4 h-4" />
          </span>
          <div>
            <h2 className="text-base sm:text-lg font-extrabold text-[#111113]">{title}</h2>
            {subtitle && <p className="text-[11px] text-[#17171A]/50">{subtitle}</p>}
          </div>
        </div>

        <div className="flex items-center gap-2">
          <div className="hidden sm:flex items-center gap-1">
            <button
              type="button"
              onClick={() => scrollRail('prev')}
              aria-label="قبلی"
              className="w-7 h-7 rounded-full border border-black/10 bg-white hover:border-[#E12D67] flex items-center justify-center text-[#111113]"
            >
              <ChevronRight className="w-4 h-4" />
            </button>
            <button
              type="button"
              onClick={() => scrollRail('next')}
              aria-label="بعدی"
              className="w-7 h-7 rounded-full border border-black/10 bg-white hover:border-[#E12D67] flex items-center justify-center text-[#111113]"
            >
              <ChevronLeft className="w-4 h-4" />
            </button>
          </div>
          <button
            type="button"
            onClick={onViewAll}
            className="text-xs font-bold text-[#17171A]/75 hover:text-[#E12D67] flex items-center gap-1 transition-colors"
          >
            <span>نمایش همه</span>
            <ChevronLeft className="w-3.5 h-3.5" />
          </button>
        </div>
      </div>

      <div
        ref={railRef}
        className="flex gap-4 overflow-x-auto no-scrollbar pb-2 snap-x snap-mandatory"
      >
        {products.map((product) => (
          <div
            key={product.id}
            className="w-[215px] sm:w-[238px] lg:w-[252px] shrink-0 snap-start"
          >
            <ClassicProductCard product={product} />
          </div>
        ))}
      </div>
    </section>
  );
};

export const ClassicHomePage: React.FC = () => {
  const navigate = useNavigate();
  const [slideIdx, setSlideIdx] = useState(0);
  const heroRef = useRef<HTMLDivElement>(null);
  const brandRailRef = useRef<HTMLDivElement>(null);
  const openStoryGroup = useArkaStore((s) => s.openStoryGroup);

  const activeSlide = CLASSIC_CONFIG.heroSlides[slideIdx];
  const slideProduct =
    PRODUCTS.find((p) => p.id === activeSlide.productId) ?? PRODUCTS[0];

  const dealProducts = PRODUCTS.filter((p) => Boolean(p.salePrice));
  const solarisProducts = PRODUCTS.filter((p) => p.brand === 'سولاریس');
  const aquaProducts = PRODUCTS.filter((p) => p.brand === 'آکوا بوتانیکا');
  const nourProducts = PRODUCTS.filter((p) => p.brand === 'نور آتلیه');
  const fragranceProducts = [
    ...PRODUCTS.filter((p) => p.category === 'fragrance'),
    ...PRODUCTS.filter((p) => p.brand === 'وِلوِت رُز').slice(0, 2),
  ];
  const velvetAndMahrokh = [
    ...PRODUCTS.filter((p) => p.brand === 'وِلوِت رُز'),
    ...PRODUCTS.filter((p) => p.brand === 'مه‌رخ'),
  ];

  useEffect(() => {
    const timer = window.setInterval(() => {
      setSlideIdx((prev) => (prev + 1) % CLASSIC_CONFIG.heroSlides.length);
    }, 6000);
    return () => window.clearInterval(timer);
  }, []);

  useEffect(() => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) return;
    const ctx = gsap.context(() => {
      gsap.from('.market-hero-in', {
        y: 16,
        opacity: 0,
        duration: 0.55,
        stagger: 0.08,
        ease: 'power3.out',
      });
    }, heroRef);
    return () => ctx.revert();
  }, [slideIdx]);

  return (
    <div className="bg-white text-[#17171A] space-y-10 sm:space-y-12 pb-6 overflow-x-clip">
      <SeoManager
        title="آرکا بیوتی | فروشگاه آنلاین جامع لوازم آرایشی، پوستی و عطر"
        description="خرید آنلاین لوازم آرایشی، مراقبت پوست و عطر با تنوع برندها، تخفیف‌های شگفت‌انگیز و ارسال سریع."
      />

      {/* 1. CIRCULAR BRAND & STORY RAIL (Directly under header like screenshot) */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8 pt-5">
        <div className="relative flex items-center justify-center">
          <button
            type="button"
            onClick={() => brandRailRef.current?.scrollBy({ left: 220, behavior: 'smooth' })}
            aria-label="اسکرول برندها به راست"
            className="hidden md:flex w-8 h-8 rounded-full border border-black/10 bg-white shadow-xs items-center justify-center shrink-0 hover:border-[#E12D67]"
          >
            <ChevronRight className="w-4 h-4" />
          </button>

          <div
            ref={brandRailRef}
            className="flex items-center gap-4 sm:gap-6 overflow-x-auto no-scrollbar px-2 sm:px-5 py-1 mx-auto"
          >
            {BRANDS.map((brand, idx) => (
              <button
                key={brand.id}
                type="button"
                onClick={() =>
                  navigateWithTransition(() =>
                    navigate(`/classic/shop?brand=${encodeURIComponent(brand.id)}`),
                  )
                }
                className="group flex flex-col items-center gap-2 shrink-0 w-[72px]"
              >
                <div
                  className={`w-16 h-16 rounded-full p-[2.5px] transition-transform duration-200 group-hover:-translate-y-0.5 ${
                    idx % 2 === 0
                      ? 'bg-gradient-to-tr from-[#E12D67] to-[#FF9EB8]'
                      : 'bg-gradient-to-tr from-[#111113] to-[#4A4A52]'
                  }`}
                >
                  <div className="w-full h-full rounded-full bg-[#111113] text-white flex flex-col items-center justify-center border-2 border-white">
                    <span className="font-latin-sans text-[9px] font-bold tracking-wider uppercase leading-none text-center px-1">
                      {brand.latin.split(' ')[0]}
                    </span>
                    <span className="text-[8px] text-[#FF9EB8] mt-0.5">ARKA</span>
                  </div>
                </div>
                <span className="text-[11px] font-semibold text-[#17171A]/85 group-hover:text-[#E12D67] truncate w-full text-center">
                  {brand.id}
                </span>
              </button>
            ))}

            {STORIES.slice(0, 4).map((story, idx) => (
              <button
                key={story.id}
                type="button"
                onClick={() => openStoryGroup(idx)}
                className="group flex flex-col items-center gap-2 shrink-0 w-[72px]"
              >
                <div className="w-16 h-16 rounded-full p-[2.5px] bg-gradient-to-tr from-[#E12D67] via-[#FF7D9C] to-[#FFD2DD] transition-transform duration-200 group-hover:-translate-y-0.5">
                  <div className="w-full h-full rounded-full overflow-hidden border-2 border-white bg-[#FAF6F7]">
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
                <span className="text-[11px] font-semibold text-[#17171A]/75 group-hover:text-[#E12D67] truncate w-full text-center">
                  {story.title}
                </span>
              </button>
            ))}
          </div>

          <button
            type="button"
            onClick={() => brandRailRef.current?.scrollBy({ left: -220, behavior: 'smooth' })}
            aria-label="اسکرول برندها به چپ"
            className="hidden md:flex w-8 h-8 rounded-full border border-black/10 bg-white shadow-xs items-center justify-center shrink-0 hover:border-[#E12D67]"
          >
            <ChevronLeft className="w-4 h-4" />
          </button>
        </div>
      </section>

      {/* 2. FULL-WIDTH ROUNDED HERO CAMPAIGN BANNER */}
      <section ref={heroRef} className="max-w-[1440px] mx-auto px-4 lg:px-8">
        <div
          className="relative rounded-[28px] overflow-hidden min-h-[290px] sm:min-h-[360px] lg:min-h-[410px] border border-black/[0.06] flex items-center transition-colors duration-500"
          style={{ background: activeSlide.bgGradient }}
        >
          {/* Soft silk-wave decorative backdrop */}
          <div className="pointer-events-none absolute inset-0 opacity-30">
            <img
              src={activeSlide.image}
              alt={activeSlide.titleFa}
              referrerPolicy="no-referrer"
              className="w-full h-full object-cover object-center mix-blend-multiply"
            />
          </div>

          <div className="relative z-10 w-full grid grid-cols-1 md:grid-cols-12 items-center gap-6 px-7 sm:px-14 lg:px-20 py-10">
            {/* Editorial Brand Title + Copy (Matches clean wide typography in screenshot) */}
            <div className="md:col-span-7 space-y-3 text-right" style={{ color: activeSlide.accentText }}>
              <p className="market-hero-in font-latin-sans text-3xl sm:text-5xl lg:text-[3.4rem] font-light tracking-[0.14em] uppercase leading-tight">
                {activeSlide.brandEn}
              </p>
              <p className="market-hero-in font-latin-sans text-xs sm:text-sm tracking-[0.28em] uppercase opacity-75">
                {activeSlide.brandSub}
              </p>
              <h1 className="market-hero-in text-lg sm:text-2xl font-extrabold pt-1">
                {activeSlide.titleFa}
              </h1>
              <p className="market-hero-in text-xs sm:text-sm opacity-80 max-w-md leading-relaxed">
                {activeSlide.subtitleFa}
              </p>

              <div className="market-hero-in flex flex-wrap items-center gap-3 pt-3">
                <button
                  type="button"
                  onClick={() =>
                    navigateWithTransition(() => navigate(`/classic/product/${slideProduct.id}`))
                  }
                  className="h-10 px-6 rounded-full bg-[#111113] hover:bg-[#E12D67] text-white text-xs font-bold transition-colors"
                >
                  مشاهده و خرید محصول
                </button>
                <button
                  type="button"
                  onClick={() => navigateWithTransition(() => navigate('/classic/shop'))}
                  className="h-10 px-5 rounded-full bg-white/85 hover:bg-white text-[#111113] text-xs font-bold border border-black/10 transition-colors"
                >
                  همه محصولات
                </button>
              </div>
            </div>

            {/* Layered 2D Real Studio Product Showcase */}
            <div className="md:col-span-5 flex items-center justify-center">
              <div className="market-hero-in relative w-full max-w-[360px] aspect-[4/3] rounded-[24px] overflow-hidden border-2 border-white/85 shadow-[0_24px_55px_-20px_rgba(17,17,19,0.28)] bg-white">
                <img
                  src={slideProduct.editorialImage || activeSlide.image}
                  alt={slideProduct.name}
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover"
                />
              </div>
            </div>
          </div>

          {/* Carousel Prev / Next + Bottom Dots */}
          <button
            type="button"
            onClick={() =>
              setSlideIdx((prev) => (prev - 1 + CLASSIC_CONFIG.heroSlides.length) % CLASSIC_CONFIG.heroSlides.length)
            }
            aria-label="اسلاید قبلی"
            className="hidden sm:flex absolute right-4 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/80 hover:bg-white text-[#111113] shadow-sm items-center justify-center z-20"
          >
            <ChevronRight className="w-4 h-4" />
          </button>
          <button
            type="button"
            onClick={() =>
              setSlideIdx((prev) => (prev + 1) % CLASSIC_CONFIG.heroSlides.length)
            }
            aria-label="اسلاید بعدی"
            className="hidden sm:flex absolute left-4 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/80 hover:bg-white text-[#111113] shadow-sm items-center justify-center z-20"
          >
            <ChevronLeft className="w-4 h-4" />
          </button>

          <div className="absolute bottom-3.5 inset-x-0 flex items-center justify-center gap-1.5 z-20">
            {CLASSIC_CONFIG.heroSlides.map((s, idx) => (
              <button
                key={s.id}
                type="button"
                aria-label={`اسلاید ${toFa(idx + 1)}`}
                onClick={() => setSlideIdx(idx)}
                className={`h-2 rounded-full transition-all ${
                  idx === slideIdx ? 'w-6 bg-[#111113]' : 'w-2 bg-[#111113]/25'
                }`}
              />
            ))}
          </div>
        </div>
      </section>

      {/* 3. CATEGORIES STRIP ("دسته‌ها") */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8">
        <div className="flex items-center justify-between mb-4">
          <div className="flex items-center gap-2.5">
            <span className="w-8 h-8 rounded-xl bg-[#FFF2F5] border border-[#F8D6E0] flex items-center justify-center text-[#E12D67]">
              <Layers className="w-4 h-4" />
            </span>
            <h2 className="text-base sm:text-lg font-extrabold text-[#111113]">دسته‌ها</h2>
          </div>
          <button
            type="button"
            onClick={() => navigateWithTransition(() => navigate('/classic/shop'))}
            className="text-xs font-bold text-[#17171A]/75 hover:text-[#E12D67] flex items-center gap-1"
          >
            <span>نمایش همه</span>
            <ChevronLeft className="w-3.5 h-3.5" />
          </button>
        </div>

        <div className="flex items-start justify-start lg:justify-between gap-3.5 overflow-x-auto no-scrollbar pb-2">
          {CATEGORIES.map((cat) => (
            <button
              key={cat.id}
              type="button"
              onClick={() => navigateWithTransition(() => navigate(`/classic/shop?cat=${cat.id}`))}
              className="group flex flex-col items-center gap-2 shrink-0 w-[112px] sm:w-[132px]"
            >
              <div className="w-full aspect-square rounded-2xl bg-[#FFF6F8] border border-[#F6DDE4] group-hover:border-[#E12D67]/50 p-1.5 overflow-hidden transition-all">
                <img
                  src={CATEGORY_PHOTOS[cat.id]}
                  alt={cat.title}
                  loading="lazy"
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover rounded-xl transition-transform duration-300 group-hover:scale-105"
                />
              </div>
              <span className="text-xs font-bold text-[#17171A] group-hover:text-[#E12D67] transition-colors text-center">
                {cat.title}
              </span>
            </button>
          ))}
        </div>
      </section>

      {/* 4. AMAZING OFFERS ("پیشنهادات شگفت‌انگیز") */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8">
        <div className="rounded-[28px] bg-[#F7F7F9] border border-black/[0.05] p-4 sm:p-5 flex gap-4 overflow-x-auto no-scrollbar items-stretch">
          {/* Right-side Rose Promo Box matching Screenshot */}
          <div className="w-[180px] sm:w-[210px] shrink-0 rounded-2xl bg-gradient-to-b from-[#FFFFFF] via-[#FFF4F7] to-[#FFE4EC] border border-[#F5CBD6] p-5 flex flex-col items-center justify-between text-center">
            <div className="space-y-1">
              <p className="text-lg font-black text-[#111113] leading-tight">پیشنهادات</p>
              <p className="text-lg font-black text-[#E12D67] leading-tight">شگفت‌انگیز</p>
            </div>

            <div className="w-20 h-20 rounded-full bg-gradient-to-br from-[#B81D4D] to-[#E12D67] text-white shadow-lg flex items-center justify-center my-4">
              <Percent className="w-9 h-9" />
            </div>

            <button
              type="button"
              onClick={() => navigateWithTransition(() => navigate('/classic/shop?sort=popular'))}
              className="text-xs font-extrabold text-[#111113] hover:text-[#E12D67] flex items-center gap-1"
            >
              <span>نمایش همه</span>
              <ChevronLeft className="w-3.5 h-3.5" />
            </button>
          </div>

          {/* Horizontal Row of Discounted Product Cards */}
          {dealProducts.map((product) => (
            <div key={product.id} className="w-[210px] sm:w-[235px] shrink-0">
              <ClassicProductCard product={product} />
            </div>
          ))}
        </div>
      </section>

      {/* 5. WIDE CORAL-PINK PROMOTIONAL BANNER ("تا ۷۰٪ تخفیف جشنواره آرکا") */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8">
        <div
          onClick={() => navigateWithTransition(() => navigate('/classic/shop?sort=popular'))}
          role="button"
          tabIndex={0}
          onKeyDown={(e) => {
            if (e.key === 'Enter' || e.key === ' ') {
              e.preventDefault();
              navigateWithTransition(() => navigate('/classic/shop?sort=popular'));
            }
          }}
          className="cursor-pointer group relative rounded-[28px] overflow-hidden bg-gradient-to-l from-[#FF8EA7] via-[#FFA4B8] to-[#FF7B98] px-6 sm:px-14 py-7 sm:py-9 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm hover:shadow-md transition-shadow"
        >
          <div className="flex items-center gap-3">
            <div className="w-20 h-20 rounded-2xl overflow-hidden border-2 border-white/75 shadow-sm -rotate-3 group-hover:rotate-0 transition-transform">
              <img
                src={GENERATED_ASSETS.velvetLipstick}
                alt="رژلب مخملی"
                referrerPolicy="no-referrer"
                className="w-full h-full object-cover"
              />
            </div>
            <div className="hidden sm:block w-20 h-20 rounded-2xl overflow-hidden border-2 border-white/75 shadow-sm rotate-3 group-hover:rotate-0 transition-transform">
              <img
                src={GENERATED_ASSETS.blushPowderCompact}
                alt="رژگونه و پودر فیکس"
                referrerPolicy="no-referrer"
                className="w-full h-full object-cover"
              />
            </div>
          </div>

          <div className="text-center space-y-1.5">
            <div className="inline-flex items-center gap-2 bg-white/90 text-[#E12D67] px-3.5 py-1 rounded-full text-xs font-extrabold">
              <Tag className="w-3.5 h-3.5" />
              <span>جشنواره فصلی زیبایی آرکا</span>
            </div>
            <h2 className="text-2xl sm:text-4xl font-black text-white drop-shadow-xs">
              تا ۷۰٪ تخفیف ویژه منتخب محصولات
            </h2>
          </div>

          <div className="flex items-center gap-3">
            <div className="px-5 py-2.5 rounded-full bg-white text-[#111113] group-hover:bg-[#111113] group-hover:text-white text-xs font-extrabold transition-colors">
              مشاهده تخفیف‌ها
            </div>
            <div className="hidden sm:block w-20 h-20 rounded-2xl overflow-hidden border-2 border-white/75 shadow-sm rotate-3 group-hover:rotate-0 transition-transform">
              <img
                src={GENERATED_ASSETS.botanicalFragrance}
                alt="عطر کلکسیونی"
                referrerPolicy="no-referrer"
                className="w-full h-full object-cover"
              />
            </div>
          </div>
        </div>
      </section>

      {/* 6. BRAND SHELF 1: سولاریس */}
      <MarketplaceProductShelf
        title="سولاریس"
        subtitle="لوازم آرایش چشم و چهره با پیگمنت حرفه‌ای"
        products={solarisProducts}
        onViewAll={() =>
          navigateWithTransition(() => navigate(`/classic/shop?brand=${encodeURIComponent('سولاریس')}`))
        }
      />

      {/* 7. DUAL SPLIT LIFESTYLE BRAND BANNERS (Pair 1) */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-5">
        {CLASSIC_CONFIG.brandBannersPair1.map((banner) => (
          <article
            key={banner.brand}
            onClick={() =>
              navigateWithTransition(() =>
                navigate(`/classic/shop?brand=${encodeURIComponent(banner.brand)}`),
              )
            }
            style={{ background: banner.bg }}
            className="cursor-pointer group relative rounded-[26px] overflow-hidden border border-black/[0.06] p-6 sm:p-8 flex items-center justify-between gap-4 min-h-[210px]"
          >
            <div className="space-y-2.5 text-right max-w-[60%] z-10">
              <div>
                <p className="font-latin-sans text-2xl sm:text-3xl font-light tracking-[0.14em] text-[#111113]">
                  {banner.latin}
                </p>
                <p className="font-latin-sans text-[10px] tracking-[0.22em] text-[#17171A]/55">
                  {banner.subLatin}
                </p>
              </div>
              <h3 className="text-base sm:text-lg font-extrabold text-[#111113] leading-snug">
                {banner.headline}
              </h3>
              <p className="text-xs text-[#17171A]/70 line-clamp-2">{banner.sub}</p>
              <span
                style={{ backgroundColor: banner.btnBg }}
                className="inline-flex items-center gap-1.5 h-9 px-4 rounded-full text-white text-xs font-bold group-hover:opacity-90 transition-opacity mt-1"
              >
                <span>مشاهده و خرید محصولات</span>
                <ChevronLeft className="w-3.5 h-3.5" />
              </span>
            </div>

            <div className="w-28 h-36 sm:w-36 sm:h-44 rounded-2xl overflow-hidden bg-white/60 border border-white shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-500">
              <img
                src={banner.image}
                alt={banner.brand}
                referrerPolicy="no-referrer"
                className="w-full h-full object-cover"
              />
            </div>
          </article>
        ))}
      </section>

      {/* 8. BRAND SHELF 2: آکوا بوتانیکا */}
      <MarketplaceProductShelf
        title="آکوا بوتانیکا"
        subtitle="مراقبت تخصصی پوست، سرم‌ها و ضدآفتاب‌های فلوئیدی"
        products={aquaProducts}
        onViewAll={() =>
          navigateWithTransition(() =>
            navigate(`/classic/shop?brand=${encodeURIComponent('آکوا بوتانیکا')}`),
          )
        }
      />

      {/* 9. BRAND SHELF 3: نور آتلیه */}
      <MarketplaceProductShelf
        title="نور آتلیه"
        subtitle="فاندیشن‌های سبک، هایلایتر مایع و ابزار میکاپ"
        products={nourProducts}
        onViewAll={() =>
          navigateWithTransition(() =>
            navigate(`/classic/shop?brand=${encodeURIComponent('نور آتلیه')}`),
          )
        }
      />

      {/* 10. DUAL SPLIT LIFESTYLE BRAND BANNERS (Pair 2) */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-5">
        {CLASSIC_CONFIG.brandBannersPair2.map((banner) => (
          <article
            key={banner.brand}
            onClick={() =>
              navigateWithTransition(() =>
                navigate(`/classic/shop?brand=${encodeURIComponent(banner.brand)}`),
              )
            }
            style={{ background: banner.bg }}
            className="cursor-pointer group relative rounded-[26px] overflow-hidden border border-black/[0.06] p-6 sm:p-8 flex items-center justify-between gap-4 min-h-[210px]"
          >
            <div className="space-y-2.5 text-right max-w-[60%] z-10">
              <div>
                <p className="font-latin-sans text-2xl sm:text-3xl font-light tracking-[0.14em] text-[#111113]">
                  {banner.latin}
                </p>
                <p className="font-latin-sans text-[10px] tracking-[0.22em] text-[#17171A]/55">
                  {banner.subLatin}
                </p>
              </div>
              <h3 className="text-base sm:text-lg font-extrabold text-[#111113] leading-snug">
                {banner.headline}
              </h3>
              <p className="text-xs text-[#17171A]/70 line-clamp-2">{banner.sub}</p>
              <span
                style={{ backgroundColor: banner.btnBg }}
                className="inline-flex items-center gap-1.5 h-9 px-4 rounded-full text-white text-xs font-bold group-hover:opacity-90 transition-opacity mt-1"
              >
                <span>مشاهده و خرید محصولات</span>
                <ChevronLeft className="w-3.5 h-3.5" />
              </span>
            </div>

            <div className="w-28 h-36 sm:w-36 sm:h-44 rounded-2xl overflow-hidden bg-white/60 border border-white shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-500">
              <img
                src={banner.image}
                alt={banner.brand}
                referrerPolicy="no-referrer"
                className="w-full h-full object-cover"
              />
            </div>
          </article>
        ))}
      </section>

      {/* 11. FRAGRANCE SHELF ("پرتخفیف‌ترین عطریات") */}
      <MarketplaceProductShelf
        title="پرتخفیف‌ترین عطریات"
        subtitle="ادوپرفیوم‌های کلکسیونی با غلظت بالا و ماندگاری طولانی"
        products={fragranceProducts}
        onViewAll={() => navigateWithTransition(() => navigate('/classic/shop?cat=fragrance'))}
      />

      {/* 12. CURATED SHELF: وِلوِت رُز و مه‌رخ */}
      <MarketplaceProductShelf
        title="محبوب‌ترین‌های وِلوِت رُز و مه‌رخ"
        subtitle="رژلب‌های ابریشمی، روغن‌های گیاهی و ست‌های هدیه"
        products={velvetAndMahrokh}
        onViewAll={() =>
          navigateWithTransition(() => navigate(`/classic/shop?brand=${encodeURIComponent('وِلوِت رُز')}`))
        }
      />

      {/* 13. QUICK QUIZ & ROUTINE ACTION STRIP */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8">
        <div className="rounded-[24px] bg-[#FFF6F8] border border-[#F5D6DF] p-5 sm:p-7 flex flex-col sm:flex-row items-center justify-between gap-4">
          <div className="space-y-1 text-center sm:text-right">
            <p className="text-xs font-bold text-[#E12D67]">مشاوره هوشمند رنگ و مراقبت</p>
            <h3 className="text-base sm:text-xl font-extrabold text-[#111113]">
              مطمئن نیستی کدام رنگ کرم‌پودر یا روتین پوست مناسب توست؟
            </h3>
          </div>
          <div className="flex flex-wrap items-center justify-center gap-3 shrink-0">
            <button
              type="button"
              onClick={() => navigateWithTransition(() => navigate('/classic/quiz'))}
              className="h-10 px-5 rounded-full bg-[#E12D67] hover:bg-[#111113] text-white text-xs font-bold transition-colors"
            >
              تست رایگان پیدا کردن رنگ
            </button>
            <button
              type="button"
              onClick={() => navigateWithTransition(() => navigate('/classic/routine'))}
              className="h-10 px-5 rounded-full bg-white border border-black/10 hover:border-[#E12D67] text-[#111113] text-xs font-bold transition-colors"
            >
              ساخت روتین شخصی
            </button>
          </div>
        </div>
      </section>

      {/* 14. SECOND WIDE BOTTOM PROMO BANNER */}
      <section className="max-w-[1440px] mx-auto px-4 lg:px-8">
        <div
          onClick={() => navigateWithTransition(() => navigate('/classic/shop'))}
          role="button"
          tabIndex={0}
          onKeyDown={(e) => {
            if (e.key === 'Enter' || e.key === ' ') {
              e.preventDefault();
              navigateWithTransition(() => navigate('/classic/shop'));
            }
          }}
          className="cursor-pointer rounded-[28px] overflow-hidden bg-gradient-to-r from-[#FF7B98] via-[#FFA4B8] to-[#FF8EA7] px-6 sm:px-14 py-7 sm:py-8 flex flex-col md:flex-row items-center justify-between gap-5"
        >
          <div className="text-center md:text-right space-y-1">
            <p className="text-xs font-bold text-white/90">بسته‌بندی هدیه رایگان + تضمین اصالت</p>
            <h3 className="text-xl sm:text-3xl font-black text-white">
              فروشگاه تخصصی آرکا بیوتی — همیشه با بهترین قیمت
            </h3>
          </div>
          <span className="h-10 px-6 rounded-full bg-[#111113] text-white text-xs font-bold flex items-center gap-2 shrink-0">
            <span>ورود به همه محصولات</span>
            <ChevronLeft className="w-4 h-4" />
          </span>
        </div>
      </section>

      {/* 15. LIGHT GRAY 4-ITEM TRUST STRIP ABOVE BLACK FOOTER */}
      <section className="bg-[#F7F7F8] border-y border-black/[0.06] py-7">
        <div className="max-w-[1440px] mx-auto px-4 lg:px-8 grid grid-cols-2 lg:grid-cols-4 gap-6">
          {[
            { icon: ShieldCheck, title: 'امنیت کامل', sub: 'دارای درگاه ایمن و مطمئن' },
            { icon: Crown, title: 'بهترین قیمت', sub: 'تضمین بهترین قیمت بازار' },
            { icon: Headphones, title: 'پشتیبانی خوب', sub: 'همیشه آنلاین و پاسخگو' },
            { icon: Truck, title: 'ارسال سریع', sub: 'ارسال سریع و فوری به سراسر کشور' },
          ].map((item) => (
            <div key={item.title} className="flex items-center justify-center sm:justify-start gap-3">
              <div className="w-11 h-11 rounded-2xl bg-white border border-black/[0.07] flex items-center justify-center text-[#111113] shrink-0">
                <item.icon className="w-5 h-5" />
              </div>
              <div className="text-right">
                <p className="text-sm font-extrabold text-[#111113]">{item.title}</p>
                <p className="text-[11px] text-[#17171A]/60 mt-0.5">{item.sub}</p>
              </div>
            </div>
          ))}
        </div>
      </section>
    </div>
  );
};
