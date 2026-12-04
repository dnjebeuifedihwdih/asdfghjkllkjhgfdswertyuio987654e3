import React from 'react';
import { useNavigate } from 'react-router-dom';
import { SeoManager } from '../core/components/SeoManager';
import { GENERATED_ASSETS } from '../core/media';
import type { SkinId } from '../core/types';
import { navigateWithTransition, toFa } from '../core/utils';

interface NotFoundPageProps {
  skin: SkinId;
}

export const NotFoundPage: React.FC<NotFoundPageProps> = ({ skin }) => {
  const navigate = useNavigate();

  const cardClass =
    skin === 'glass'
      ? 'bg-white border border-[#0B1218]/[0.07] rounded-[32px] p-10 text-center max-w-lg mx-auto shadow-[0_18px_45px_-20px_rgba(11,18,24,0.12)]'
      : skin === 'classic'
        ? 'bg-white border border-[#0D0B0C]/[0.08] rounded-[32px] p-10 text-center max-w-lg mx-auto shadow-[0_18px_45px_-20px_rgba(13,11,12,0.14)]'
        : 'bg-white border border-black/[0.07] rounded-[32px] p-10 text-center max-w-lg mx-auto shadow-[0_18px_45px_-20px_rgba(23,18,15,0.12)]';

  return (
    <div className="px-4 py-20">
      <SeoManager title="صفحه پیدا نشد | آرکا بیوتی" description="صفحه مورد نظر در دسترس نیست." />
      <div className={`${cardClass} space-y-5`}>
        <div className="w-24 h-24 mx-auto rounded-2xl overflow-hidden shadow-sm">
          <img
            src={GENERATED_ASSETS.botanicalFragrance}
            alt="آرکا بیوتی"
            referrerPolicy="no-referrer"
            className="w-full h-full object-cover"
          />
        </div>
        <p className="text-5xl font-extrabold tabular-nums">{toFa(404)}</p>
        <h1 className="text-2xl font-bold">این بخش از گالری پیدا نشد</h1>
        <p className="text-xs opacity-75 leading-relaxed">
          نشانی صفحه تغییر کرده است. می‌توانید به صفحه اصلی یا تالار فروشگاه بازگردید.
        </p>
        <button
          type="button"
          onClick={() => navigateWithTransition(() => navigate(`/${skin}`))}
          className="h-11 px-6 rounded-full bg-[#17120F] text-white text-xs font-bold"
        >
          بازگشت به صفحه اصلی
        </button>
      </div>
    </div>
  );
};
