import React, { useState } from 'react';
import { ArrowLeft, BookOpen, ChevronDown, HelpCircle } from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { FAQ_ITEMS, JOURNAL_ARTICLES, PRODUCTS, UGC_POSTS } from '../core/catalog';
import { SeoManager } from '../core/components/SeoManager';
import type { SkinId } from '../core/types';
import { navigateWithTransition, toFa } from '../core/utils';

interface JournalUgcFaqPageProps {
  skin: SkinId;
  initialSection?: 'journal' | 'faq';
}

export const JournalUgcFaqPage: React.FC<JournalUgcFaqPageProps> = ({
  skin,
  initialSection = 'journal',
}) => {
  const navigate = useNavigate();
  const [selectedArticleId, setSelectedArticleId] = useState(JOURNAL_ARTICLES[0].id);
  const [ugcFilter, setUgcFilter] = useState<string>('همه');
  const [openFaq, setOpenFaq] = useState<number>(0);

  const selectedArticle =
    JOURNAL_ARTICLES.find((a) => a.id === selectedArticleId) ?? JOURNAL_ARTICLES[0];
  const filteredUgc =
    ugcFilter === 'همه'
      ? UGC_POSTS
      : UGC_POSTS.filter((u) => u.skinType === ugcFilter);

  const panelClass =
    skin === 'glass'
      ? 'bg-white border border-[#0B1218]/[0.07] rounded-[32px] p-6 sm:p-8 shadow-[0_18px_45px_-20px_rgba(11,18,24,0.12)]'
      : skin === 'classic'
        ? 'bg-white border border-[#0D0B0C]/[0.08] rounded-[32px] p-6 sm:p-8 shadow-[0_18px_45px_-24px_rgba(13,11,12,0.14)]'
        : 'bg-white border border-black/[0.07] rounded-[32px] p-6 sm:p-8 shadow-[0_18px_45px_-20px_rgba(23,18,15,0.12)]';

  return (
    <div className="max-w-[1440px] mx-auto px-4 lg:px-8 py-10 space-y-14">
      <SeoManager
        title={
          initialSection === 'faq'
            ? 'پرسش‌های متداول و سیاست مرجوعی ۷ روزه | آرکا بیوتی'
            : 'مجله زیبایی و گالری آرکا روی پوست شما | آرکا بیوتی'
        }
        description="مقالات تخصصی آموزش آرایش و مراقبت از پوست، گالری تجربه واقعی کاربران و قوانین شفاف مرجوعی."
      />

      {initialSection === 'journal' && (
        <>
          {/* JOURNAL */}
          <section className={panelClass}>
            <div className="flex items-center gap-2 text-xs opacity-65 mb-2">
              <BookOpen className="w-4 h-4" />
              <span>مجله تخصصی زیبایی آرکا</span>
            </div>
            <h1 className="text-3xl font-bold mb-6">آموزش‌ها و یادداشت‌های فرمولاسیون</h1>

            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">
              <div className="lg:col-span-5 space-y-3">
                {JOURNAL_ARTICLES.map((art) => (
                  <button
                    key={art.id}
                    type="button"
                    onClick={() => setSelectedArticleId(art.id)}
                    className={`w-full text-right p-4 rounded-2xl border transition-all ${
                      art.id === selectedArticle.id
                        ? 'bg-[#17120F] text-white border-[#17120F]'
                        : 'bg-white/75 border-current/15 hover:border-current'
                    }`}
                  >
                    <p className="text-[11px] opacity-70">
                      {art.category} · {toFa(art.readMinutes)} دقیقه
                    </p>
                    <h2 className="text-sm font-bold mt-1 leading-snug">{art.title}</h2>
                  </button>
                ))}
              </div>

              <article className="lg:col-span-7 space-y-4">
                <div className="aspect-[16/9] rounded-2xl overflow-hidden">
                  <img
                    src={selectedArticle.image}
                    alt={selectedArticle.title}
                    referrerPolicy="no-referrer"
                    className="w-full h-full object-cover"
                  />
                </div>
                <div className="flex flex-wrap gap-2 text-xs opacity-65">
                  <span>{selectedArticle.author}</span>
                  <span>·</span>
                  <span>{selectedArticle.date}</span>
                </div>
                <h2 className="text-2xl font-bold leading-snug">{selectedArticle.title}</h2>
                <div className="space-y-3 text-sm leading-relaxed opacity-90">
                  {selectedArticle.content.map((para, i) => (
                    <p key={i}>{para}</p>
                  ))}
                </div>
                <div className="pt-3 flex flex-wrap gap-2">
                  {selectedArticle.featuredProductIds.map((pid) => {
                    const prod = PRODUCTS.find((p) => p.id === pid);
                    if (!prod) return null;
                    return (
                      <button
                        key={pid}
                        type="button"
                        onClick={() =>
                          navigateWithTransition(() => navigate(`/${skin}/product/${prod.id}`))
                        }
                        className="h-9 px-3.5 rounded-full border border-current/25 bg-white/80 text-xs font-bold flex items-center gap-1.5"
                      >
                        <span>{prod.name}</span>
                        <ArrowLeft className="w-3.5 h-3.5" />
                      </button>
                    );
                  })}
                </div>
              </article>
            </div>
          </section>

          {/* UGC GALLERY */}
          <section className={panelClass}>
            <div className="flex flex-wrap items-center justify-between gap-4 mb-6">
              <div>
                <h2 className="text-2xl font-bold">آرکا روی پوست شما</h2>
                <p className="text-xs opacity-70 mt-1">فیلتر بر اساس نوع پوست برای دیدن نتیجه واقعی</p>
              </div>
              <div className="flex flex-wrap gap-1.5 text-xs">
                {['همه', 'خشک', 'چرب', 'مختلط', 'حساس'].map((st) => (
                  <button
                    key={st}
                    type="button"
                    onClick={() => setUgcFilter(st)}
                    className={`px-3 py-1.5 rounded-full border ${
                      ugcFilter === st ? 'bg-[#17120F] text-white border-[#17120F]' : 'bg-white/70 border-current/20'
                    }`}
                  >
                    {st}
                  </button>
                ))}
              </div>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
              {filteredUgc.map((post) => {
                const prod = PRODUCTS.find((p) => p.id === post.productIds[0]);
                return (
                  <div key={post.id} className="rounded-2xl overflow-hidden bg-white/80 border border-current/15 flex flex-col justify-between">
                    <div className="aspect-[4/3.5] overflow-hidden">
                      <img src={post.image} alt={post.authorName} referrerPolicy="no-referrer" className="w-full h-full object-cover" />
                    </div>
                    <div className="p-4 space-y-2">
                      <p className="text-xs font-bold">{post.handle} · {post.skinType}</p>
                      <p className="text-[11px] opacity-70">{post.skinTone}</p>
                      <p className="text-xs leading-relaxed">{post.caption}</p>
                      {prod && (
                        <button
                          type="button"
                          onClick={() => navigateWithTransition(() => navigate(`/${skin}/product/${prod.id}`))}
                          className="text-xs font-bold underline pt-1"
                        >
                          خرید: {post.shadeName}
                        </button>
                      )}
                    </div>
                  </div>
                );
              })}
            </div>
          </section>
        </>
      )}

      {/* FAQ & RETURNS POLICY */}
      <section className={panelClass}>
        <div className="flex items-center gap-2 text-xs opacity-65 mb-2">
          <HelpCircle className="w-4 h-4" />
          <span>پشتیبانی و قوانین شفاف</span>
        </div>
        <h2 className="text-2xl sm:text-3xl font-bold mb-6">پرسش‌های متداول و ضمانت بازگشت ۷ روزه</h2>

        <div className="space-y-3">
          {FAQ_ITEMS.map((item, idx) => (
            <div key={item.q} className="rounded-2xl bg-white/75 border border-current/15 overflow-hidden">
              <button
                type="button"
                onClick={() => setOpenFaq(openFaq === idx ? -1 : idx)}
                className="w-full p-4 text-right flex items-center justify-between gap-3 text-sm font-bold"
              >
                <span>{item.q}</span>
                <ChevronDown
                  className={`w-4 h-4 shrink-0 transition-transform ${openFaq === idx ? 'rotate-180' : ''}`}
                />
              </button>
              {openFaq === idx && (
                <div className="px-4 pb-4 text-xs sm:text-sm opacity-80 leading-relaxed border-t border-current/10 pt-3">
                  {item.a}
                </div>
              )}
            </div>
          ))}
        </div>
      </section>
    </div>
  );
};
