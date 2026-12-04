import React, { useState } from 'react';
import { Gift, Heart, Plus, Scale } from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { ProductVisual } from '../../core/components/Packshot2D';
import { getEffectivePrice } from '../../core/shopEngine';
import { useArkaStore } from '../../core/store';
import type { Product } from '../../core/types';
import { formatNumberFa, formatToman, navigateWithTransition, toFa } from '../../core/utils';

interface ClassicProductCardProps {
  product: Product;
  layoutMode?: 'grid' | 'list' | 'large';
}

export const ClassicProductCard: React.FC<ClassicProductCardProps> = ({
  product,
  layoutMode = 'grid',
}) => {
  const navigate = useNavigate();
  const [selectedShadeId, setSelectedShadeId] = useState(product.shades[0]?.id ?? '');

  const addToCart = useArkaStore((s) => s.addToCart);
  const toggleWishlist = useArkaStore((s) => s.toggleWishlist);
  const toggleCompare = useArkaStore((s) => s.toggleCompare);
  const wishlist = useArkaStore((s) => s.wishlist);
  const compareIds = useArkaStore((s) => s.compareIds);

  const isWished = wishlist.includes(product.id);
  const isCompared = compareIds.includes(product.id);
  const activeShade = product.shades.find((s) => s.id === selectedShadeId) ?? product.shades[0];
  const effectivePrice = getEffectivePrice(product);
  const discountPct = product.salePrice
    ? Math.round(((product.price - product.salePrice) / product.price) * 100)
    : 0;
  const goToProduct = () =>
    navigateWithTransition(() => navigate(`/classic/product/${product.id}`));

  if (layoutMode === 'list') {
    return (
      <article className="bg-white rounded-2xl border border-black/[0.07] p-4 flex flex-col sm:flex-row gap-5 items-center hover:shadow-md transition-shadow">
        <button
          type="button"
          onClick={goToProduct}
          className="w-full sm:w-40 h-40 rounded-xl bg-[#FAFAFB] shrink-0 overflow-hidden p-2"
        >
          <ProductVisual product={product} shadeHex={activeShade?.hex} skin="modern" />
        </button>
        <div className="flex-1 space-y-2 text-right">
          <p className="text-xs text-[#17171A]/55">{product.brand} · {product.subCategory}</p>
          <button type="button" onClick={goToProduct} className="block text-right">
            <h3 className="text-base font-bold text-[#111113] hover:text-[#E12D67] transition-colors">
              {product.name}
            </h3>
          </button>
          <p className="text-xs text-[#17171A]/70 line-clamp-2">{product.shortDescription}</p>
          <div className="flex items-center justify-between pt-2 border-t border-black/[0.06]">
            <span className="font-extrabold tabular-nums text-[#111113]">{formatToman(effectivePrice)}</span>
            <button
              type="button"
              onClick={() => addToCart(product.id, activeShade?.id)}
              className="h-9 px-5 rounded-full bg-[#111113] hover:bg-[#E12D67] text-white text-xs font-bold transition-colors"
            >
              افزودن به سبد
            </button>
          </div>
        </div>
      </article>
    );
  }

  return (
    <article className="group relative bg-white rounded-2xl border border-black/[0.07] p-3.5 flex flex-col justify-between transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_14px_34px_-18px_rgba(17,17,19,0.18)]">
      {/* Pure Studio White Visual Stage matching Screenshot Cards */}
      <div className={`relative rounded-xl overflow-hidden bg-[#FAFAFB] p-2 ${layoutMode === 'large' ? 'aspect-[4/3.6]' : 'aspect-square'}`}>
        <button type="button" onClick={goToProduct} className="w-full h-full block" aria-label={product.name}>
          <ProductVisual
            product={product}
            shadeHex={activeShade?.hex}
            skin="modern"
          />
        </button>

        {/* Top-left quick actions (revealed cleanly on hover / touch) */}
        <div className="absolute top-2 left-2 flex flex-col gap-1">
          <button
            type="button"
            onClick={() => toggleWishlist(product.id)}
            aria-label="علاقه‌مندی"
            className={`w-7 h-7 rounded-full border border-black/[0.07] flex items-center justify-center transition-colors ${
              isWished ? 'bg-[#E12D67] text-white border-[#E12D67]' : 'bg-white/90 text-[#17171A]/70 hover:text-[#E12D67]'
            }`}
          >
            <Heart className={`w-3.5 h-3.5 ${isWished ? 'fill-current' : ''}`} />
          </button>
          <button
            type="button"
            onClick={() => toggleCompare(product.id)}
            aria-label="مقایسه"
            className={`w-7 h-7 rounded-full border border-black/[0.07] flex items-center justify-center transition-all lg:opacity-0 group-hover:opacity-100 ${
              isCompared ? 'bg-[#111113] text-white' : 'bg-white/90 text-[#17171A]/70'
            }`}
          >
            <Scale className="w-3.5 h-3.5" />
          </button>
        </div>
      </div>

      {/* Product Info Matching Exact Screenshot Card Density */}
      <div className="pt-3 flex-1 flex flex-col justify-between gap-2.5">
        <button type="button" onClick={goToProduct} className="block text-right w-full">
          <h3 className="text-xs sm:text-[13px] font-bold leading-relaxed line-clamp-2 text-[#111113] group-hover:text-[#E12D67] transition-colors">
            {product.name} | {product.brandLatin}
          </h3>
        </button>

        {/* Swatch dots if available */}
        {product.shades.length > 1 && (
          <div className="flex items-center gap-1 min-h-[16px]">
            {product.shades.slice(0, 5).map((sh) => (
              <button
                key={sh.id}
                type="button"
                onClick={() => setSelectedShadeId(sh.id)}
                title={sh.name}
                aria-label={sh.name}
                className={`w-3.5 h-3.5 rounded-full border border-black/10 transition-transform ${
                  sh.id === activeShade?.id ? 'scale-120 ring-1 ring-offset-1 ring-[#111113]' : ''
                }`}
                style={{ backgroundColor: sh.hex }}
              />
            ))}
          </div>
        )}

        {/* Rating + Discount / Price row matching screenshot */}
        <div className="space-y-1.5 pt-1">
          <div className="flex items-center justify-between text-[11px]">
            <Gift className="w-3.5 h-3.5 text-[#E12D67]/70" />
            <span className="flex items-center gap-1 text-[#17171A]/70 tabular-nums">
              <span>{toFa(product.rating)}</span>
              <span className="text-amber-400">★</span>
            </span>
          </div>

          <div className="flex items-center justify-between gap-2 pt-1 border-t border-black/[0.05]">
            <button
              type="button"
              onClick={() => addToCart(product.id, activeShade?.id)}
              aria-label={`افزودن ${product.name}`}
              className="w-8 h-8 rounded-full bg-[#F4F4F6] hover:bg-[#E12D67] text-[#111113] hover:text-white flex items-center justify-center transition-colors shrink-0"
            >
              <Plus className="w-4 h-4" />
            </button>

            <div className="text-left leading-tight">
              <div className="flex items-center justify-end gap-1.5">
                {discountPct > 0 && (
                  <span className="px-1.5 py-0.5 rounded-full bg-[#E12D67] text-white text-[10px] font-bold tabular-nums">
                    {toFa(discountPct)}٪
                  </span>
                )}
                <span className="text-xs sm:text-sm font-extrabold text-[#111113] tabular-nums">
                  {formatNumberFa(effectivePrice)} <span className="text-[10px] font-medium opacity-65">تومان</span>
                </span>
              </div>
              {product.salePrice && (
                <span className="block text-[10px] line-through text-black/40 tabular-nums">
                  {formatNumberFa(product.price)}
                </span>
              )}
            </div>
          </div>
        </div>
      </div>
    </article>
  );
};
