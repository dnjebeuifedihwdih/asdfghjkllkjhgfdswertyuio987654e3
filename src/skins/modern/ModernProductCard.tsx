import React, { useState } from 'react';
import { Eye, Heart, Plus, Scale } from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { ProductVisual } from '../../core/components/Packshot2D';
import { getEffectivePrice } from '../../core/shopEngine';
import { useArkaStore } from '../../core/store';
import type { Product } from '../../core/types';
import { formatToman, navigateWithTransition, toFa } from '../../core/utils';

interface ModernProductCardProps {
  product: Product;
  layoutMode?: 'grid' | 'list' | 'large';
}

export const ModernProductCard: React.FC<ModernProductCardProps> = ({
  product,
  layoutMode = 'grid',
}) => {
  const navigate = useNavigate();
  const [hovered, setHovered] = useState(false);
  const [selectedShadeId, setSelectedShadeId] = useState(product.shades[0]?.id ?? '');

  const addToCart = useArkaStore((s) => s.addToCart);
  const toggleWishlist = useArkaStore((s) => s.toggleWishlist);
  const toggleCompare = useArkaStore((s) => s.toggleCompare);
  const wishlist = useArkaStore((s) => s.wishlist);
  const compareIds = useArkaStore((s) => s.compareIds);

  const isWished = wishlist.includes(product.id);
  const isCompared = compareIds.includes(product.id);
  const activeShade =
    product.shades.find((s) => s.id === selectedShadeId) ?? product.shades[0];
  const peekShade = hovered && product.shades.length > 1 ? product.shades[1] : activeShade;

  const effectivePrice = getEffectivePrice(product);
  const goToProduct = () =>
    navigateWithTransition(() => navigate(`/modern/product/${product.id}`));

  if (layoutMode === 'list') {
    return (
      <article
        onMouseEnter={() => setHovered(true)}
        onMouseLeave={() => setHovered(false)}
        className="group bg-white border border-black/[0.08] rounded-3xl p-4 sm:p-5 flex flex-col sm:flex-row gap-6 items-center transition-all duration-300 hover:shadow-[0_20px_45px_-20px_rgba(23,18,15,0.16)]"
      >
        <button
          type="button"
          onClick={goToProduct}
          className="w-full sm:w-44 h-44 rounded-2xl overflow-hidden shrink-0 bg-[#F7F3EE]"
        >
          <ProductVisual product={product} shadeHex={peekShade?.hex} skin="modern" />
        </button>
        <div className="flex-1 min-w-0 space-y-2.5 text-right">
          <div className="flex items-center justify-between gap-2 text-xs text-[#17120F]/55">
            <span>{product.brand} · {product.subCategory}</span>
            {product.badge && <span className="font-semibold text-[#C82854]">{product.badge}</span>}
          </div>
          <button type="button" onClick={goToProduct} className="block text-right">
            <h3 className="text-lg font-bold tracking-tight hover:text-[#C82854] transition-colors">
              {product.name}
            </h3>
          </button>
          <p className="text-sm text-[#17120F]/70 line-clamp-2 leading-relaxed">{product.shortDescription}</p>
          <div className="flex flex-wrap items-center justify-between gap-3 pt-2">
            <div className="flex items-center gap-2">
              {product.shades.map((sh) => (
                <button
                  key={sh.id}
                  type="button"
                  aria-label={sh.name}
                  onClick={() => setSelectedShadeId(sh.id)}
                  className={`w-5 h-5 rounded-full transition-all ${
                    sh.id === activeShade?.id
                      ? 'ring-2 ring-offset-2 ring-[#17120F] scale-110'
                      : 'border border-black/15 hover:scale-105'
                  }`}
                  style={{ backgroundColor: sh.hex }}
                />
              ))}
            </div>
            <div className="flex items-center gap-3">
              <span className="text-base font-bold tabular-nums">{formatToman(effectivePrice)}</span>
              <button
                type="button"
                onClick={() => addToCart(product.id, activeShade?.id)}
                className="h-10 px-5 rounded-full bg-[#17120F] hover:bg-[#C82854] text-white text-xs font-semibold transition-colors whitespace-nowrap"
              >
                افزودن به سبد
              </button>
            </div>
          </div>
        </div>
      </article>
    );
  }

  return (
    <article
      onMouseEnter={() => setHovered(true)}
      onMouseLeave={() => setHovered(false)}
      className="group bg-white border border-black/[0.07] rounded-[26px] overflow-hidden flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_24px_50px_-20px_rgba(23,18,15,0.18)]"
    >
      {/* Visual Area */}
      <div className={`relative overflow-hidden bg-[#F7F3EE] ${layoutMode === 'large' ? 'aspect-[4/3.6]' : 'aspect-[4/4.5]'}`}>
        <button
          type="button"
          onClick={goToProduct}
          className="w-full h-full block text-right"
          aria-label={product.name}
        >
          <ProductVisual
            product={product}
            shadeHex={peekShade?.hex}
            preferPhoto={true}
            skin="modern"
          />
        </button>

        {/* Quiet Editorial Tag */}
        {product.badge && (
          <span className="absolute top-3.5 right-3.5 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-md text-[#17120F] text-[10px] font-semibold tracking-wide pointer-events-none">
            {product.badge}
          </span>
        )}

        {/* Minimal Floating Action Buttons */}
        <div className="absolute top-3.5 left-3.5 flex flex-col gap-1.5">
          <button
            type="button"
            onClick={() => toggleWishlist(product.id)}
            aria-label="افزودن به علاقه‌مندی‌ها"
            className={`w-9 h-9 rounded-full backdrop-blur-md border border-black/[0.08] flex items-center justify-center transition-all ${
              isWished ? 'bg-[#C82854] text-white border-[#C82854]' : 'bg-white/85 text-[#17120F] hover:bg-white'
            }`}
          >
            <Heart className={`w-4 h-4 ${isWished ? 'fill-current' : ''}`} />
          </button>
          <button
            type="button"
            onClick={() => toggleCompare(product.id)}
            aria-label="مقایسه محصول"
            className={`w-9 h-9 rounded-full backdrop-blur-md border border-black/[0.08] flex items-center justify-center transition-all lg:opacity-0 group-hover:opacity-100 ${
              isCompared ? 'bg-[#17120F] text-white' : 'bg-white/85 text-[#17120F] hover:bg-white'
            }`}
          >
            <Scale className="w-4 h-4" />
          </button>
          <button
            type="button"
            onClick={goToProduct}
            aria-label="مشاهده جزئیات"
            className="w-9 h-9 rounded-full backdrop-blur-md border border-black/[0.08] bg-white/85 text-[#17120F] hover:bg-white flex items-center justify-center lg:opacity-0 group-hover:opacity-100 transition-all"
          >
            <Eye className="w-4 h-4" />
          </button>
        </div>

        {/* Shade Peek Caption on Hover */}
        {hovered && product.shades.length > 1 && (
          <div className="absolute bottom-3 inset-x-3 bg-white/92 backdrop-blur-md rounded-full px-3.5 py-1.5 text-[11px] font-medium flex items-center justify-between pointer-events-none shadow-sm">
            <span className="truncate">پیش‌نمایش: {peekShade?.name}</span>
            <span
              className="w-3 h-3 rounded-full shrink-0 border border-black/15"
              style={{ backgroundColor: peekShade?.hex }}
            />
          </div>
        )}
      </div>

      {/* Info Area */}
      <div className="p-4 sm:p-5 flex-1 flex flex-col justify-between gap-3">
        <div className="space-y-1.5">
          <div className="flex items-center justify-between text-[11px] text-[#17120F]/55">
            <span>{product.brand} · {product.subCategory}</span>
            <span className="tabular-nums">★ {toFa(product.rating)}</span>
          </div>
          <button type="button" onClick={goToProduct} className="block text-right w-full">
            <h3 className="text-[15px] font-bold leading-snug line-clamp-2 group-hover:text-[#C82854] transition-colors">
              {product.name}
            </h3>
          </button>
        </div>

        {/* Swatches */}
        <div className="flex items-center gap-2 min-h-[22px]">
          {product.shades.slice(0, 5).map((shade) => (
            <button
              key={shade.id}
              type="button"
              onClick={() => setSelectedShadeId(shade.id)}
              title={shade.name}
              aria-label={`انتخاب رنگ ${shade.name}`}
              className={`w-4 h-4 rounded-full transition-all ${
                shade.id === activeShade?.id
                  ? 'ring-2 ring-offset-2 ring-[#17120F] scale-110'
                  : 'border border-black/15 hover:scale-110'
              }`}
              style={{ backgroundColor: shade.hex }}
            />
          ))}
        </div>

        {/* Price + Quick Add */}
        <div className="flex items-center justify-between gap-2 pt-3 border-t border-black/[0.06]">
          <div>
            {product.salePrice && (
              <span className="block text-[11px] line-through opacity-45 tabular-nums">
                {formatToman(product.price)}
              </span>
            )}
            <span className="text-sm sm:text-[15px] font-bold tabular-nums">
              {formatToman(effectivePrice)}
            </span>
          </div>
          <button
            type="button"
            onClick={() => addToCart(product.id, activeShade?.id)}
            className="h-9 px-4 rounded-full bg-[#F5EFE8] hover:bg-[#17120F] text-[#17120F] hover:text-white text-xs font-semibold flex items-center gap-1.5 transition-colors whitespace-nowrap shrink-0"
          >
            <Plus className="w-3.5 h-3.5" />
            <span>افزودن</span>
          </button>
        </div>
      </div>
    </article>
  );
};
