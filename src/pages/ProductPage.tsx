import React, { useEffect, useState } from 'react';
import {
  CheckCircle2,
  Heart,
  HelpCircle,
  Play,
  Scale,
  ShieldCheck,
  ShoppingBag,
  Sparkles,
  Truck,
  ZoomIn,
} from 'lucide-react';
import { useNavigate, useParams } from 'react-router-dom';
import { Bar, BarChart, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts';
import { PRODUCTS } from '../core/catalog';
import { ProductVisual } from '../core/components/Packshot2D';
import { SeoManager } from '../core/components/SeoManager';
import { GENERATED_ASSETS } from '../core/media';
import { getEffectivePrice } from '../core/shopEngine';
import { useArkaStore } from '../core/store';
import type { SkinId, Undertone } from '../core/types';
import { formatToman, getEstimatedDeliveryRange, navigateWithTransition, toFa } from '../core/utils';

interface ProductPageProps {
  skin: SkinId;
}

export const ProductPage: React.FC<ProductPageProps> = ({ skin }) => {
  const { id } = useParams();
  const navigate = useNavigate();
  const product = PRODUCTS.find((p) => p.id === id) ?? PRODUCTS[0];

  const [selectedShadeId, setSelectedShadeId] = useState(product.shades[0]?.id ?? '');
  const [undertoneFilter, setUndertoneFilter] = useState<Undertone | 'همه'>('همه');
  const [selectedSize, setSelectedSize] = useState(product.defaultSize);
  const [isSubscription, setIsSubscription] = useState(false);
  const [activeTab, setActiveTab] = useState<'specs' | 'ingredients' | 'howto' | 'beforeAfter'>('specs');
  const [reviewSkinFilter, setReviewSkinFilter] = useState<string>('همه');
  const [galleryMode, setGalleryMode] = useState<'photo' | 'packshot' | 'motion'>('photo');
  const [zoomActive, setZoomActive] = useState(false);
  const [zoomOrigin, setZoomOrigin] = useState({ x: 50, y: 50 });
  const [qaInput, setQaInput] = useState('');
  const [qaList, setQaList] = useState([
    { q: 'آیا این محصول برای پوست حساس قابل استفاده است؟', a: 'بله، فرمولاسیون فاقد پارابن و عطر تند طراحی شده است.' },
    { q: 'تاریخ انقضای پس از باز شدن (PAO) چقدر است؟', a: '۱۲ ماه پس از باز کردن پلمب محصول.' },
  ]);

  const addToCart = useArkaStore((s) => s.addToCart);
  const toggleWishlist = useArkaStore((s) => s.toggleWishlist);
  const toggleCompare = useArkaStore((s) => s.toggleCompare);
  const wishlist = useArkaStore((s) => s.wishlist);
  const recordView = useArkaStore((s) => s.recordView);
  const recentlyViewed = useArkaStore((s) => s.recentlyViewed);
  const showToast = useArkaStore((s) => s.showToast);

  useEffect(() => {
    setSelectedShadeId(product.shades[0]?.id ?? '');
    setSelectedSize(product.defaultSize);
    setGalleryMode(product.editorialImage ? 'photo' : 'packshot');
    recordView(product.id);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }, [product.id, product.defaultSize, product.editorialImage, product.shades, recordView]);

  const activeShade =
    product.shades.find((s) => s.id === selectedShadeId) ?? product.shades[0];
  const visibleShades =
    undertoneFilter === 'همه'
      ? product.shades
      : product.shades.filter((s) => s.undertone === undertoneFilter || s.undertone === 'یونیورسال');

  const basePrice = getEffectivePrice(product);
  const finalUnitPrice = isSubscription ? Math.round(basePrice * 0.9) : basePrice;

  const ratingChartData = [
    { label: '۵ ★', count: Math.round(product.reviewCount * 0.78) },
    { label: '۴ ★', count: Math.round(product.reviewCount * 0.16) },
    { label: '۳ ★', count: Math.round(product.reviewCount * 0.04) },
    { label: '۲ ★', count: Math.round(product.reviewCount * 0.01) },
    { label: '۱ ★', count: Math.round(product.reviewCount * 0.01) },
  ];

  const filteredReviews =
    reviewSkinFilter === 'همه'
      ? product.reviews
      : reviewSkinFilter === 'با تصویر'
        ? product.reviews.filter((r) => r.hasPhoto)
        : product.reviews.filter((r) => r.skinType === reviewSkinFilter);

  const pairingProducts = product.pairingIds
    .map((pid) => PRODUCTS.find((p) => p.id === pid))
    .filter((p): p is NonNullable<typeof p> => Boolean(p));

  const recentProducts = recentlyViewed
    .filter((rid) => rid !== product.id)
    .map((rid) => PRODUCTS.find((p) => p.id === rid))
    .filter((p): p is NonNullable<typeof p> => Boolean(p))
    .slice(0, 4);

  const cardSurface =
    skin === 'glass'
      ? 'bg-white border border-[#0B1218]/[0.07] rounded-3xl shadow-[0_14px_34px_-22px_rgba(11,18,24,0.12)]'
      : skin === 'classic'
        ? 'bg-white border border-[#0D0B0C]/[0.08] rounded-3xl shadow-[0_18px_45px_-24px_rgba(13,11,12,0.14)]'
        : 'bg-white border border-black/[0.07] rounded-3xl shadow-[0_18px_45px_-20px_rgba(23,18,15,0.12)]';

  return (
    <div className="max-w-[1440px] mx-auto px-4 lg:px-8 py-8 space-y-14">
      <SeoManager
        title={`${product.name} | آرکا بیوتی`}
        description={product.shortDescription}
        product={product}
      />

      {/* TOP SPLIT: GALLERY + CONTIGUOUS PURCHASE MODULE */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {/* Gallery */}
        <div className="lg:col-span-6 space-y-3 lg:sticky lg:top-24">
          <div
            onPointerMove={(e) => {
              const rect = e.currentTarget.getBoundingClientRect();
              setZoomOrigin({
                x: Math.round(((e.clientX - rect.left) / rect.width) * 100),
                y: Math.round(((e.clientY - rect.top) / rect.height) * 100),
              });
            }}
            onClick={() => setZoomActive((z) => !z)}
            className={`relative aspect-[4/4.2] overflow-hidden cursor-zoom-in ${cardSurface}`}
          >
            <div
              className="w-full h-full transition-transform duration-300"
              style={{
                transform: zoomActive ? 'scale(1.65)' : 'scale(1)',
                transformOrigin: `${zoomOrigin.x}% ${zoomOrigin.y}%`,
              }}
            >
              {galleryMode === 'motion' ? (
                <div className="w-full h-full flex flex-col items-center justify-center p-8 bg-gradient-to-br from-[#FAF2E8] to-[#EFE1D1] text-center space-y-4">
                  <div className="w-44 h-44 rounded-3xl overflow-hidden shadow-lg animate-bounce">
                    <img
                      src={product.editorialImage || GENERATED_ASSETS.velvetLipstick}
                      alt={product.name}
                      referrerPolicy="no-referrer"
                      className="w-full h-full object-cover"
                    />
                  </div>
                  <p className="text-xs font-bold opacity-75">پیش‌نمایش نزدیک بافت و درخشش محصول</p>
                </div>
              ) : (
                <ProductVisual
                  product={product}
                  shadeHex={activeShade?.hex}
                  preferPhoto={galleryMode === 'photo'}
                  skin={skin}
                />
              )}
            </div>

            <span className="absolute bottom-3 left-3 px-3 py-1.5 rounded-full bg-white/85 backdrop-blur-sm text-[11px] font-medium flex items-center gap-1.5 pointer-events-none">
              <ZoomIn className="w-3.5 h-3.5" />
              <span>{zoomActive ? 'خروج از بزرگ‌نمایی' : 'کلیک برای زوم'}</span>
            </span>
          </div>

          <div className="grid grid-cols-3 gap-2.5">
            <button
              type="button"
              onClick={() => setGalleryMode('packshot')}
              className={`h-16 rounded-2xl border p-1.5 flex items-center justify-center gap-2 text-xs font-semibold ${
                galleryMode === 'packshot' ? 'border-[#17120F] bg-white' : 'border-current/20 bg-white/60'
              }`}
            >
              <span>نمای استودیویی</span>
            </button>
            {product.editorialImage && (
              <button
                type="button"
                onClick={() => setGalleryMode('photo')}
                className={`h-16 rounded-2xl border p-1.5 flex items-center justify-center gap-2 text-xs font-semibold ${
                  galleryMode === 'photo' ? 'border-[#17120F] bg-white' : 'border-current/20 bg-white/60'
                }`}
              >
                <span>عکس فضای واقعی</span>
              </button>
            )}
            <button
              type="button"
              onClick={() => setGalleryMode('motion')}
              className={`h-16 rounded-2xl border p-1.5 flex items-center justify-center gap-1.5 text-xs font-semibold ${
                galleryMode === 'motion' ? 'border-[#17120F] bg-white' : 'border-current/20 bg-white/60'
              }`}
            >
              <Play className="w-3.5 h-3.5" />
              <span>اسلات ویدیو / بافت</span>
            </button>
          </div>
        </div>

        {/* Purchase Module */}
        <div className={`lg:col-span-6 p-6 sm:p-8 space-y-6 ${cardSurface}`}>
          <div className="space-y-2 border-b border-current/15 pb-4">
            <div className="flex items-center justify-between text-xs opacity-70">
              <span>{product.brand} · {product.brandLatin}</span>
              <span className="tabular-nums">★ {toFa(product.rating)} ({toFa(product.reviewCount)} نظر)</span>
            </div>
            <h1
              className={`text-2xl sm:text-3xl leading-snug ${
                skin === 'glass' ? 'font-semibold' : 'font-extrabold tracking-tight'
              }`}
            >
              {product.name}
            </h1>
            <p className="text-sm opacity-80 leading-relaxed">{product.shortDescription}</p>
          </div>

          {/* Live Price & Stock */}
          <div className="flex flex-wrap items-center justify-between gap-3">
            <div className="flex items-baseline gap-3">
              <span className="text-2xl font-extrabold tabular-nums">{formatToman(finalUnitPrice)}</span>
              {product.salePrice && (
                <span className="text-sm line-through opacity-50 tabular-nums">{formatToman(product.price)}</span>
              )}
            </div>
            <span className="text-xs font-bold text-emerald-700 flex items-center gap-1">
              <CheckCircle2 className="w-4 h-4" />
              <span>{product.stockStatus === 'low_stock' ? 'تعداد محدود موجود در انبار' : 'موجود و آماده ارسال'}</span>
            </span>
          </div>

          {/* Shade Selector + Undertone Filter */}
          {product.shades.length > 0 && (
            <div className="space-y-3">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <span className="text-xs font-bold">
                  رنگ انتخابی: {activeShade?.name} ({activeShade?.undertone})
                </span>
                {product.shades.length > 2 && (
                  <div className="flex gap-1 text-[11px]">
                    {(['همه', 'سرد', 'خنثی', 'گرم'] as const).map((ut) => (
                      <button
                        key={ut}
                        type="button"
                        onClick={() => setUndertoneFilter(ut)}
                        className={`px-2 py-0.5 rounded-md border ${
                          undertoneFilter === ut ? 'bg-[#17120F] text-white border-[#17120F]' : 'border-current/20'
                        }`}
                      >
                        {ut}
                      </button>
                    ))}
                  </div>
                )}
              </div>

              <div className="flex flex-wrap gap-2.5">
                {visibleShades.map((sh) => (
                  <button
                    key={sh.id}
                    type="button"
                    onClick={() => setSelectedShadeId(sh.id)}
                    aria-label={sh.name}
                    className={`h-10 px-3 rounded-full border flex items-center gap-2 text-xs transition-all ${
                      sh.id === activeShade?.id
                        ? 'border-[#17120F] bg-white ring-2 ring-[#17120F]/20 font-bold'
                        : 'border-current/20 bg-white/50'
                    }`}
                  >
                    <span className="w-5 h-5 rounded-full border border-black/20 shrink-0" style={{ backgroundColor: sh.hex }} />
                    <span>{sh.name}</span>
                  </button>
                ))}
              </div>
            </div>
          )}

          {/* Size Selector */}
          <div className="space-y-2">
            <span className="text-xs font-bold block">حجم / بسته:</span>
            <div className="flex flex-wrap gap-2">
              {product.sizes.map((sz) => (
                <button
                  key={sz}
                  type="button"
                  onClick={() => setSelectedSize(sz)}
                  className={`h-10 px-4 rounded-xl border text-xs font-bold ${
                    selectedSize === sz ? 'bg-[#17120F] text-white border-[#17120F]' : 'bg-white/70 border-current/25'
                  }`}
                >
                  {sz}
                </button>
              ))}
            </div>
          </div>

          {/* Subscribe & Save */}
          <div className="border border-current/20 rounded-2xl p-3.5 bg-white/55 space-y-2">
            <label className="flex items-center justify-between cursor-pointer text-xs font-bold">
              <span>خرید یک‌باره</span>
              <input
                type="radio"
                name="subMode"
                checked={!isSubscription}
                onChange={() => setIsSubscription(false)}
                className="accent-[#17120F]"
              />
            </label>
            <label className="flex items-center justify-between cursor-pointer text-xs font-bold pt-2 border-t border-current/10">
              <span>ارسال دوره‌ای هر ۶۰ روز (۱۰٪ تخفیف ویژه اشتراک)</span>
              <input
                type="radio"
                name="subMode"
                checked={isSubscription}
                onChange={() => setIsSubscription(true)}
                className="accent-[#17120F]"
              />
            </label>
          </div>

          {/* Primary Actions */}
          <div className="flex gap-2.5">
            <button
              type="button"
              onClick={() => addToCart(product.id, activeShade?.id, selectedSize, 1, isSubscription)}
              className={`flex-1 h-12 rounded-full font-semibold text-sm flex items-center justify-center gap-2 transition-colors ${
                skin === 'modern'
                  ? 'bg-[#17120F] hover:bg-[#C82854] text-white'
                  : skin === 'classic'
                    ? 'bg-[#0D0B0C] hover:bg-[#B32645] text-white'
                    : 'bg-[#0B1218] hover:bg-[#2D9A95] text-white'
              }`}
            >
              <ShoppingBag className="w-4 h-4" />
              <span>افزودن به سبد خرید</span>
            </button>

            <button
              type="button"
              onClick={() => toggleWishlist(product.id)}
              aria-label="افزودن به علاقه‌مندی"
              className="w-12 h-12 rounded-2xl border border-current/25 bg-white/80 flex items-center justify-center"
            >
              <Heart className={`w-5 h-5 ${wishlist.includes(product.id) ? 'fill-rose-500 text-rose-500' : ''}`} />
            </button>
            <button
              type="button"
              onClick={() => toggleCompare(product.id)}
              aria-label="مقایسه"
              className="w-12 h-12 rounded-2xl border border-current/25 bg-white/80 flex items-center justify-center"
            >
              <Scale className="w-5 h-5" />
            </button>
          </div>

          {/* Delivery, Batch & Authenticity */}
          <div className="text-xs space-y-1.5 pt-2 border-t border-current/15 opacity-80">
            <p className="flex items-center gap-2"><Truck className="w-4 h-4 shrink-0" /><span>{getEstimatedDeliveryRange()}</span></p>
            <p className="flex items-center gap-2"><ShieldCheck className="w-4 h-4 shrink-0" /><span>اصالت کالا تضمین‌شده · {product.batchNote}</span></p>
            <p className="pt-1">ویژگی‌ها: {product.tags.join(' · ')}</p>
          </div>
        </div>
      </div>

      {/* TABS: SPECS, INGREDIENTS, HOW-TO, BEFORE & AFTER */}
      <section className={`p-6 sm:p-8 ${cardSurface}`}>
        <div className="flex flex-wrap gap-2 border-b border-current/15 pb-4 mb-6">
          {[
            { id: 'specs', label: 'مشخصات و مزایا' },
            { id: 'ingredients', label: 'مواد تشکیل‌دهنده (INCI)' },
            { id: 'howto', label: 'روش استفاده' },
            { id: 'beforeAfter', label: 'نتیجه بصری قبل و بعد' },
          ].map((tab) => (
            <button
              key={tab.id}
              type="button"
              onClick={() => setActiveTab(tab.id as typeof activeTab)}
              className={`h-10 px-4 rounded-xl text-xs font-bold transition-colors ${
                activeTab === tab.id ? 'bg-[#17120F] text-white' : 'bg-white/60 hover:bg-white'
              }`}
            >
              {tab.label}
            </button>
          ))}
        </div>

        {activeTab === 'specs' && (
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm leading-relaxed">
            <div className="space-y-3">
              <h3 className="font-bold text-base">درباره محصول</h3>
              <p className="opacity-85">{product.description}</p>
              <p className="text-xs opacity-70">مناسب برای پوست‌های: {product.skinTypes.join('، ')}</p>
            </div>
            <div className="space-y-2">
              <h3 className="font-bold text-base">مزایای کلیدی</h3>
              <ul className="space-y-2 text-xs">
                {product.keyBenefits.map((b) => (
                  <li key={b} className="flex items-center gap-2">
                    <Sparkles className="w-4 h-4 shrink-0 text-amber-600" />
                    <span>{b}</span>
                  </li>
                ))}
              </ul>
            </div>
          </div>
        )}

        {activeTab === 'ingredients' && (
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            {product.ingredients.map((ing) => (
              <div key={ing.inci} className="p-4 rounded-2xl bg-white/70 border border-current/15 space-y-1">
                <div className="flex justify-between text-xs">
                  <span className="font-bold">{ing.persianName}</span>
                  {ing.percentage && <span className="tabular-nums opacity-70">{ing.percentage}</span>}
                </div>
                <p className="text-[11px] font-latin-sans opacity-60">{ing.inci}</p>
                <p className="text-xs opacity-85 pt-1">{ing.benefit}</p>
              </div>
            ))}
          </div>
        )}

        {activeTab === 'howto' && (
          <ol className="space-y-3 text-sm">
            {product.howToUse.map((step, i) => (
              <li key={step} className="flex items-start gap-3">
                <span className="w-7 h-7 rounded-full bg-[#17120F] text-white text-xs font-bold flex items-center justify-center shrink-0 tabular-nums">
                  {toFa(i + 1)}
                </span>
                <span className="pt-1">{step}</span>
              </li>
            ))}
          </ol>
        )}

        {activeTab === 'beforeAfter' && (
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div className="p-5 rounded-2xl bg-white/70 border border-current/15 space-y-2">
              <span className="text-xs font-bold opacity-65">پیش از استفاده</span>
              <p className="text-sm leading-relaxed">بافت طبیعی بدون پوشش یا رطوبت تکمیلی؛ مناسب برای سنجش تفاوت درخشش و یکدستی رنگ.</p>
            </div>
            <div className="p-5 rounded-2xl bg-white/90 border border-current/25 space-y-2">
              <span className="text-xs font-bold text-emerald-700">بلافاصله پس از استفاده</span>
              <p className="text-sm leading-relaxed">فینیش {product.finish} با جلوه یکدست، حس راحتی سبک و ماندگاری متعادل در طول روز.</p>
            </div>
          </div>
        )}
      </section>

      {/* REVIEWS + RECHARTS DISTRIBUTION + Q&A */}
      <section className="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div className={`lg:col-span-7 p-6 sm:p-8 space-y-6 ${cardSurface}`}>
          <div className="flex flex-wrap items-center justify-between gap-3">
            <div>
              <h2 className="text-xl font-bold">نظرات خریداران ({toFa(product.reviewCount)})</h2>
              <p className="text-xs opacity-65">میانگین {toFa(product.rating)} از ۵</p>
            </div>
            <div className="flex flex-wrap gap-1.5 text-[11px]">
              {['همه', 'با تصویر', 'خشک', 'چرب', 'مختلط', 'حساس'].map((f) => (
                <button
                  key={f}
                  type="button"
                  onClick={() => setReviewSkinFilter(f)}
                  className={`px-2.5 py-1 rounded-lg border ${
                    reviewSkinFilter === f ? 'bg-[#17120F] text-white border-[#17120F]' : 'bg-white/70 border-current/20'
                  }`}
                >
                  {f}
                </button>
              ))}
            </div>
          </div>

          <div className="h-44 w-full" dir="ltr">
            <ResponsiveContainer width="100%" height="100%">
              <BarChart data={ratingChartData} layout="vertical" margin={{ left: 10, right: 10 }}>
                <XAxis type="number" hide />
                <YAxis type="category" dataKey="label" width={40} tick={{ fontSize: 11 }} />
                <Tooltip />
                <Bar dataKey="count" fill={product.accentColor} radius={[0, 6, 6, 0]} />
              </BarChart>
            </ResponsiveContainer>
          </div>

          <div className="space-y-3">
            {filteredReviews.map((rev) => (
              <div key={rev.id} className="p-4 rounded-2xl bg-white/75 border border-current/15 space-y-1.5">
                <div className="flex flex-wrap items-center justify-between gap-2 text-xs">
                  <span className="font-bold">
                    {rev.author} · پوست {rev.skinType} ({rev.skinTone})
                  </span>
                  <span className="opacity-60 tabular-nums">{rev.date} · ★ {toFa(rev.rating)}</span>
                </div>
                <p className="text-sm leading-relaxed">{rev.comment}</p>
                {rev.shadeBought && (
                  <p className="text-[11px] opacity-65">رنگ خریداری‌شده: {rev.shadeBought}</p>
                )}
              </div>
            ))}
          </div>
        </div>

        {/* Q&A + Pairing */}
        <div className="lg:col-span-5 space-y-6">
          <div className={`p-6 space-y-4 ${cardSurface}`}>
            <h3 className="text-lg font-bold flex items-center gap-2">
              <HelpCircle className="w-5 h-5" />
              <span>پرسش و پاسخ محصول</span>
            </h3>
            <div className="space-y-3">
              {qaList.map((item, idx) => (
                <div key={idx} className="p-3 rounded-xl bg-white/70 border border-current/15 text-xs space-y-1">
                  <p className="font-bold">پرسش: {item.q}</p>
                  <p className="opacity-80">پاسخ آرکا: {item.a}</p>
                </div>
              ))}
            </div>
            <form
              onSubmit={(e) => {
                e.preventDefault();
                if (!qaInput.trim()) return;
                setQaList([
                  { q: qaInput.trim(), a: 'کارشناسان آرکا به زودی پاسخ دقیق را همین‌جا منتشر می‌کنند.' },
                  ...qaList,
                ]);
                setQaInput('');
                showToast('پرسش شما ثبت شد');
              }}
              className="flex gap-2"
            >
              <input
                type="text"
                value={qaInput}
                onChange={(e) => setQaInput(e.target.value)}
                placeholder="سوال خود را بپرسید..."
                className="flex-1 h-10 px-3 rounded-xl bg-white border border-current/25 text-xs"
              />
              <button type="submit" className="h-10 px-4 rounded-xl bg-[#17120F] text-white text-xs font-bold">
                ارسال
              </button>
            </form>
          </div>

          {pairingProducts.length > 0 && (
            <div className={`p-6 space-y-3 ${cardSurface}`}>
              <h3 className="text-base font-bold">کامل کن با</h3>
              {pairingProducts.map((pp) => (
                <div key={pp.id} className="flex items-center gap-3 p-2.5 rounded-2xl bg-white/70 border border-current/15">
                  <button
                    type="button"
                    onClick={() => navigateWithTransition(() => navigate(`/${skin}/product/${pp.id}`))}
                    className="w-12 h-12 rounded-xl bg-white overflow-hidden shrink-0"
                  >
                    <img
                      src={pp.editorialImage || GENERATED_ASSETS.velvetLipstick}
                      alt={pp.name}
                      referrerPolicy="no-referrer"
                      className="w-full h-full object-cover"
                    />
                  </button>
                  <div className="flex-1 min-w-0">
                    <p className="text-xs font-bold truncate">{pp.name}</p>
                    <p className="text-[11px] opacity-70 tabular-nums">{formatToman(getEffectivePrice(pp))}</p>
                  </div>
                  <button
                    type="button"
                    onClick={() => addToCart(pp.id)}
                    className="h-8 px-3 rounded-full bg-[#17120F] text-white text-[11px]"
                  >
                    + سبد
                  </button>
                </div>
              ))}
            </div>
          )}
        </div>
      </section>

      {/* RECENTLY VIEWED */}
      {recentProducts.length > 0 && (
        <section className="space-y-4">
          <h3 className="text-lg font-bold">بازدیدهای اخیر شما</h3>
          <div className="grid grid-cols-2 sm:grid-cols-4 gap-4">
            {recentProducts.map((rp) => (
              <button
                key={rp.id}
                type="button"
                onClick={() => navigateWithTransition(() => navigate(`/${skin}/product/${rp.id}`))}
                className={`p-3 text-right flex items-center gap-3 ${cardSurface}`}
              >
                <div className="w-12 h-12 rounded-xl bg-white/80 overflow-hidden shrink-0">
                  <img
                    src={rp.editorialImage || GENERATED_ASSETS.velvetLipstick}
                    alt={rp.name}
                    referrerPolicy="no-referrer"
                    className="w-full h-full object-cover"
                  />
                </div>
                <div className="min-w-0">
                  <p className="text-xs font-bold truncate">{rp.name}</p>
                  <p className="text-[11px] opacity-65 tabular-nums">{formatToman(getEffectivePrice(rp))}</p>
                </div>
              </button>
            ))}
          </div>
        </section>
      )}

      {/* Mobile Sticky Add-to-Cart Bar */}
      <div className="lg:hidden fixed bottom-14 inset-x-0 z-40 px-3 py-2 bg-white/95 backdrop-blur-md border-t border-black/10 flex items-center justify-between gap-3">
        <div className="min-w-0">
          <p className="text-[11px] opacity-65 truncate">{activeShade?.name ?? product.subCategory}</p>
          <p className="text-sm font-extrabold tabular-nums">{formatToman(finalUnitPrice)}</p>
        </div>
        <button
          type="button"
          onClick={() => addToCart(product.id, activeShade?.id, selectedSize, 1, isSubscription)}
          className="h-10 px-4 rounded-full bg-[#17120F] text-white text-xs font-bold flex items-center gap-1.5 shrink-0"
        >
          <ShoppingBag className="w-3.5 h-3.5" />
          <span>افزودن به سبد</span>
        </button>
      </div>
    </div>
  );
};
