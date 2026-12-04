import React, { useState } from 'react';
import { Heart, Plus, Scale } from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { ProductVisual } from '../../core/components/Packshot2D';
import { getEffectivePrice } from '../../core/shopEngine';
import { useArkaStore } from '../../core/store';
import type { Product } from '../../core/types';
import { formatToman, navigateWithTransition, toFa } from '../../core/utils';

interface GlassProductCardProps {
  product: Product;
  layoutMode?: 'grid' | 'list' | 'large';
}

export const GlassProductCard: React.FC<GlassProductCardProps> = ({
  product,
  layoutMode = 'grid',
}) => {
  const navigate = useNavigate();
  const [selectedShadeId, setSelectedShadeId] = useState(product.shades[0]?.id ?? '');
  const [spot, setSpot] = useState({ x: 50, y: 20 });

  const addToCart = useArkaStore((s) => s.addToCart);
  const toggleWishlist = useArkaStore((s) => s.toggleWishlist);
  const toggleCompare = useArkaStore((s) => s.toggleCompare);
  const wishlist = useArkaStore((s) => s.wishlist);
  const compareIds = useArkaStore((s) => s.compareIds);

  const isWished = wishlist.includes(product.id);
  const isCompared = compareIds.includes(product.id);
  const activeShade = product.shades.find((s) => s.id === selectedShadeId) ?? product.shades[0];
  const effectivePrice = getEffectivePrice(product);
  const goToProduct = () =>
    navigateWithTransition(() => navigate(`/glass/product/${product.id}`));

  const handlePointerMove = (e: React.PointerEvent<HTMLElement>) => {
    const rect = e.currentTarget.getBoundingClientRect();
    const x = Math.round(((e.clientX - rect.left) / rect.width) * 100);
    const y = Math.round(((e.clientY - rect.top) / rect.height) * 100);
    setSpot({ x, y });
  };

  if (layoutMode === 'list') {
    return (
      <article
        onPointerMove={handlePointerMove}
        className="bg-white border border-[#0B1218]/[0.07] rounded-3xl p-4 flex flex-col sm:flex-row gap-5 items-center text-[#0B1218] shadow-[0_12px_30px_-20px_rgba(11,18,24,0.14)]"
      >
        <button
          type="button"
          onClick={goToProduct}
          className="w-full sm:w-44 h-44 rounded-2xl overflow-hidden shrink-0 bg-[#EFF4F6]"
        >
          <ProductVisual product={product} shadeHex={activeShade?.hex} skin="glass" />
        </button>
        <div className="flex-1 space-y-2 text-right">
          <p className="text-xs text-[#0B1218]/60">{product.brand} · {product.subCategory}</p>
          <button type="button" onClick={goToProduct} className="block text-right">
            <h3 className="text-lg font-semibold">{product.name}</h3>
          </button>
          <p className="text-xs text-[#0B1218]/75">{product.shortDescription}</p>
          <div className="flex items-center justify-between pt-2">
            <span className="font-bold tabular-nums">{formatToman(effectivePrice)}</span>
            <button
              type="button"
              onClick={() => addToCart(product.id, activeShade?.id)}
              className="h-10 px-4 rounded-2xl bg-[#0B1218] text-white text-xs font-medium"
            >
              افزودن به سبد
            </button>
          </div>
        </div>
      </article>
    );
  }

  return (
    <article
      onPointerMove={handlePointerMove}
      className="group relative bg-white border border-[#0B1218]/[0.07] rounded-[26px] p-3 flex flex-col justify-between text-[#0B1218] transition-all duration-300 hover:-translate-y-1 shadow-[0_14px_34px_-22px_rgba(11,18,24,0.16)] overflow-hidden"
    >
      {/* Crisp Cool-Porcelain Stage with Selective Floating Glass Controls */}
      <div className={`relative rounded-[20px] overflow-hidden bg-[#EFF4F6] ${layoutMode === 'large' ? 'aspect-[4/3.6]' : 'aspect-[4/4.3]'}`}>
        {/* Subtle Optical Sheen on Image Stage Only */}
        <div
          className="pointer-events-none absolute inset-0 z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"
          style={{
            background: `radial-gradient(200px circle at ${spot.x}% ${spot.y}%, rgba(255,255,255,0.45), transparent 70%)`,
          }}
        />

        <button type="button" onClick={goToProduct} className="w-full h-full block" aria-label={product.name}>
          <ProductVisual
            product={product}
            shadeHex={activeShade?.hex}
            skin="glass"
          />
        </button>

        {product.badge && (
          <span className="aqua-glass absolute top-2.5 right-2.5 z-20 px-2.5 py-1 rounded-full text-[10px] font-semibold text-[#0B1218]">
            {product.badge}
          </span>
        )}

        <div className="absolute top-2.5 left-2.5 z-20 flex flex-col gap-1.5">
          <button
            type="button"
            onClick={() => toggleWishlist(product.id)}
            aria-label="علاقه‌مندی"
            className={`w-8 h-8 rounded-full flex items-center justify-center transition-colors ${
              isWished ? 'bg-[#0B1218] text-white' : 'aqua-glass text-[#0B1218]'
            }`}
          >
            <Heart className={`w-3.5 h-3.5 ${isWished ? 'fill-current' : ''}`} />
          </button>
          <button
            type="button"
            onClick={() => toggleCompare(product.id)}
            aria-label="مقایسه"
            className={`w-8 h-8 rounded-full flex items-center justify-center transition-colors lg:opacity-0 group-hover:opacity-100 ${
              isCompared ? 'bg-[#2D9A95] text-white' : 'aqua-glass text-[#0B1218]'
            }`}
          >
            <Scale className="w-3.5 h-3.5" />
          </button>
        </div>
      </div>

      {/* Crisp High-Contrast Porcelain Text Body */}
      <div className="p-2.5 pt-3.5 flex-1 flex flex-col justify-between gap-2.5">
        <div className="space-y-1">
          <div className="flex items-center justify-between text-[11px] text-[#0B1218]/55">
            <span>{product.brand} · {product.subCategory}</span>
            <span className="tabular-nums">★ {toFa(product.rating)}</span>
          </div>
          <button type="button" onClick={goToProduct} className="block text-right w-full">
            <h3 className="text-sm sm:text-base font-bold leading-snug line-clamp-2 group-hover:text-[#2D9A95] transition-colors">
              {product.name}
            </h3>
          </button>
        </div>

        {/* Swatches */}
        <div className="flex items-center gap-1.5 min-h-[22px]">
          {product.shades.slice(0, 5).map((sh) => (
            <button
              key={sh.id}
              type="button"
              onClick={() => setSelectedShadeId(sh.id)}
              aria-label={sh.name}
              className={`w-4.5 h-4.5 rounded-full border border-white transition-transform shadow-xs ${
                sh.id === activeShade?.id
                  ? 'scale-120 ring-2 ring-offset-1 ring-[#0B1218]'
                  : 'hover:scale-110'
              }`}
              style={{
                background: `radial-gradient(circle at 30% 30%, rgba(255,255,255,0.5), ${sh.hex} 70%)`,
              }}
            />
          ))}
        </div>

        <div className="flex items-center justify-between gap-2 pt-2.5 border-t border-[#0B1218]/[0.07]">
          <div>
            {product.salePrice && (
              <span className="block text-[10px] line-through opacity-45 tabular-nums">
                {formatToman(product.price)}
              </span>
            )}
            <span className="text-sm font-extrabold tabular-nums">{formatToman(effectivePrice)}</span>
          </div>
          <button
            type="button"
            onClick={() => addToCart(product.id, activeShade?.id)}
            className="h-9 px-3.5 rounded-full bg-[#0B1218] hover:bg-[#2D9A95] text-white text-xs font-semibold flex items-center gap-1 transition-colors whitespace-nowrap"
          >
            <Plus className="w-3.5 h-3.5" />
            <span>افزودن</span>
          </button>
        </div>
      </div>
    </article>
  );
};
