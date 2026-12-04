import React, { useEffect, useRef, useState } from 'react';
import { ChevronLeft, ChevronRight, Pause, Play, ShoppingBag, X } from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { PRODUCTS, STORIES } from '../catalog';
import { GENERATED_ASSETS } from '../media';
import { useArkaStore } from '../store';
import { formatToman, navigateWithTransition } from '../utils';

export const StoryViewer: React.FC = () => {
  const activeGroupIndex = useArkaStore((s) => s.activeStoryGroupIndex);
  const activeSkin = useArkaStore((s) => s.activeSkin);
  const closeStories = useArkaStore((s) => s.closeStories);
  const openStoryGroup = useArkaStore((s) => s.openStoryGroup);
  const addToCart = useArkaStore((s) => s.addToCart);
  const setCartOpen = useArkaStore((s) => s.setCartOpen);

  const navigate = useNavigate();
  const [slideIndex, setSlideIndex] = useState(0);
  const [isPaused, setIsPaused] = useState(false);
  const [progress, setProgress] = useState(0);
  const dragStartY = useRef<number | null>(null);

  const group = activeGroupIndex !== null ? STORIES[activeGroupIndex] : null;
  const slide = group ? group.slides[slideIndex] : null;
  const taggedProduct = slide ? PRODUCTS.find((p) => p.id === slide.productId) : null;

  useEffect(() => {
    setSlideIndex(0);
    setProgress(0);
    setIsPaused(false);
  }, [activeGroupIndex]);

  const goNext = () => {
    if (!group || activeGroupIndex === null) return;
    if (slideIndex < group.slides.length - 1) {
      setSlideIndex((i) => i + 1);
      setProgress(0);
    } else if (activeGroupIndex < STORIES.length - 1) {
      openStoryGroup(activeGroupIndex + 1);
    } else {
      closeStories();
    }
  };

  const goPrev = () => {
    if (!group || activeGroupIndex === null) return;
    if (slideIndex > 0) {
      setSlideIndex((i) => i - 1);
      setProgress(0);
    } else if (activeGroupIndex > 0) {
      openStoryGroup(activeGroupIndex - 1);
    }
  };

  useEffect(() => {
    if (!slide || isPaused) return;
    const stepMs = 50;
    const timer = setInterval(() => {
      setProgress((prev) => {
        const next = prev + (stepMs / slide.durationMs) * 100;
        if (next >= 100) {
          goNext();
          return 0;
        }
        return next;
      });
    }, stepMs);
    return () => clearInterval(timer);
  });

  useEffect(() => {
    if (activeGroupIndex === null) return;
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') closeStories();
      if (e.key === 'ArrowLeft') goNext();
      if (e.key === 'ArrowRight') goPrev();
      if (e.key === ' ') {
        e.preventDefault();
        setIsPaused((p) => !p);
      }
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  });

  if (!group || !slide) return null;

  const isGlass = activeSkin === 'glass';
  const isClassic = activeSkin === 'classic';

  return (
    <div
      className="fixed inset-0 z-[100] bg-black/88 backdrop-blur-md flex items-center justify-center p-0 sm:p-4"
      role="dialog"
      aria-modal="true"
      aria-label={`استوری ${group.title}`}
      onPointerDown={(e) => {
        dragStartY.current = e.clientY;
      }}
      onPointerUp={(e) => {
        if (dragStartY.current !== null && e.clientY - dragStartY.current > 90) {
          closeStories();
        }
        dragStartY.current = null;
      }}
    >
      <div
        className={`relative w-full h-full sm:w-[410px] sm:h-[740px] sm:max-h-[90vh] overflow-hidden flex flex-col justify-between shadow-2xl sm:rounded-3xl ${
          isClassic ? 'border border-[#D9BA82]/35' : ''
        }`}
        style={{ background: slide.backgroundStyle }}
      >
        {/* Background photography with gradient scrim */}
        {slide.image && (
          <img
            src={slide.image}
            alt={slide.title}
            referrerPolicy="no-referrer"
            className="absolute inset-0 w-full h-full object-cover opacity-55"
          />
        )}
        <div className="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-black/60 pointer-events-none" />

        {/* Hold-to-pause + tap left/right hit zones */}
        <div
          className="absolute inset-0 z-10 grid grid-cols-2"
          onPointerDown={() => setIsPaused(true)}
          onPointerUp={() => setIsPaused(false)}
        >
          <button
            type="button"
            aria-label="استوری قبلی"
            onClick={(e) => {
              e.stopPropagation();
              goPrev();
            }}
            className="h-full w-full cursor-pointer opacity-0"
          />
          <button
            type="button"
            aria-label="استوری بعدی"
            onClick={(e) => {
              e.stopPropagation();
              goNext();
            }}
            className="h-full w-full cursor-pointer opacity-0"
          />
        </div>

        {/* Top header & progress */}
        <div className="relative z-20 p-4 space-y-3">
          <div className="flex gap-1.5" dir="rtl">
            {group.slides.map((s, idx) => {
              const pct = idx < slideIndex ? 100 : idx === slideIndex ? progress : 0;
              return (
                <div key={s.id} className="h-1 flex-1 rounded-full bg-white/30 overflow-hidden">
                  <div
                    className="h-full bg-white transition-all duration-75"
                    style={{ width: `${pct}%` }}
                  />
                </div>
              );
            })}
          </div>

          <div className="flex items-center justify-between text-white">
            <div className="flex items-center gap-2.5">
              <div
                className="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold border border-white/50"
                style={{ backgroundColor: group.coverColor }}
              >
                آرکا
              </div>
              <div>
                <p className="text-sm font-semibold leading-tight">{group.title}</p>
                <p className="text-[11px] text-white/75">{slide.typeLabel}</p>
              </div>
            </div>

            <div className="flex items-center gap-1.5">
              <button
                type="button"
                onClick={() => setIsPaused((p) => !p)}
                aria-label={isPaused ? 'ادامه پخش' : 'توقف موقت'}
                className="w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center transition-colors"
              >
                {isPaused ? <Play className="w-4 h-4" /> : <Pause className="w-4 h-4" />}
              </button>
              <button
                type="button"
                onClick={closeStories}
                aria-label="بستن استوری"
                className="w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center transition-colors"
              >
                <X className="w-5 h-5" />
              </button>
            </div>
          </div>
        </div>

        {/* Bottom caption & tagged product card */}
        <div className="relative z-20 p-4 sm:p-5 space-y-4">
          <div className="text-white space-y-1.5">
            <h3 className="text-xl font-bold leading-snug">{slide.title}</h3>
            <p className="text-sm text-white/90 leading-relaxed">{slide.caption}</p>
          </div>

          {taggedProduct && (
            <div
              className={`p-3 rounded-2xl flex items-center gap-3 ${
                isGlass
                  ? 'aqua-glass text-[#101418]'
                  : 'bg-white/95 text-[#17120F] shadow-xl'
              }`}
            >
              <button
                type="button"
                onClick={() => {
                  closeStories();
                  navigateWithTransition(() =>
                    navigate(`/${activeSkin}/product/${taggedProduct.id}`),
                  );
                }}
                className="w-14 h-14 rounded-xl bg-[#FAF4EC] shrink-0 overflow-hidden"
              >
                <img
                  src={taggedProduct.editorialImage || GENERATED_ASSETS.velvetLipstick}
                  alt={taggedProduct.name}
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover"
                />
              </button>

              <div
                className="flex-1 min-w-0 cursor-pointer"
                onClick={() => {
                  closeStories();
                  navigateWithTransition(() =>
                    navigate(`/${activeSkin}/product/${taggedProduct.id}`),
                  );
                }}
              >
                <p className="text-[11px] opacity-65 truncate">{taggedProduct.brand}</p>
                <p className="text-sm font-bold truncate">{taggedProduct.name}</p>
                <p className="text-xs font-semibold tabular-nums mt-0.5">
                  {formatToman(taggedProduct.salePrice ?? taggedProduct.price)}
                </p>
              </div>

              <button
                type="button"
                onClick={() => {
                  addToCart(taggedProduct.id, slide.shadeId);
                  closeStories();
                  setCartOpen(true);
                }}
                className="shrink-0 h-10 px-3.5 rounded-xl bg-[#17120F] text-white text-xs font-semibold flex items-center gap-1.5 hover:opacity-90 transition-opacity whitespace-nowrap"
              >
                <ShoppingBag className="w-3.5 h-3.5" />
                <span>افزودن به سبد</span>
              </button>
            </div>
          )}

          {/* Desktop side controls */}
          <div className="flex items-center justify-between text-white/70 text-xs pt-1">
            <button
              type="button"
              onClick={goPrev}
              className="flex items-center gap-1 hover:text-white py-1"
            >
              <ChevronRight className="w-4 h-4" />
              <span>قبلی</span>
            </button>
            <span>برای توقف نگه دارید · پایین بکشید برای بستن</span>
            <button
              type="button"
              onClick={goNext}
              className="flex items-center gap-1 hover:text-white py-1"
            >
              <span>بعدی</span>
              <ChevronLeft className="w-4 h-4" />
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};
