import React, { useEffect, useState } from 'react';
import { Heart, Home, Search, ShoppingBag, Sparkles, Store, User, X } from 'lucide-react';
import { Link, NavLink, Outlet, useLocation, useNavigate } from 'react-router-dom';
import { CATEGORIES, PRODUCTS } from '../../core/catalog';
import { GENERATED_ASSETS } from '../../core/media';
import { filterAndSortProducts, getEffectivePrice } from '../../core/shopEngine';
import { useArkaStore } from '../../core/store';
import { formatToman, navigateWithTransition, toFa } from '../../core/utils';
import { GLASS_CONFIG } from './config';
import { GlassCartDrawer } from './GlassCartDrawer';

export const GlassLayout: React.FC = () => {
  const navigate = useNavigate();
  const location = useLocation();
  const [megaOpen, setMegaOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const [cartStretch, setCartStretch] = useState(false);

  const setActiveSkin = useArkaStore((s) => s.setActiveSkin);
  const cartCount = useArkaStore((s) => s.cart.reduce((sum, i) => sum + i.qty, 0));
  const wishlistCount = useArkaStore((s) => s.wishlist.length);
  const setCartOpen = useArkaStore((s) => s.setCartOpen);
  const isSearchOpen = useArkaStore((s) => s.isSearchOpen);
  const setSearchOpen = useArkaStore((s) => s.setSearchOpen);
  const recordSearch = useArkaStore((s) => s.recordSearch);

  useEffect(() => {
    setActiveSkin('glass');
  }, [setActiveSkin]);

  useEffect(() => {
    if (cartCount > 0) {
      setCartStretch(true);
      const t = setTimeout(() => setCartStretch(false), 320);
      return () => clearTimeout(t);
    }
  }, [cartCount]);

  const searchResults = searchQuery.trim()
    ? filterAndSortProducts({ query: searchQuery }).slice(0, 6)
    : PRODUCTS.slice(0, 4);

  const mobileTabs = [
    { to: '/glass', label: 'خانه', icon: Home, end: true },
    { to: '/glass/shop', label: 'فروشگاه', icon: Store },
    { to: '/glass/quiz', label: 'قطره رنگ', icon: Sparkles },
    { to: '/glass/account', label: 'حساب', icon: User },
  ];

  return (
    <div className="min-h-screen bg-[#F6F8FA] text-[#0B1218] flex flex-col relative">
      {/* SVG Filters for Optical Liquid Refraction */}
      <svg className="sr-only" aria-hidden="true">
        <defs>
          <filter id="liquid-refract" x="-10%" y="-10%" width="120%" height="120%">
            <feTurbulence type="fractalNoise" baseFrequency="0.012" numOctaves="2" result="noise" />
            <feDisplacementMap in="SourceGraphic" in2="noise" scale="6" xChannelSelector="R" yChannelSelector="G" />
          </filter>
        </defs>
      </svg>

      {/* Selective Floating Liquid Glass Header over Crisp Porcelain Canvas */}
      <header className="sticky top-3 z-50 mx-3 sm:mx-6 lg:mx-8 mt-3">
        <div className="max-w-[1400px] mx-auto aqua-glass rounded-full px-5 lg:px-7 h-15 flex items-center justify-between gap-8">
          <Link to="/glass" className="text-xl sm:text-2xl font-light tracking-tight whitespace-nowrap shrink-0">
            آرکا <span className="font-bold">آکوا</span>
          </Link>

          <nav className="hidden lg:flex items-center gap-7 text-[13px] font-medium text-[#0B1218]/80">
            <div
              className="relative"
              onMouseEnter={() => setMegaOpen(true)}
              onMouseLeave={() => setMegaOpen(false)}
            >
              <NavLink to="/glass/shop" className="hover:text-[#0B1218] py-2 whitespace-nowrap shrink-0">
                مجموعه محصولات
              </NavLink>
              {megaOpen && (
                <div className="absolute right-0 top-full pt-3 w-[620px] z-50">
                  <div className="bg-white/96 backdrop-blur-xl border border-black/10 rounded-3xl p-5 shadow-2xl grid grid-cols-2 gap-3">
                    {CATEGORIES.map((cat) => (
                      <button
                        key={cat.id}
                        type="button"
                        onClick={() => {
                          setMegaOpen(false);
                          navigateWithTransition(() => navigate(`/glass/shop?cat=${cat.id}`));
                        }}
                        className="text-right p-3 rounded-2xl bg-[#F6F8FA] hover:bg-[#EBF4F4] transition-colors"
                      >
                        <span className="block text-sm font-semibold">{cat.title}</span>
                        <span className="block text-[11px] opacity-60 truncate">{cat.subtitle}</span>
                      </button>
                    ))}
                  </div>
                </div>
              )}
            </div>
            <NavLink to="/glass/quiz" className="hover:text-[#0B1218] whitespace-nowrap shrink-0">رنگ‌یاب قطره‌ای</NavLink>
            <NavLink to="/glass/routine" className="hover:text-[#0B1218] whitespace-nowrap shrink-0">روتین و ست</NavLink>
            <NavLink to="/glass/journal" className="hover:text-[#0B1218] whitespace-nowrap shrink-0">مجله و گالری</NavLink>
            <NavLink to="/glass/account" className="hover:text-[#0B1218] whitespace-nowrap shrink-0">حساب من</NavLink>
          </nav>

          <div className="flex items-center gap-2 shrink-0">
            <button
              type="button"
              onClick={() => setSearchOpen(true)}
              aria-label="جستجو"
              className="w-10 h-10 rounded-full bg-white/75 hover:bg-white border border-black/[0.06] flex items-center justify-center transition-colors"
            >
              <Search className="w-4 h-4" />
            </button>
            <button
              type="button"
              onClick={() => navigateWithTransition(() => navigate('/glass/wishlist'))}
              aria-label="علاقه‌مندی‌ها"
              className="relative w-10 h-10 rounded-full bg-white/75 hover:bg-white border border-black/[0.06] flex items-center justify-center transition-colors"
            >
              <Heart className="w-4 h-4" />
              {wishlistCount > 0 && (
                <span className="absolute -top-0.5 -left-0.5 w-4 h-4 rounded-full bg-[#0B1218] text-white text-[10px] flex items-center justify-center tabular-nums">
                  {toFa(wishlistCount)}
                </span>
              )}
            </button>
            <button
              type="button"
              onClick={() => setCartOpen(true)}
              className={`h-10 px-4 rounded-full bg-[#0B1218] text-white text-xs font-semibold flex items-center gap-1.5 transition-transform duration-300 whitespace-nowrap ${
                cartStretch ? 'scale-110' : 'scale-100'
              }`}
            >
              <ShoppingBag className="w-4 h-4 text-[#8CE0DC]" />
              <span>سبد</span>
              <span className="tabular-nums">({toFa(cartCount)})</span>
            </button>
          </div>
        </div>
      </header>

      {/* Crisp Floating Search Modal */}
      {isSearchOpen && (
        <div className="fixed inset-0 z-[95] bg-[#0B1218]/40 backdrop-blur-sm flex items-start justify-center p-4 pt-16" role="dialog" aria-modal="true">
          <div className="w-full max-w-2xl bg-white/95 backdrop-blur-xl border border-black/10 rounded-3xl p-5 shadow-2xl space-y-4 text-[#0B1218]">
            <div className="flex gap-2">
              <input
                type="search"
                autoFocus
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                placeholder="جستجوی سرم، رژلب یا ترکیب مؤثر..."
                className="flex-1 h-11 px-4 rounded-2xl bg-[#F4F7F9] text-sm"
              />
              <button type="button" onClick={() => setSearchOpen(false)} aria-label="بستن" className="w-11 h-11 rounded-2xl bg-[#F4F7F9] flex items-center justify-center">
                <X className="w-5 h-5" />
              </button>
            </div>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-80 overflow-y-auto">
              {searchResults.map((p) => (
                <button
                  key={p.id}
                  type="button"
                  onClick={() => {
                    recordSearch(p.name);
                    setSearchOpen(false);
                    navigateWithTransition(() => navigate(`/glass/product/${p.id}`));
                  }}
                  className="flex items-center gap-3 p-2.5 rounded-2xl bg-[#F6F8FA] hover:bg-[#EAF4F4] text-right transition-colors"
                >
                  <div className="w-12 h-12 rounded-xl bg-white overflow-hidden shrink-0">
                    <img
                      src={p.editorialImage || GENERATED_ASSETS.skincareSerum}
                      alt={p.name}
                      referrerPolicy="no-referrer"
                      className="w-full h-full object-cover"
                    />
                  </div>
                  <div className="min-w-0">
                    <p className="text-xs font-bold truncate">{p.name}</p>
                    <p className="text-[11px] opacity-65 tabular-nums">{formatToman(getEffectivePrice(p))}</p>
                  </div>
                </button>
              ))}
            </div>
          </div>
        </div>
      )}

      <main className="flex-1 pb-20 lg:pb-0">
        <Outlet />
      </main>

      {/* Clean Matte Slate Footer for High-Contrast Balance */}
      <footer className="mt-16 bg-[#0B1218] text-[#F2F6F8] border-t border-white/10">
        <div className="max-w-[1400px] mx-auto px-6 lg:px-10 py-14 grid grid-cols-1 md:grid-cols-12 gap-8">
          <div className="md:col-span-4 space-y-3">
            <h3 className="text-2xl font-light">آرکا <span className="font-bold text-[#8CE0DC]">آکوا گلس</span></h3>
            <p className="text-xs text-white/65 leading-relaxed">
              تلاقی شفافیت اپتیکال، فرمولاسیون سبک بر پایه آب و سطح‌سازی مینیمال برای پوست‌های زنده و تنفس‌پذیر.
            </p>
            <div className="text-xs text-white/60 space-y-1">
              <p>تماس: {GLASS_CONFIG.phone}</p>
              <p>اینستاگرام: {GLASS_CONFIG.instagram}</p>
              <p>{GLASS_CONFIG.address}</p>
            </div>
          </div>

          <div className="md:col-span-4 grid grid-cols-2 gap-4 text-xs">
            <div className="space-y-2">
              <h4 className="font-bold text-[#8CE0DC]">مسیرها</h4>
              <ul className="space-y-1.5 text-white/70">
                <li><Link to="/glass/shop" className="hover:text-white">فروشگاه</Link></li>
                <li><Link to="/glass/quiz" className="hover:text-white">رنگ‌یاب قطره‌ای</Link></li>
                <li><Link to="/glass/routine" className="hover:text-white">روتین‌ساز</Link></li>
                <li><Link to="/glass/journal" className="hover:text-white">مجله و گالری</Link></li>
              </ul>
            </div>
            <div className="space-y-2">
              <h4 className="font-bold text-[#8CE0DC]">پشتیبانی</h4>
              <ul className="space-y-1.5 text-white/70">
                <li><Link to="/glass/faq" className="hover:text-white">سوالات متداول و مرجوعی</Link></li>
                <li><Link to="/glass/wishlist" className="hover:text-white">لیست منتخب</Link></li>
                <li><Link to="/glass/account" className="hover:text-white">باشگاه آرکا</Link></li>
              </ul>
            </div>
          </div>

          <div className="md:col-span-4 bg-white/[0.05] border border-white/10 rounded-2xl p-5 space-y-3">
            <h4 className="text-sm font-bold">خبرنامه شفافیت</h4>
            <p className="text-xs text-white/65">اطلاع از فرمول‌های آبرسان و محصولات تازه آکوا.</p>
            <form
              onSubmit={(e) => {
                e.preventDefault();
                useArkaStore.getState().showToast('عضویت شما ثبت شد');
              }}
              className="flex gap-2"
            >
              <input type="email" required placeholder="ایمیل..." className="flex-1 h-10 px-3 rounded-xl bg-white text-[#0B1218] text-xs" />
              <button type="submit" className="h-10 px-4 rounded-xl bg-[#8CE0DC] text-[#0B1218] font-bold text-xs">ثبت</button>
            </form>
          </div>
        </div>
        <div className="border-t border-white/10 py-4 text-center text-[11px] text-white/45">
          © ۱۴۰۳ آرکا آکوا — طراحی ترکیبی شفاف و مینیمال
        </div>
      </footer>

      {/* Selective Floating Glass Mobile Dock */}
      <nav className="lg:hidden fixed bottom-2 inset-x-3 z-50 h-14 aqua-glass rounded-full grid grid-cols-5 items-center text-[10px] font-medium px-2">
        {mobileTabs.slice(0, 3).map((tab) => {
          const isActive = tab.end
            ? location.pathname === tab.to
            : location.pathname.startsWith(tab.to);
          return (
            <NavLink
              key={tab.to}
              to={tab.to}
              end={tab.end}
              className={`flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-full transition-colors ${
                isActive ? 'bg-white font-bold shadow-sm' : 'opacity-75'
              }`}
            >
              <tab.icon className="w-4 h-4" />
              <span>{tab.label}</span>
            </NavLink>
          );
        })}
        <button
          type="button"
          onClick={() => setCartOpen(true)}
          className="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-full opacity-85"
        >
          <ShoppingBag className="w-4 h-4" />
          <span>سبد ({toFa(cartCount)})</span>
        </button>
        <NavLink
          to="/glass/account"
          className={`flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-full transition-colors ${
            location.pathname.startsWith('/glass/account') ? 'bg-white font-bold shadow-sm' : 'opacity-75'
          }`}
        >
          <User className="w-4 h-4" />
          <span>حساب</span>
        </NavLink>
      </nav>

      <GlassCartDrawer />
    </div>
  );
};
