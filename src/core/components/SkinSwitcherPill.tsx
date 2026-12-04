import React, { useState } from 'react';
import { Layers, Sparkles } from 'lucide-react';
import { useLocation, useNavigate } from 'react-router-dom';
import { ThemeDownloadButton } from './ThemeDownloadButton';
import { useArkaStore } from '../store';
import type { SkinId } from '../types';
import { navigateWithTransition, toFa } from '../utils';

const SKIN_OPTIONS: { id: SkinId; title: string; subtitle: string; swatch: string }[] = [
  { id: 'modern', title: 'مدرن · Editorial', subtitle: 'مینیمال گرم و معاصر', swatch: '#C82854' },
  { id: 'classic', title: 'جامع · Arka Market', subtitle: 'فروشگاه مدرن با ویترین برندها', swatch: '#E12D67' },
  { id: 'glass', title: 'لیکویید گلس · Aqua', subtitle: 'ترکیب شفاف و سطوح تمیز', swatch: '#2D9A95' },
];

export const SkinSwitcherPill: React.FC = () => {
  const [open, setOpen] = useState(false);
  const activeSkin = useArkaStore((s) => s.activeSkin);
  const cartCount = useArkaStore((s) => s.cart.reduce((sum, i) => sum + i.qty, 0));
  const navigate = useNavigate();
  const location = useLocation();

  const switchTo = (target: SkinId | 'chooser') => {
    setOpen(false);
    if (target === 'chooser') {
      navigateWithTransition(() => navigate('/'));
      return;
    }
    const subPath = location.pathname.replace(/^\/(modern|classic|glass)/, '') || '';
    navigateWithTransition(() => navigate(`/${target}${subPath}`));
  };

  return (
    <div className="fixed bottom-20 lg:bottom-5 left-4 z-[80] flex flex-col items-end gap-2">
      {open && (
        <div
          className="w-64 rounded-2xl bg-white/95 backdrop-blur-xl text-[#17120F] border border-black/15 shadow-2xl p-2.5 space-y-1.5"
          role="menu"
          aria-label="انتخاب دمو طراحی"
        >
          <div className="px-2.5 py-1 flex items-center justify-between text-[11px] text-black/60 border-b border-black/10">
            <span>تغییر ظاهر بدون حذف سبد</span>
            {cartCount > 0 && <span className="tabular-nums font-semibold">{toFa(cartCount)} کالا</span>}
          </div>
          {SKIN_OPTIONS.map((opt) => {
            const isCurrent = opt.id === activeSkin;
            return (
              <button
                key={opt.id}
                type="button"
                onClick={() => switchTo(opt.id)}
                className={`w-full flex items-center gap-2.5 px-2.5 py-2 rounded-xl text-right transition-colors ${
                  isCurrent ? 'bg-[#17120F] text-white' : 'hover:bg-black/5'
                }`}
              >
                <span
                  className="w-3.5 h-3.5 rounded-full shrink-0 border border-white/60"
                  style={{ backgroundColor: opt.swatch }}
                />
                <div className="flex-1 min-w-0">
                  <p className="text-xs font-bold truncate">{opt.title}</p>
                  <p className={`text-[10px] truncate ${isCurrent ? 'text-white/75' : 'text-black/55'}`}>
                    {opt.subtitle}
                  </p>
                </div>
              </button>
            );
          })}
          <button
            type="button"
            onClick={() => switchTo('chooser')}
            className="w-full text-center text-xs font-medium py-2 rounded-xl border border-black/15 hover:bg-black/5 transition-colors"
          >
            بازگشت به صفحه مقایسه ۳ دمو
          </button>
          <ThemeDownloadButton
            className="w-full flex items-center justify-center gap-1.5 text-xs font-bold py-2 px-3 rounded-xl bg-[#C82854] text-white hover:bg-[#b02048] transition-colors cursor-pointer"
            label="دانلود قالب وردپرس (.zip · ۸.۹ MB)"
          />
        </div>
      )}

      <button
        type="button"
        onClick={() => setOpen((v) => !v)}
        aria-expanded={open}
        className="h-10 px-3.5 rounded-full bg-[#17120F]/92 text-white backdrop-blur-md shadow-lg border border-white/20 flex items-center gap-2 text-xs font-semibold hover:scale-[1.03] active:scale-95 transition-transform whitespace-nowrap"
      >
        <Layers className="w-3.5 h-3.5 text-[#FFA478]" />
        <span>تغییر دمو</span>
        <Sparkles className="w-3 h-3 opacity-60" />
      </button>
    </div>
  );
};
