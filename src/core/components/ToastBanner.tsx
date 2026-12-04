import React from 'react';
import { CheckCircle2 } from 'lucide-react';
import { useArkaStore } from '../store';

export const ToastBanner: React.FC = () => {
  const message = useArkaStore((s) => s.toastMessage);
  if (!message) return null;

  return (
    <div
      role="status"
      aria-live="polite"
      className="fixed top-4 left-1/2 -translate-x-1/2 z-[110] px-4 py-2.5 rounded-full bg-[#17120F] text-white text-xs sm:text-sm font-medium shadow-2xl border border-white/15 flex items-center gap-2 whitespace-nowrap"
    >
      <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0" />
      <span>{message}</span>
    </div>
  );
};
