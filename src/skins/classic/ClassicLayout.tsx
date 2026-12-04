import React, { useEffect, useState } from 'react';
import {
  Headphones,
  Heart,
  Home,
  LayoutGrid,
  Search,
  ShoppingBag,
  Sparkles,
  Store,
  User,
  X,
} from 'lucide-react';
import { Link, NavLink, Outlet, useNavigate } from 'react-router-dom';
import { BRANDS, CATEGORIES, PRODUCTS } from '../../core/catalog';
import { GENERATED_ASSETS } from '../../core/media';
import { filterAndSortProducts, getEffectivePrice } from '../../core/shopEngine';
import { computeCartTotals, useArkaStore } from '../../core/store';
import { formatToman, navigateWithTransition, toFa } from '../../core/utils';
import { ClassicCartDrawer } from './ClassicCartDrawer';
import { CLASSIC_CONFIG } from './config';

export const ClassicLayout: React.FC = () => {
  const navigate = useNavigate();
  const [megaOpen, setMegaOpen] = useState(false);
  const [searchInput, setSearchInput] = useState('');

  const setActiveSkin = useArkaStore((s) => s.setActiveSkin);
  const cart = useArkaStore((s) => s.cart);
  const discountCode = useArkaStore((s) => s.discountCode);
  const wishlistCount = useArkaStore((s) => s.wishlist.length);
  const setCartOpen = useArkaStore((s) => s.setCartOpen);
  const isSearchOpen = useArkaStore((s) => s.isSearchOpen);
  const setSearchOpen = useArkaStore((s) => s.setSearchOpen);
  const recordSearch = useArkaStore((s) => s.recordSearch);

  useEffect(() => {
    setActiveSkin('classic');
  }, [setActiveSkin]);

  const totals = computeCartTotals(cart, discountCode);
  const searchResults = searchInput.trim()
    ? filterAndSortProducts({ query: searchInput }).slice(0, 6)
    : PRODUCTS.slice(0, 4);

  const handleHeaderSearchSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!searchInput.trim()) {
      setSearchOpen(true);
      return;
    }
    recordSearch(searchInput.trim());
    navigateWithTransition(() =>
      navigate(`/classic/shop?q=${encodeURIComponent(searchInput.trim())}`),
    );
  };

  return (
    <div className="min-h-screen bg-[#FFFFFF] text-[#17171A] flex flex-col">
      {/* Crisp 2-Row Marketplace Header */}
      <header className="sticky top-0 z-50 bg-white border-b border-black/[0.07]">
        {/* Row 1: Logo + Pill Search + Account & Bag */}
        <div className="max-w-[1440px] mx-auto px-4 lg:px-8 h-[72px] flex items-center justify-between gap-4 lg:gap-8">
          {/* Brand Wordmark */}
          <Link
            to="/classic"
            className="flex items-center gap-2 whitespace-nowrap shrink-0"
          >
            <span className="font-latin-sans text-2xl sm:text-[26px] font-black tracking-[0.14em] text-[#111113]">
              ARKA
            </span>
          </Link>

          {/* Center Pill Search Input with Dark Search CTA */}
          <form
            onSubmit={handleHeaderSearchSubmit}
            className="hidden md:flex flex-1 max-w-xl items-center bg-[#F4F4F6] border border-black/[0.06] rounded-full p-1 pr-4 focus-within:border-black/25 focus-within:bg-white transition-colors"
          >
            <Search className="w-4 h-4 text-[#17171A]/45 shrink-0 ml-2.5" />
            <input
              type="search"
              value={searchInput}
              onChange={(e) => setSearchInput(e.target.value)}
              placeholder="دنبال چی هستی؟..."
              className="flex-1 bg-transparent text-xs sm:text-sm text-[#17171A] placeholder:text-[#17171A]/45 focus:outline-none"
            />
            <button
              type="submit"
              className="h-9 px-6 rounded-full bg-[#111113] hover:bg-[#E12D67] text-white text-xs font-bold transition-colors shrink-0"
            >
              جستجو
            </button>
          </form>

          {/* Left Utility Actions: Account + Wishlist + Bag with Live Total */}
          <div className="flex items-center gap-3 sm:gap-5 shrink-0">
            <button
              type="button"
              onClick={() => setSearchOpen(true)}
              aria-label="جستجو"
              className="md:hidden w-10 h-10 rounded-full bg-[#F4F4F6] flex items-center justify-center"
            >
              <Search className="w-4 h-4" />
            </button>

            <button
              type="button"
              onClick={() => navigateWithTransition(() => navigate('/classic/wishlist'))}
              aria-label="علاقه‌مندی‌ها"
              className="hidden sm:flex relative w-10 h-10 rounded-full hover:bg-[#F4F4F6] items-center justify-center transition-colors"
            >
              <Heart className="w-4 h-4 text-[#17171A]/75" />
              {wishlistCount > 0 && (
                <span className="absolute top-1 left-1 w-4 h-4 rounded-full bg-[#E12D67] text-white text-[10px] font-bold flex items-center justify-center tabular-nums">
                  {toFa(wishlistCount)}
                </span>
              )}
            </button>

            <button
              type="button"
              onClick={() => navigateWithTransition(() => navigate('/classic/account'))}
              className="hidden sm:flex items-center gap-2 text-right hover:text-[#E12D67] transition-colors"
            >
              <User className="w-5 h-5 text-[#17171A]/75" />
              <div className="leading-tight">
                <span className="block text-[10px] text-[#17171A]/50">ورود به</span>
                <span className="block text-xs font-bold">حساب کاربری</span>
              </div>
            </button>

            <button
              type="button"
              onClick={() => setCartOpen(true)}
              className="flex items-center gap-2.5 pl-1 py-1 rounded-full hover:bg-[#F4F4F6] transition-colors"
            >
              <div className="relative w-10 h-10 rounded-full bg-[#F4F4F6] flex items-center justify-center">
                <ShoppingBag className="w-4 h-4 text-[#111113]" />
                {totals.itemCount > 0 && (
                  <span className="absolute -top-0.5 -right-0.5 w-4.5 h-4.5 rounded-full bg-[#E12D67] text-white text-[10px] font-bold flex items-center justify-center tabular-nums">
                    {toFa(totals.itemCount)}
                  </span>
                )}
              </div>
              <div className="text-right leading-tight">
                <span className="block text-[10px] text-[#17171A]/50">مبلغ</span>
                <span className="block text-xs font-extrabold tabular-nums">
                  {formatToman(totals.finalTotal)}
                </span>
              </div>
            </button>
          </div>
        </div>

        {/* Row 2: Categories Button + Clean Single-Line Nav Links */}
        <div className="hidden lg:block border-t border-black/[0.05] bg-white">
          <div className="max-w-[1440px] mx-auto px-8 h-12 flex items-center gap-8 text-xs font-medium text-[#17171A]/80">
            <div
              className="relative"
              onMouseEnter={() => setMegaOpen(true)}
              onMouseLeave={() => setMegaOpen(false)}
            >
              <button
                type="button"
                onClick={() => setMegaOpen((v) => !v)}
                className="h-9 px-4 rounded-xl bg-[#F4F4F6] hover:bg-[#EAEAEF] text-[#111113] font-bold flex items-center gap-2 transition-colors whitespace-nowrap shrink-0"
              >
                <LayoutGrid className="w-4 h-4 text-[#E12D67]" />
                <span>دسته‌بندی‌ها</span>
              </button>

              {megaOpen && (
                <div className="absolute right-0 top-full pt-2 w-[660px] z-50">
                  <div className="bg-white border border-black/10 rounded-3xl p-5 shadow-2xl grid grid-cols-12 gap-5">
                    <div className="col-span-8 grid grid-cols-2 gap-2.5">
                      {CATEGORIES.map((cat) => (
                        <button
                          key={cat.id}
                          type="button"
                          onClick={() => {
                            setMegaOpen(false);
                            navigateWithTransition(() => navigate(`/classic/shop?cat=${cat.id}`));
                          }}
                          className="text-right p-3 rounded-2xl bg-[#F8F8FA] hover:bg-[#FFF2F5] transition-colors"
                        >
                          <span className="text-sm font-bold block text-[#111113]">{cat.title}</span>
                          <span className="text-[11px] text-[#17171A]/55">{cat.subtitle}</span>
                        </button>
                      ))}
                    </div>
                    <div className="col-span-4 rounded-2xl bg-[#FFF3F6] p-4 flex flex-col justify-between">
                      <div>
                        <p className="text-[11px] font-bold text-[#E12D67]">برندهای منتخب</p>
                        <div className="mt-2.5 space-y-1.5">
                          {BRANDS.map((b) => (
                            <button
                              key={b.id}
                              type="button"
                              onClick={() => {
                                setMegaOpen(false);
                                navigateWithTransition(() =>
                                  navigate(`/classic/shop?brand=${encodeURIComponent(b.id)}`),
                                );
                              }}
                              className="block w-full text-right text-xs font-semibold hover:text-[#E12D67]"
                            >
                              {b.id}
                            </button>
                          ))}
                        </div>
                      </div>
                      <button
                        type="button"
                        onClick={() => {
                          setMegaOpen(false);
                          navigateWithTransition(() => navigate('/classic/quiz'));
                        }}
                        className="h-9 rounded-full bg-[#111113] text-white text-xs font-bold mt-3"
                      >
                        تست رنگ پوست
                      </button>
                    </div>
                  </div>
                </div>
              )}
            </div>

            <nav className="flex items-center gap-7">
              <NavLink to="/classic/shop" className="hover:text-[#E12D67] transition-colors whitespace-nowrap">
                فروشگاه
              </NavLink>
              <NavLink to="/classic/quiz" className="hover:text-[#E12D67] transition-colors whitespace-nowrap">
                تست رنگ و آندرتون
              </NavLink>
              <NavLink to="/classic/routine" className="hover:text-[#E12D67] transition-colors whitespace-nowrap">
                روتین و ست هدیه
              </NavLink>
              <NavLink to="/classic/journal" className="hover:text-[#E12D67] transition-colors whitespace-nowrap">
                مجله آرایشی
              </NavLink>
              <NavLink to="/classic/faq" className="hover:text-[#E12D67] transition-colors whitespace-nowrap">
                تماس و پشتیبانی
              </NavLink>
            </nav>
          </div>
        </div>
      </header>

      {/* Instant Search Modal */}
      {isSearchOpen && (
        <div
          className="fixed inset-0 z-[95] bg-black/45 backdrop-blur-xs flex items-start justify-center p-4 pt-16"
          role="dialog"
          aria-modal="true"
          aria-label="جستجوی محصولات"
        >
          <div className="w-full max-w-2xl bg-white rounded-3xl p-6 shadow-2xl space-y-4">
            <div className="flex gap-2">
              <input
                type="search"
                autoFocus
                value={searchInput}
                onChange={(e) => setSearchInput(e.target.value)}
                placeholder="جستجو در بین محصولات، برندها و ترکیبات..."
                className="flex-1 h-11 px-4 rounded-full bg-[#F4F4F6] text-sm"
              />
              <button
                type="button"
                onClick={() => setSearchOpen(false)}
                aria-label="بستن"
                className="w-11 h-11 rounded-full bg-[#F4F4F6] flex items-center justify-center"
              >
                <X className="w-5 h-5" />
              </button>
            </div>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-80 overflow-y-auto">
              {searchResults.map((p) => (
                <button
                  key={p.id}
                  type="button"
                  onClick={() => {
                    recordSearch(p.name);
                    setSearchOpen(false);
                    navigateWithTransition(() => navigate(`/classic/product/${p.id}`));
                  }}
                  className="flex items-center gap-3 p-2.5 rounded-2xl bg-[#F8F8FA] hover:bg-[#FFF2F5] text-right transition-colors"
                >
                  <div className="w-12 h-12 rounded-xl bg-white overflow-hidden shrink-0">
                    <img
                      src={p.editorialImage || GENERATED_ASSETS.velvetLipstick}
                      alt={p.name}
                      referrerPolicy="no-referrer"
                      className="w-full h-full object-cover"
                    />
                  </div>
                  <div className="min-w-0">
                    <p className="text-xs font-bold truncate">{p.name}</p>
                    <p className="text-[11px] text-[#E12D67] tabular-nums">{formatToman(getEffectivePrice(p))}</p>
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

      {/* Clean Architectural Black Marketplace Footer matching the screenshot */}
      <footer className="bg-[#0B0B0D] text-white mt-12">
        <div className="max-w-[1440px] mx-auto px-6 lg:px-10">
          {/* Support Top Strip */}
          <div className="py-5 border-b border-white/10 flex flex-wrap items-center justify-between gap-4 text-xs">
            <span className="text-white/80">{CLASSIC_CONFIG.supportHours}</span>
            <span className="inline-flex items-center gap-2 font-bold tabular-nums">
              <span>{CLASSIC_CONFIG.phone}</span>
              <Headphones className="w-4 h-4 text-[#E12D67]" />
            </span>
          </div>

          {/* 4-Column Footer Body */}
          <div className="py-12 grid grid-cols-1 md:grid-cols-12 gap-10 items-start">
            <div className="md:col-span-4 space-y-3">
              <span className="font-latin-sans text-2xl font-black tracking-[0.14em] block">ARKA</span>
              <p className="text-xs text-white/65 leading-relaxed max-w-xs">{CLASSIC_CONFIG.address}</p>
              <p className="text-xs text-white/65">اینستاگرام: {CLASSIC_CONFIG.instagram}</p>
            </div>

            <div className="md:col-span-2 space-y-2.5 text-xs">
              <h4 className="font-bold text-white">دسترسی سریع</h4>
              <ul className="space-y-2 text-white/65">
                <li><Link to="/classic/account" className="hover:text-white">پنل کاربری</Link></li>
                <li><Link to="/classic/shop" className="hover:text-white">دسته‌بندی‌ها</Link></li>
                <li><Link to="/classic/faq" className="hover:text-white">سوالات متداول</Link></li>
              </ul>
            </div>

            <div className="md:col-span-2 space-y-2.5 text-xs">
              <h4 className="font-bold text-white">محبوب‌ها</h4>
              <ul className="space-y-2 text-white/65">
                <li><Link to="/classic/quiz" className="hover:text-white">کشف رنگ پوست</Link></li>
                <li><Link to="/classic/routine" className="hover:text-white">روتین‌ساز روزانه</Link></li>
                <li><Link to="/classic/journal" className="hover:text-white">مجله زیبایی آرکا</Link></li>
              </ul>
            </div>

            {/* Trust Seal Card matching screenshot */}
            <div className="md:col-span-4 flex md:justify-end">
              <div className="bg-white text-[#111113] rounded-2xl px-6 py-4 flex items-center gap-4 shadow-lg">
                <svg viewBox="0 0 48 48" className="w-11 h-11 shrink-0" aria-hidden="true">
                  <path d="M24 4 L40 10 V24 C40 34 32 41 24 44 C16 41 8 34 8 24 V10 Z" fill="#EEF4FF" stroke="#2563EB" strokeWidth="2.5" />
                  <path d="M17 24 L22 29 L31 19" fill="none" stroke="#E12D67" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" />
                </svg>
                <div className="text-right">
                  <span className="block text-xs font-extrabold">ضمانت اصالت و امنیت آرکا</span>
                  <span className="block text-[10px] text-black/55 mt-0.5">کد رهگیری و پرداخت ایمن شتاب</span>
                </div>
              </div>
            </div>
          </div>

          <div className="border-t border-white/10 py-4 flex flex-wrap items-center justify-between gap-3 text-[11px] text-white/45">
            <span>تمامی حقوق برای فروشگاه اینترنتی آرکا بیوتی محفوظ است.</span>
            <span>طراحی فروشگاه جامع زیبایی · نسخه ۲</span>
          </div>
        </div>
      </footer>

      {/* Mobile Bottom Navigation */}
      <nav className="lg:hidden fixed bottom-0 inset-x-0 z-50 h-14 bg-white/96 backdrop-blur-md border-t border-black/10 grid grid-cols-5 items-center text-[10px]">
        <NavLink to="/classic" end className="flex flex-col items-center gap-0.5"><Home className="w-4 h-4" /><span>خانه</span></NavLink>
        <NavLink to="/classic/shop" className="flex flex-col items-center gap-0.5"><Store className="w-4 h-4" /><span>فروشگاه</span></NavLink>
        <NavLink to="/classic/quiz" className="flex flex-col items-center gap-0.5 text-[#E12D67]"><Sparkles className="w-4 h-4" /><span>رنگ‌یاب</span></NavLink>
        <button type="button" onClick={() => setCartOpen(true)} className="flex flex-col items-center gap-0.5"><ShoppingBag className="w-4 h-4" /><span>سبد ({toFa(totals.itemCount)})</span></button>
        <NavLink to="/classic/account" className="flex flex-col items-center gap-0.5"><User className="w-4 h-4" /><span>حساب</span></NavLink>
      </nav>

      <ClassicCartDrawer />
    </div>
  );
};
