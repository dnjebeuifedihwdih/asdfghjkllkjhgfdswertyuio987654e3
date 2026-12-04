import React, { useEffect, useMemo, useState } from 'react';
import { LayoutGrid, List, RotateCcw, Scale, SlidersHorizontal, Square } from 'lucide-react';
import { useSearchParams } from 'react-router-dom';
import { BRANDS, CATEGORIES } from '../core/catalog';
import { SeoManager } from '../core/components/SeoManager';
import { filterAndSortProducts, type ProductFilterOptions } from '../core/shopEngine';
import { useArkaStore } from '../core/store';
import type { CategoryId, SkinId, SkinType, Undertone } from '../core/types';
import { formatToman, toFa } from '../core/utils';
import { ClassicProductCard } from '../skins/classic/ClassicProductCard';
import { GlassProductCard } from '../skins/glass/GlassProductCard';
import { ModernProductCard } from '../skins/modern/ModernProductCard';

interface ShopPageProps {
  skin: SkinId;
}

export const ShopPage: React.FC<ShopPageProps> = ({ skin }) => {
  const [searchParams] = useSearchParams();
  const initialCat = (searchParams.get('cat') as CategoryId | null) ?? 'all';
  const initialBrand = searchParams.get('brand') ?? 'all';
  const initialSort = (searchParams.get('sort') as ProductFilterOptions['sortBy'] | null) ?? 'popular';
  const initialQuery = searchParams.get('q') ?? '';

  const [category, setCategory] = useState<CategoryId | 'all'>(initialCat);
  const [brand, setBrand] = useState<string>(initialBrand);
  const [skinType, setSkinType] = useState<SkinType | 'all'>('all');
  const [undertone, setUndertone] = useState<Undertone | 'all'>('all');
  const [tag, setTag] = useState<string>('all');
  const [inStockOnly, setInStockOnly] = useState(false);
  const [maxPrice, setMaxPrice] = useState<number>(4_000_000);
  const [query, setQuery] = useState(initialQuery);
  const [sortBy, setSortBy] = useState<ProductFilterOptions['sortBy']>(initialSort);
  const [layoutMode, setLayoutMode] = useState<'grid' | 'large' | 'list'>('grid');
  const [visibleCount, setVisibleCount] = useState(12);
  const [isFiltering, setIsFiltering] = useState(false);
  const [mobileFiltersOpen, setMobileFiltersOpen] = useState(false);

  const compareIds = useArkaStore((s) => s.compareIds);
  const setCompareOpen = useArkaStore((s) => s.setCompareOpen);

  useEffect(() => {
    setCategory((searchParams.get('cat') as CategoryId | null) ?? 'all');
    setBrand(searchParams.get('brand') ?? 'all');
    if (searchParams.get('q') !== null) {
      setQuery(searchParams.get('q') ?? '');
    }
  }, [searchParams]);

  const filtered = useMemo(
    () =>
      filterAndSortProducts({
        category,
        brand,
        skinType,
        undertone,
        tag,
        inStockOnly,
        maxPrice,
        query,
        sortBy,
      }),
    [category, brand, skinType, undertone, tag, inStockOnly, maxPrice, query, sortBy],
  );

  const triggerBriefSkeleton = (fn: () => void) => {
    setIsFiltering(true);
    fn();
    setTimeout(() => setIsFiltering(false), 180);
  };

  const resetFilters = () => {
    triggerBriefSkeleton(() => {
      setCategory('all');
      setBrand('all');
      setSkinType('all');
      setUndertone('all');
      setTag('all');
      setInStockOnly(false);
      setMaxPrice(4_000_000);
      setQuery('');
      setSortBy('popular');
    });
  };

  const CardComponent =
    skin === 'classic'
      ? ClassicProductCard
      : skin === 'glass'
        ? GlassProductCard
        : ModernProductCard;

  const panelClass =
    skin === 'glass'
      ? 'bg-white border border-[#0B1218]/[0.07] rounded-3xl p-5 shadow-[0_14px_34px_-22px_rgba(11,18,24,0.12)]'
      : skin === 'classic'
        ? 'bg-white border border-[#0D0B0C]/[0.08] rounded-3xl p-5 shadow-[0_18px_45px_-24px_rgba(13,11,12,0.14)]'
        : 'bg-white border border-black/[0.07] rounded-3xl p-5 shadow-[0_18px_45px_-20px_rgba(23,18,15,0.12)]';

  const activeChips: { label: string; clear: () => void }[] = [];
  if (category !== 'all') {
    const catTitle = CATEGORIES.find((c) => c.id === category)?.title ?? category;
    activeChips.push({ label: `دسته: ${catTitle}`, clear: () => setCategory('all') });
  }
  if (brand !== 'all') activeChips.push({ label: `برند: ${brand}`, clear: () => setBrand('all') });
  if (skinType !== 'all') activeChips.push({ label: `پوست: ${skinType}`, clear: () => setSkinType('all') });
  if (undertone !== 'all') activeChips.push({ label: `ته‌رنگ: ${undertone}`, clear: () => setUndertone('all') });
  if (tag !== 'all') activeChips.push({ label: tag, clear: () => setTag('all') });
  if (inStockOnly) activeChips.push({ label: 'فقط موجود', clear: () => setInStockOnly(false) });

  return (
    <div className="max-w-[1440px] mx-auto px-4 lg:px-8 py-8 space-y-6">
      <SeoManager
        title="فروشگاه آرکا بیوتی | لوازم آرایشی، مراقبت از پوست و عطر"
        description="فیلتر بر اساس نوع پوست، آندرتون رنگ، برند و دسته‌بندی با ارسال سریع و اصالت کالا."
      />

      {/* Top Header + Controls */}
      <div className="flex flex-wrap items-end justify-between gap-4">
        <div>
          <p className="text-xs opacity-65">کاتالوگ کامل آرکا بیوتی</p>
          <h1
            className={`text-3xl sm:text-4xl mt-1 ${
              skin === 'glass' ? 'font-light' : 'font-extrabold tracking-tight'
            }`}
          >
            فروشگاه تخصصی زیبایی ({toFa(filtered.length)} محصول)
          </h1>
        </div>

        <div className="flex flex-wrap items-center gap-2.5">
          {compareIds.length > 0 && (
            <button
              type="button"
              onClick={() => setCompareOpen(true)}
              className="h-10 px-3.5 rounded-xl bg-[#17120F] text-white text-xs font-bold flex items-center gap-1.5"
            >
              <Scale className="w-3.5 h-3.5" />
              <span>مقایسه ({toFa(compareIds.length)})</span>
            </button>
          )}

          <button
            type="button"
            onClick={() => setMobileFiltersOpen((v) => !v)}
            className="lg:hidden h-10 px-3.5 rounded-xl border border-current/25 bg-white/80 text-xs font-bold flex items-center gap-1.5"
          >
            <SlidersHorizontal className="w-4 h-4" />
            <span>فیلترها</span>
          </button>

          <select
            aria-label="مرتب‌سازی"
            value={sortBy}
            onChange={(e) => setSortBy(e.target.value as ProductFilterOptions['sortBy'])}
            className="h-10 px-3 rounded-xl border border-current/25 bg-white/85 text-xs font-medium"
          >
            <option value="popular">محبوب‌ترین</option>
            <option value="newest">جدیدترین</option>
            <option value="rating">بیشترین امتیاز</option>
            <option value="price_asc">ارزان‌ترین</option>
            <option value="price_desc">گران‌ترین</option>
          </select>

          <div className="hidden sm:flex items-center gap-1 bg-white/75 border border-current/20 rounded-xl p-1">
            <button
              type="button"
              onClick={() => setLayoutMode('grid')}
              aria-label="نمای شبکه‌ای"
              className={`w-8 h-8 rounded-lg flex items-center justify-center ${
                layoutMode === 'grid' ? 'bg-[#17120F] text-white' : 'opacity-65'
              }`}
            >
              <LayoutGrid className="w-4 h-4" />
            </button>
            <button
              type="button"
              onClick={() => setLayoutMode('large')}
              aria-label="نمای کارت بزرگ"
              className={`w-8 h-8 rounded-lg flex items-center justify-center ${
                layoutMode === 'large' ? 'bg-[#17120F] text-white' : 'opacity-65'
              }`}
            >
              <Square className="w-4 h-4" />
            </button>
            <button
              type="button"
              onClick={() => setLayoutMode('list')}
              aria-label="نمای لیستی"
              className={`w-8 h-8 rounded-lg flex items-center justify-center ${
                layoutMode === 'list' ? 'bg-[#17120F] text-white' : 'opacity-65'
              }`}
            >
              <List className="w-4 h-4" />
            </button>
          </div>
        </div>
      </div>

      {/* Category Quick Bar */}
      <div className="flex items-center gap-2 overflow-x-auto no-scrollbar py-1">
        <button
          type="button"
          onClick={() => triggerBriefSkeleton(() => setCategory('all'))}
          className={`h-9 px-4 rounded-full text-xs font-bold shrink-0 border transition-colors ${
            category === 'all'
              ? 'bg-[#17120F] text-white border-[#17120F]'
              : 'bg-white/75 border-current/20 hover:border-current'
          }`}
        >
          همه دسته‌ها
        </button>
        {CATEGORIES.map((c) => (
          <button
            key={c.id}
            type="button"
            onClick={() => triggerBriefSkeleton(() => setCategory(c.id))}
            className={`h-9 px-4 rounded-full text-xs font-bold shrink-0 border transition-colors ${
              category === c.id
                ? 'bg-[#17120F] text-white border-[#17120F]'
                : 'bg-white/75 border-current/20 hover:border-current'
            }`}
          >
            {c.title}
          </button>
        ))}
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        {/* Filter Sidebar */}
        <aside className={`lg:col-span-3 space-y-5 ${mobileFiltersOpen ? 'block' : 'hidden lg:block'}`}>
          <div className={`${panelClass} space-y-5`}>
            <div className="flex items-center justify-between border-b border-current/15 pb-3">
              <h2 className="text-sm font-extrabold">فیلتر تخصصی</h2>
              <button
                type="button"
                onClick={resetFilters}
                className="text-xs opacity-70 hover:opacity-100 flex items-center gap-1"
              >
                <RotateCcw className="w-3.5 h-3.5" />
                <span>پاک کردن</span>
              </button>
            </div>

            <div>
              <label className="block text-xs font-bold mb-1.5">جستجو در نام و ترکیب</label>
              <input
                type="search"
                value={query}
                onChange={(e) => setQuery(e.target.value)}
                placeholder="مثلاً هیالورونیک، رژلب..."
                className="w-full h-9 px-3 rounded-xl border border-current/25 bg-white text-xs"
              />
            </div>

            <div>
              <label className="block text-xs font-bold mb-1.5">برند</label>
              <select
                value={brand}
                onChange={(e) => triggerBriefSkeleton(() => setBrand(e.target.value))}
                className="w-full h-9 px-3 rounded-xl border border-current/25 bg-white text-xs"
              >
                <option value="all">همه برندها</option>
                {BRANDS.map((b) => (
                  <option key={b.id} value={b.id}>
                    {b.id}
                  </option>
                ))}
              </select>
            </div>

            <div>
              <label className="block text-xs font-bold mb-1.5">نوع پوست</label>
              <div className="flex flex-wrap gap-1.5">
                {(['all', 'خشک', 'چرب', 'مختلط', 'حساس', 'نرمال'] as const).map((st) => (
                  <button
                    key={st}
                    type="button"
                    onClick={() => triggerBriefSkeleton(() => setSkinType(st))}
                    className={`px-2.5 py-1 rounded-lg text-[11px] border ${
                      skinType === st
                        ? 'bg-[#17120F] text-white border-[#17120F]'
                        : 'bg-white/70 border-current/20'
                    }`}
                  >
                    {st === 'all' ? 'همه' : st}
                  </button>
                ))}
              </div>
            </div>

            <div>
              <label className="block text-xs font-bold mb-1.5">ته‌رنگ (آندرتون)</label>
              <div className="flex flex-wrap gap-1.5">
                {(['all', 'سرد', 'خنثی', 'گرم'] as const).map((ut) => (
                  <button
                    key={ut}
                    type="button"
                    onClick={() => triggerBriefSkeleton(() => setUndertone(ut))}
                    className={`px-2.5 py-1 rounded-lg text-[11px] border ${
                      undertone === ut
                        ? 'bg-[#17120F] text-white border-[#17120F]'
                        : 'bg-white/70 border-current/20'
                    }`}
                  >
                    {ut === 'all' ? 'همه' : ut}
                  </button>
                ))}
              </div>
            </div>

            <div>
              <label className="block text-xs font-bold mb-1.5">ویژگی فرمولاسیون</label>
              <div className="flex flex-wrap gap-1.5">
                {(['all', 'وگان', 'بدون تست حیوانی', 'بدون پارابن', 'فرمول سبک'] as const).map((t) => (
                  <button
                    key={t}
                    type="button"
                    onClick={() => triggerBriefSkeleton(() => setTag(t))}
                    className={`px-2.5 py-1 rounded-lg text-[11px] border ${
                      tag === t
                        ? 'bg-[#17120F] text-white border-[#17120F]'
                        : 'bg-white/70 border-current/20'
                    }`}
                  >
                    {t === 'all' ? 'همه' : t}
                  </button>
                ))}
              </div>
            </div>

            <div>
              <div className="flex justify-between text-xs font-bold mb-1">
                <span>حداکثر قیمت</span>
                <span className="tabular-nums">{formatToman(maxPrice)}</span>
              </div>
              <input
                type="range"
                min={400_000}
                max={4_000_000}
                step={100_000}
                value={maxPrice}
                onChange={(e) => setMaxPrice(Number(e.target.value))}
                className="w-full accent-[#17120F]"
              />
            </div>

            <label className="flex items-center justify-between text-xs font-bold cursor-pointer pt-1">
              <span>فقط کالاهای موجود</span>
              <input
                type="checkbox"
                checked={inStockOnly}
                onChange={(e) => setInStockOnly(e.target.checked)}
                className="w-4 h-4 accent-[#17120F]"
              />
            </label>
          </div>
        </aside>

        {/* Product Grid */}
        <div className="lg:col-span-9 space-y-5">
          {activeChips.length > 0 && (
            <div className="flex flex-wrap items-center gap-2">
              {activeChips.map((chip) => (
                <button
                  key={chip.label}
                  type="button"
                  onClick={() => triggerBriefSkeleton(chip.clear)}
                  className="px-3 py-1 rounded-full bg-white/85 border border-current/25 text-xs flex items-center gap-1.5 hover:bg-rose-50"
                >
                  <span>{chip.label}</span>
                  <span>×</span>
                </button>
              ))}
            </div>
          )}

          {isFiltering ? (
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
              {[1, 2, 3, 4, 5, 6].map((n) => (
                <div key={n} className="h-80 rounded-3xl bg-black/8 animate-pulse" />
              ))}
            </div>
          ) : filtered.length === 0 ? (
            <div className={`${panelClass} py-16 text-center space-y-4`}>
              <h3 className="text-xl font-bold">محصولی با این فیلترها پیدا نشد</h3>
              <p className="text-sm opacity-70">پیشنهاد می‌کنیم فیلتر قیمت یا نوع پوست را بازتر تنظیم کنید.</p>
              <button
                type="button"
                onClick={resetFilters}
                className="h-10 px-6 rounded-full bg-[#17120F] text-white text-xs font-bold"
              >
                نمایش دوباره همه محصولات
              </button>
            </div>
          ) : (
            <>
              <div
                className={
                  layoutMode === 'list'
                    ? 'space-y-4'
                    : layoutMode === 'large'
                      ? 'grid grid-cols-1 md:grid-cols-2 gap-6'
                      : 'grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6'
                }
              >
                {filtered.slice(0, visibleCount).map((p) => (
                  <CardComponent key={p.id} product={p} layoutMode={layoutMode} />
                ))}
              </div>

              {visibleCount < filtered.length && (
                <div className="pt-4 text-center">
                  <button
                    type="button"
                    onClick={() => setVisibleCount((v) => v + 9)}
                    className="h-11 px-8 rounded-full border border-current/25 bg-white/80 text-xs font-bold hover:bg-[#17120F] hover:text-white transition-colors"
                  >
                    نمایش محصولات بیشتر ({toFa(filtered.length - visibleCount)} مورد باقی‌مانده)
                  </button>
                </div>
              )}
            </>
          )}
        </div>
      </div>
    </div>
  );
};
