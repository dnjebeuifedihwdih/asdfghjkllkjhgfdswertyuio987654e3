import React, { useEffect, useState } from 'react';
import {
  ArrowUpLeft,
  Heart,
  Home,
  Instagram,
  MapPin,
  Phone,
  Search,
  ShoppingBag,
  Sparkles,
  Store,
  User,
  X,
} from 'lucide-react';
import { Link, NavLink, Outlet, useNavigate } from 'react-router-dom';
import { CATEGORIES, PRODUCTS } from '../../core/catalog';
import { GENERATED_ASSETS } from '../../core/media';
import { filterAndSortProducts, getEffectivePrice } from '../../core/shopEngine';
import { useArkaStore } from '../../core/store';
import { formatToman, navigateWithTransition, toFa } from '../../core/utils';
import { MODERN_CONFIG } from './config';
import { ModernCartDrawer } from './ModernCartDrawer';

export const ModernLayout: React.FC = () => {
  const navigate = useNavigate();
  const [megaOpen, setMegaOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const [showPreloader, setShowPreloader] = useState(true);

  const setActiveSkin = useArkaStore((s) => s.setActiveSkin);
  const cartCount = useArkaStore((s) => s.cart.reduce((sum, i) => sum + i.qty, 0));
  const wishlistCount = useArkaStore((s) => s.wishlist.length);
  const setCartOpen = useArkaStore((s) => s.setCartOpen);
  const isSearchOpen = useArkaStore((s) => s.isSearchOpen);
  const setSearchOpen = useArkaStore((s) => s.setSearchOpen);
  const recentSearches = useArkaStore((s) => s.recentSearches);
  const recordSearch = useArkaStore((s) => s.recordSearch);

  useEffect(() => {
    setActiveSkin('modern');
  }, [setActiveSkin]);

  useEffect(() => {
    const timer = setTimeout(() => setShowPreloader(false), 450);
    return () => clearTimeout(timer);
  }, []);

  const searchResults = searchQuery.trim()
    ? filterAndSortProducts({ query: searchQuery }).slice(0, 6)
    : PRODUCTS.slice(0, 4);

  return (
    <div className="min-h-screen bg-[#FBF8F4] text-[#17120F] flex flex-col">
      {/* Sleek Editorial Preloader */}
      {showPreloader && (
        <div className="fixed inset-0 z-[120] bg-[#17120F] text-[#FBF8F4] flex flex-col items-center justify-center gap-3 transition-opacity duration-500">
          <div className="w-12 h-12 rounded-2xl bg-[#C82854] text-white font-black text-xl flex items-center justify-center -rotate-6 shadow-xl">
            آ
          </div>
          <span className="text-3xl sm:text-4xl font-light tracking-tight">
            آرکا <strong className="font-extrabold">بیوتی</strong>
          </span>
          <span className="font-classic-latin italic text-xs tracking-widest text-white/60">
            STUDIO MODERNE
          </span>
        </div>
      )}

      {/* Slim Editorial Announcement Ribbon */}
      <div className="bg-[#17120F] text-[#FBF8F4] text-[11px] py-2 px-4 text-center font-normal tracking-wide">
        {MODERN_CONFIG.announcement}
      </div>

      {/* Rounded Floating Modern Header */}
      <header className="sticky top-3 z-50 px-3 sm:px-6 pointer-events-none">
        <div className="pointer-events-auto max-w-[1400px] mx-auto h-16 px-4 sm:px-7 rounded-full bg-[#FBF8F4]/90 backdrop-blur-xl border border-black/[0.09] shadow-[0_16px_42px_-18px_rgba(23,18,15,0.24)] flex items-center justify-between gap-4 lg:gap-8">
          {/* Zone 1: Brand Wordmark + Subtle Tilted Studio Mark */}
          <Link
            to="/modern"
            className="flex items-center gap-2.5 text-lg sm:text-xl font-black tracking-tight text-[#17120F] whitespace-nowrap shrink-0 group"
          >
            <span className="w-8 h-8 rounded-xl bg-[#17120F] group-hover:bg-[#C82854] text-white text-sm font-black flex items-center justify-center -rotate-6 group-hover:rotate-0 transition-all duration-300 shadow-sm">
              آ
            </span>
            <span>آرکا بیوتی</span>
          </Link>

          {/* Zone 2: Clean Single-Line Nav Links */}
          <nav className="hidden lg:flex items-center gap-1.5 text-[13px] font-semibold text-[#17120F]/80">
            <div
              className="relative"
              onMouseEnter={() => setMegaOpen(true)}
              onMouseLeave={() => setMegaOpen(false)}
            >
              <NavLink
                to="/modern/shop"
                className={({ isActive }) =>
                  `px-4 py-2 rounded-full transition-colors whitespace-nowrap shrink-0 ${
                    isActive
                      ? 'bg-[#17120F] text-white'
                      : 'hover:bg-black/[0.05] hover:text-[#17120F]'
                  }`
                }
              >
                فروشگاه
              </NavLink>
              {megaOpen && (
                <div className="absolute right-0 top-full pt-3 w-[700px] z-50">
                  <div className="bg-white border border-black/[0.08] rounded-[32px] p-6 shadow-[0_32px_70px_-20px_rgba(23,18,15,0.22)] grid grid-cols-12 gap-6">
                    <div className="col-span-7 grid grid-cols-2 gap-2">
                      {CATEGORIES.map((cat) => (
                        <button
                          key={cat.id}
                          type="button"
                          onClick={() => {
                            setMegaOpen(false);
                            navigateWithTransition(() => navigate(`/modern/shop?cat=${cat.id}`));
                          }}
                          className="text-right p-3 rounded-2xl hover:bg-[#F7F3EE] transition-colors flex items-center justify-between gap-2"
                        >
                          <div className="min-w-0">
                            <span className="block text-sm font-bold">{cat.title}</span>
                            <span className="block text-[11px] opacity-60 truncate mt-0.5">
                              {cat.subtitle}
                            </span>
                          </div>
                          <span
                            className="w-2.5 h-2.5 rounded-full shrink-0"
                            style={{ backgroundColor: cat.accent }}
                          />
                        </button>
                      ))}
                    </div>
                    <div className="col-span-5 rounded-[26px] overflow-hidden relative bg-[#F7F3EE] flex flex-col justify-end p-5 min-h-[240px]">
                      <img
                        src={MODERN_CONFIG.imageSlots.lipstickEditorial.src}
                        alt="آزمون کشف رنگ هوشمند"
                        referrerPolicy="no-referrer"
                        className="absolute inset-0 w-full h-full object-cover"
                      />
                      <div className="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent" />
                      <div className="relative z-10 text-white space-y-2">
                        <span className="text-[11px] text-white/75">مشاوره رنگ هوشمند</span>
                        <h4 className="text-base font-bold leading-snug">
                          سایه دقیق پوستت را کشف کن
                        </h4>
                        <button
                          type="button"
                          onClick={() => {
                            setMegaOpen(false);
                            navigateWithTransition(() => navigate('/modern/quiz'));
                          }}
                          className="h-9 px-4 rounded-full bg-white text-[#17120F] text-xs font-bold hover:bg-[#C82854] hover:text-white transition-colors"
                        >
                          شروع آزمون
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              )}
            </div>

            <NavLink
              to="/modern/quiz"
              className={({ isActive }) =>
                `px-4 py-2 rounded-full transition-colors whitespace-nowrap shrink-0 ${
                  isActive
                    ? 'bg-[#17120F] text-white'
                    : 'hover:bg-black/[0.05] hover:text-[#17120F]'
                }`
              }
            >
              آزمون کشف رنگ
            </NavLink>
            <NavLink
              to="/modern/routine"
              className={({ isActive }) =>
                `px-4 py-2 rounded-full transition-colors whitespace-nowrap shrink-0 ${
                  isActive
                    ? 'bg-[#17120F] text-white'
                    : 'hover:bg-black/[0.05] hover:text-[#17120F]'
                }`
              }
            >
              روتین و ست هدیه
            </NavLink>
            <NavLink
              to="/modern/journal"
              className={({ isActive }) =>
                `px-4 py-2 rounded-full transition-colors whitespace-nowrap shrink-0 ${
                  isActive
                    ? 'bg-[#17120F] text-white'
                    : 'hover:bg-black/[0.05] hover:text-[#17120F]'
                }`
              }
            >
              مجله و گالری
            </NavLink>
            <NavLink
              to="/modern/account"
              className={({ isActive }) =>
                `px-4 py-2 rounded-full transition-colors whitespace-nowrap shrink-0 ${
                  isActive
                    ? 'bg-[#17120F] text-white'
                    : 'hover:bg-black/[0.05] hover:text-[#17120F]'
                }`
              }
            >
              حساب و باشگاه
            </NavLink>
          </nav>

          {/* Zone 3: Rounded Action Cluster */}
          <div className="flex items-center gap-1.5 shrink-0">
            <button
              type="button"
              onClick={() => setSearchOpen(true)}
              aria-label="جستجو"
              className="w-10 h-10 rounded-full bg-white border border-black/[0.07] hover:border-black/25 flex items-center justify-center transition-colors"
            >
              <Search className="w-4 h-4" />
            </button>

            <button
              type="button"
              onClick={() => navigateWithTransition(() => navigate('/modern/wishlist'))}
              aria-label="علاقه‌مندی‌ها"
              className="relative w-10 h-10 rounded-full bg-white border border-black/[0.07] hover:border-black/25 flex items-center justify-center transition-colors"
            >
              <Heart className="w-4 h-4" />
              {wishlistCount > 0 && (
                <span className="absolute -top-1 -left-1 w-4 h-4 rounded-full bg-[#C82854] text-white text-[10px] font-bold flex items-center justify-center tabular-nums">
                  {toFa(wishlistCount)}
                </span>
              )}
            </button>

            <button
              type="button"
              onClick={() => setCartOpen(true)}
              className="h-10 px-4 sm:px-5 rounded-full bg-[#17120F] hover:bg-[#C82854] text-white text-xs font-bold flex items-center gap-2 transition-colors whitespace-nowrap shadow-sm"
            >
              <ShoppingBag className="w-3.5 h-3.5" />
              <span>سبد خرید</span>
              <span className="px-1.5 py-0.5 rounded-full bg-white/15 tabular-nums text-[11px]">
                {toFa(cartCount)}
              </span>
            </button>
          </div>
        </div>
      </header>

      {/* Editorial Search Overlay */}
      {isSearchOpen && (
        <div
          className="fixed inset-0 z-[95] bg-[#17120F]/45 backdrop-blur-sm flex items-start justify-center p-4 pt-16"
          role="dialog"
          aria-modal="true"
          aria-label="جستجوی محصولات"
        >
          <div className="w-full max-w-2xl bg-[#FBF8F4] border border-black/10 rounded-[34px] p-6 shadow-2xl space-y-4">
            <div className="flex items-center gap-2">
              <div className="relative flex-1">
                <Search className="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 opacity-50" />
                <input
                  type="search"
                  autoFocus
                  value={searchQuery}
                  onChange={(e) => setSearchQuery(e.target.value)}
                  onKeyDown={(e) => {
                    if (e.key === 'Enter' && searchQuery.trim()) {
                      recordSearch(searchQuery);
                      setSearchOpen(false);
                      navigateWithTransition(() =>
                        navigate(`/modern/shop?q=${encodeURIComponent(searchQuery)}`)
                      );
                    }
                  }}
                  placeholder="نام محصول، برند یا ماده مؤثر..."
                  className="w-full h-11 pr-11 pl-4 rounded-full border border-black/15 bg-white text-sm"
                />
              </div>
              <button
                type="button"
                onClick={() => setSearchOpen(false)}
                aria-label="بستن جستجو"
                className="w-11 h-11 rounded-full bg-white border border-black/10 flex items-center justify-center"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <div className="flex flex-wrap gap-1.5 items-center">
              <span className="text-[11px] opacity-55 ml-1">جستجوهای اخیر:</span>
              {recentSearches.map((q) => (
                <button
                  key={q}
                  type="button"
                  onClick={() => setSearchQuery(q)}
                  className="px-3 py-1 rounded-full bg-white border border-black/10 text-xs hover:border-black/30"
                >
                  {q}
                </button>
              ))}
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-80 overflow-y-auto">
              {searchResults.map((p) => (
                <button
                  key={p.id}
                  type="button"
                  onClick={() => {
                    recordSearch(p.name);
                    setSearchOpen(false);
                    navigateWithTransition(() => navigate(`/modern/product/${p.id}`));
                  }}
                  className="flex items-center gap-3 p-2.5 rounded-2xl bg-white border border-black/[0.06] hover:border-black/25 text-right"
                >
                  <div className="w-12 h-12 rounded-xl bg-[#F7F3EE] shrink-0 overflow-hidden">
                    <img
                      src={p.editorialImage || GENERATED_ASSETS.velvetLipstick}
                      alt={p.name}
                      referrerPolicy="no-referrer"
                      className="w-full h-full object-cover"
                    />
                  </div>
                  <div className="min-w-0 flex-1">
                    <p className="text-xs font-bold truncate">{p.name}</p>
                    <p className="text-[11px] opacity-60 tabular-nums">
                      {formatToman(getEffectivePrice(p))}
                    </p>
                  </div>
                </button>
              ))}
            </div>
          </div>
        </div>
      )}

      {/* Main Content */}
      <main className="flex-1 pb-24 lg:pb-0">
        <Outlet />
      </main>

      {/* Rounded Bento Modern Footer */}
      <div className="px-3 sm:px-6 pb-20 lg:pb-6 mt-16">
        <footer className="max-w-[1440px] mx-auto rounded-[36px] sm:rounded-[48px] bg-[#17120F] text-[#FBF8F4] overflow-hidden relative shadow-[0_30px_80px_-28px_rgba(23,18,15,0.45)]">
          {/* Subtle Warm Radial Glow inside Rounded Container */}
          <div
            aria-hidden="true"
            className="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full opacity-25 blur-3xl"
            style={{ background: 'radial-gradient(circle, #C82854 0%, transparent 70%)' }}
          />
          <div
            aria-hidden="true"
            className="pointer-events-none absolute -bottom-24 -right-24 w-80 h-80 rounded-full opacity-20 blur-3xl"
            style={{ background: 'radial-gradient(circle, #E87358 0%, transparent 70%)' }}
          />

          <div className="relative z-10 p-6 sm:p-10 lg:p-14 space-y-10">
            {/* Top Editorial Statement + Tilted Quick Link Card */}
            <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-8 pb-8 border-b border-white/10">
              <div className="space-y-3 max-w-xl">
                <div className="flex items-center gap-3">
                  <span className="w-10 h-10 rounded-2xl bg-[#C82854] text-white font-black text-lg flex items-center justify-center -rotate-6">
                    آ
                  </span>
                  <h3 className="text-3xl sm:text-4xl font-black tracking-tight">آرکا بیوتی</h3>
                </div>
                <p className="text-sm text-white/75 leading-relaxed">
                  آرایشی معاصر، فرمولاسیون وگان و رنگ‌هایی مهندسی‌شده برای تناژ واقعی پوست ایرانی — با ارسال اکسپرس و تضمین کتبی اصالت.
                </p>
              </div>

              <button
                type="button"
                onClick={() => navigateWithTransition(() => navigate('/modern/quiz'))}
                className="group self-start lg:self-auto hover:-translate-y-0.5 transition-all duration-300 bg-white text-[#17120F] rounded-[28px] p-4 sm:px-6 flex items-center gap-4 shadow-xl"
              >
                <div className="w-11 h-11 rounded-2xl bg-[#FDF1F4] text-[#C82854] flex items-center justify-center shrink-0">
                  <Sparkles className="w-5 h-5" />
                </div>
                <div className="text-right">
                  <span className="block text-[11px] font-semibold text-[#C82854]">
                    آزمون ۶۰ ثانیه‌ای رنگ
                  </span>
                  <span className="block text-sm font-extrabold">
                    پیدا کردن شید دقیق پوست شما
                  </span>
                </div>
                <ArrowUpLeft className="w-4 h-4 opacity-70 group-hover:-translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" />
              </button>
            </div>

            {/* Rounded Bento Grid Columns */}
            <div className="grid grid-cols-1 md:grid-cols-12 gap-5">
              <div className="md:col-span-4 rounded-[30px] bg-white/[0.05] border border-white/10 p-6 space-y-4">
                <h4 className="font-bold text-sm text-white">ارتباط مستقیم با بوتیک</h4>
                <div className="space-y-3 text-xs text-white/75">
                  <p className="flex items-center gap-2.5">
                    <Phone className="w-4 h-4 text-[#E87358] shrink-0" />
                    <span className="tabular-nums">مشاوره تلفنی: {MODERN_CONFIG.phone}</span>
                  </p>
                  <p className="flex items-center gap-2.5">
                    <Instagram className="w-4 h-4 text-[#C82854] shrink-0" />
                    <span className="font-latin-sans">{MODERN_CONFIG.instagram}</span>
                  </p>
                  <p className="flex items-start gap-2.5 leading-relaxed">
                    <MapPin className="w-4 h-4 text-[#3E9A95] shrink-0 mt-0.5" />
                    <span>{MODERN_CONFIG.address}</span>
                  </p>
                </div>
              </div>

              <div className="md:col-span-4 rounded-[30px] bg-white/[0.05] border border-white/10 p-6 grid grid-cols-2 gap-6">
                <div className="space-y-3">
                  <h4 className="font-bold text-white text-xs">فروشگاه و راهنما</h4>
                  <ul className="space-y-2.5 text-white/70 text-xs">
                    <li>
                      <Link to="/modern/shop" className="hover:text-white transition-colors">
                        همه محصولات
                      </Link>
                    </li>
                    <li>
                      <Link to="/modern/quiz" className="hover:text-white transition-colors">
                        آزمون کشف رنگ
                      </Link>
                    </li>
                    <li>
                      <Link to="/modern/routine" className="hover:text-white transition-colors">
                        روتین‌ساز و ست هدیه
                      </Link>
                    </li>
                    <li>
                      <Link to="/modern/journal" className="hover:text-white transition-colors">
                        مجله زیبایی آرکا
                      </Link>
                    </li>
                  </ul>
                </div>
                <div className="space-y-3">
                  <h4 className="font-bold text-white text-xs">خدمات مشتریان</h4>
                  <ul className="space-y-2.5 text-white/70 text-xs">
                    <li>
                      <Link to="/modern/faq" className="hover:text-white transition-colors">
                        پرسش‌های متداول
                      </Link>
                    </li>
                    <li>
                      <Link to="/modern/wishlist" className="hover:text-white transition-colors">
                        علاقه‌مندی‌ها
                      </Link>
                    </li>
                    <li>
                      <Link to="/modern/account" className="hover:text-white transition-colors">
                        پیگیری سفارش و باشگاه
                      </Link>
                    </li>
                    <li>
                      <Link to="/modern/checkout" className="hover:text-white transition-colors">
                        تسویه سریع
                      </Link>
                    </li>
                  </ul>
                </div>
              </div>

              <div className="md:col-span-4 rounded-[30px] bg-gradient-to-br from-white/[0.09] to-white/[0.03] border border-white/15 p-6 space-y-3.5">
                <h4 className="font-bold text-sm">عضویت در باشگاه استودیو آرکا</h4>
                <p className="text-xs text-white/70 leading-relaxed">
                  زودتر از همه از رنگ‌های فصلی و ست‌های محدود مطلع شوید و کد ۱۰٪ (ARKA10) هدیه بگیرید.
                </p>
                <form
                  onSubmit={(e) => {
                    e.preventDefault();
                    useArkaStore.getState().showToast('عضویت شما در خبرنامه آرکا ثبت شد');
                  }}
                  className="flex gap-2 pt-1"
                >
                  <input
                    type="email"
                    required
                    placeholder="نشانی ایمیل شما..."
                    className="flex-1 min-w-0 h-11 px-4 rounded-full bg-white text-[#17120F] text-xs"
                  />
                  <button
                    type="submit"
                    className="h-11 px-5 rounded-full bg-[#C82854] hover:bg-[#E87358] text-white text-xs font-bold whitespace-nowrap transition-colors"
                  >
                    عضویت
                  </button>
                </form>
              </div>
            </div>

            {/* Rounded Capsule Bottom Bar */}
            <div className="rounded-full bg-white/[0.05] border border-white/10 px-6 py-3.5 flex flex-wrap items-center justify-between gap-3 text-[11px] text-white/60">
              <span>© ۱۴۰۳ آرکا بیوتی — تمامی حقوق محفوظ است.</span>
              <div className="flex items-center gap-4">
                <span>تضمین اصالت کالا</span>
                <span>·</span>
                <span>بدون تست حیوانی</span>
              </div>
            </div>
          </div>
        </footer>
      </div>

      {/* Rounded Floating Mobile Bottom Tab Bar */}
      <nav
        aria-label="ناوبری موبایل"
        className="lg:hidden fixed bottom-2.5 inset-x-3 z-50 h-14 rounded-full bg-[#FBF8F4]/95 backdrop-blur-xl border border-black/10 shadow-[0_14px_35px_-12px_rgba(23,18,15,0.3)] grid grid-cols-5 items-center text-[10px] font-semibold"
      >
        <NavLink to="/modern" end className="flex flex-col items-center justify-center gap-0.5 py-1">
          <Home className="w-4 h-4" />
          <span>خانه</span>
        </NavLink>
        <NavLink to="/modern/shop" className="flex flex-col items-center justify-center gap-0.5 py-1">
          <Store className="w-4 h-4" />
          <span>فروشگاه</span>
        </NavLink>
        <NavLink
          to="/modern/quiz"
          className="flex flex-col items-center justify-center gap-0.5 py-1 text-[#C82854]"
        >
          <Sparkles className="w-4 h-4" />
          <span>کشف رنگ</span>
        </NavLink>
        <button
          type="button"
          onClick={() => setCartOpen(true)}
          className="flex flex-col items-center justify-center gap-0.5 py-1"
        >
          <ShoppingBag className="w-4 h-4" />
          <span>سبد ({toFa(cartCount)})</span>
        </button>
        <NavLink to="/modern/account" className="flex flex-col items-center justify-center gap-0.5 py-1">
          <User className="w-4 h-4" />
          <span>حساب</span>
        </NavLink>
      </nav>

      <ModernCartDrawer />
    </div>
  );
};
