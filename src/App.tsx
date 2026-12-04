import React, { useEffect } from 'react';
import Lenis from 'lenis';
import { HashRouter, Route, Routes, useLocation } from 'react-router-dom';
import { CompareModal } from './core/components/CompareModal';
import { SkinSwitcherPill } from './core/components/SkinSwitcherPill';
import { StoryViewer } from './core/components/StoryViewer';
import { ToastBanner } from './core/components/ToastBanner';
import type { SkinId } from './core/types';
import { CheckoutPage } from './pages/CheckoutPage';
import { ChooserPage } from './pages/ChooserPage';
import { JournalUgcFaqPage } from './pages/JournalUgcFaqPage';
import { NotFoundPage } from './pages/NotFoundPage';
import { ProductPage } from './pages/ProductPage';
import { QuizTryOnPage } from './pages/QuizTryOnPage';
import { RoutineBundlePage } from './pages/RoutineBundlePage';
import { ShopPage } from './pages/ShopPage';
import { WishlistAccountPage } from './pages/WishlistAccountPage';
import { ClassicHomePage } from './skins/classic/ClassicHomePage';
import { ClassicLayout } from './skins/classic/ClassicLayout';
import { GlassHomePage } from './skins/glass/GlassHomePage';
import { GlassLayout } from './skins/glass/GlassLayout';
import { ModernHomePage } from './skins/modern/ModernHomePage';
import { ModernLayout } from './skins/modern/ModernLayout';

function ScrollManager() {
  const { pathname } = useLocation();

  useEffect(() => {
    window.scrollTo(0, 0);
  }, [pathname]);

  useEffect(() => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) return;

    const lenis = new Lenis({
      duration: 1.05,
      smoothWheel: true,
    });
    let rafId = 0;
    const raf = (time: number) => {
      lenis.raf(time);
      rafId = requestAnimationFrame(raf);
    };
    rafId = requestAnimationFrame(raf);

    return () => {
      cancelAnimationFrame(rafId);
      lenis.destroy();
    };
  }, []);

  return null;
}

function GlobalShellChrome() {
  const { pathname } = useLocation();
  const isChooser = pathname === '/' || pathname === '';

  return (
    <>
      <ToastBanner />
      <StoryViewer />
      <CompareModal />
      {!isChooser && <SkinSwitcherPill />}
    </>
  );
}

function renderSkinSubRoutes(skin: SkinId, HomeComponent: React.FC) {
  return (
    <>
      <Route index element={<HomeComponent />} />
      <Route path="shop" element={<ShopPage skin={skin} />} />
      <Route path="product/:id" element={<ProductPage skin={skin} />} />
      <Route path="quiz" element={<QuizTryOnPage skin={skin} />} />
      <Route path="routine" element={<RoutineBundlePage skin={skin} />} />
      <Route path="journal" element={<JournalUgcFaqPage skin={skin} initialSection="journal" />} />
      <Route path="faq" element={<JournalUgcFaqPage skin={skin} initialSection="faq" />} />
      <Route path="checkout" element={<CheckoutPage skin={skin} />} />
      <Route path="wishlist" element={<WishlistAccountPage skin={skin} mode="wishlist" />} />
      <Route path="account" element={<WishlistAccountPage skin={skin} mode="account" />} />
      <Route path="*" element={<NotFoundPage skin={skin} />} />
    </>
  );
}

export default function App() {
  return (
    <HashRouter>
      <ScrollManager />
      <Routes>
        <Route path="/" element={<ChooserPage />} />
        <Route path="/modern" element={<ModernLayout />}>
          {renderSkinSubRoutes('modern', ModernHomePage)}
        </Route>
        <Route path="/classic" element={<ClassicLayout />}>
          {renderSkinSubRoutes('classic', ClassicHomePage)}
        </Route>
        <Route path="/glass" element={<GlassLayout />}>
          {renderSkinSubRoutes('glass', GlassHomePage)}
        </Route>
        <Route path="*" element={<ChooserPage />} />
      </Routes>
      <GlobalShellChrome />
    </HashRouter>
  );
}
