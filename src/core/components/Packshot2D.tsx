import React, { useState } from 'react';
import type { PackshotShape, Product, SkinId } from '../types';

interface Packshot2DProps {
  shape: PackshotShape;
  shadeColor: string;
  secondaryColor?: string;
  accentColor?: string;
  brandLatin?: string;
  className?: string;
}

export const Packshot2D: React.FC<Packshot2DProps> = ({
  shape,
  shadeColor,
  secondaryColor = '#F3DEC3',
  accentColor = '#B8923F',
  brandLatin = 'ARKA',
  className = 'w-full h-full',
}) => {
  const uid = React.useId().replace(/:/g, '');

  const renderShape = () => {
    switch (shape) {
      case 'lipstick':
        return (
          <g>
            {/* Contact shadow */}
            <ellipse cx="100" cy="182" rx="34" ry="7" fill="rgba(20,16,14,0.14)" />
            {/* Base */}
            <rect x="78" y="118" width="44" height="62" rx="5" fill={`url(#metal-${uid})`} />
            <rect x="82" y="106" width="36" height="14" rx="2" fill="#E8D3A2" />
            {/* Gold rim highlight */}
            <rect x="78" y="118" width="44" height="3" fill="rgba(255,255,255,0.55)" />
            {/* Lipstick bullet */}
            <path
              d="M85 106 L85 60 C85 52, 108 38, 115 54 L115 106 Z"
              fill={shadeColor}
            />
            <path
              d="M89 58 C95 48, 108 44, 113 54 C109 64, 96 68, 89 58 Z"
              fill="rgba(255,255,255,0.22)"
            />
            <rect x="87" y="64" width="6" height="40" rx="3" fill="rgba(255,255,255,0.18)" />
            {/* Engraved brand */}
            <text x="100" y="154" textAnchor="middle" fontSize="8" letterSpacing="2" fill="rgba(20,16,14,0.65)" fontFamily="serif">
              {brandLatin.slice(0, 6).toUpperCase()}
            </text>
          </g>
        );

      case 'gloss':
        return (
          <g>
            <ellipse cx="100" cy="182" rx="30" ry="6" fill="rgba(20,16,14,0.12)" />
            {/* Cap */}
            <rect x="80" y="34" width="40" height="44" rx="6" fill={`url(#metal-${uid})`} />
            {/* Glass tube */}
            <rect x="76" y="78" width="48" height="100" rx="12" fill="rgba(255,255,255,0.55)" stroke="rgba(20,16,14,0.12)" strokeWidth="1.5" />
            {/* Liquid inside */}
            <rect x="81" y="86" width="38" height="86" rx="9" fill={shadeColor} />
            {/* Specular highlight */}
            <rect x="85" y="90" width="7" height="76" rx="3.5" fill="rgba(255,255,255,0.45)" />
            <text x="100" y="135" textAnchor="middle" fontSize="7.5" letterSpacing="1.5" fill="rgba(255,255,255,0.85)" fontFamily="sans-serif">
              GLOSS
            </text>
          </g>
        );

      case 'balm':
        return (
          <g>
            <ellipse cx="100" cy="176" rx="44" ry="8" fill="rgba(20,16,14,0.14)" />
            <rect x="64" y="64" width="72" height="108" rx="18" fill={shadeColor} />
            <rect x="64" y="54" width="72" height="24" rx="8" fill="#FAF6F0" stroke="rgba(20,16,14,0.1)" />
            <rect x="72" y="84" width="10" height="76" rx="5" fill="rgba(255,255,255,0.32)" />
            <circle cx="100" cy="122" r="18" fill="rgba(255,255,255,0.82)" />
            <text x="100" y="125" textAnchor="middle" fontSize="7" letterSpacing="1.2" fill="#17120F">
              BAUME
            </text>
          </g>
        );

      case 'mascara':
        return (
          <g>
            <ellipse cx="100" cy="182" rx="24" ry="5" fill="rgba(20,16,14,0.14)" />
            <rect x="84" y="34" width="32" height="144" rx="10" fill={shadeColor} />
            <rect x="84" y="76" width="32" height="6" fill={accentColor} />
            <rect x="89" y="40" width="5" height="130" rx="2.5" fill="rgba(255,255,255,0.22)" />
            <text
              x="100"
              y="130"
              textAnchor="middle"
              fontSize="7"
              letterSpacing="2"
              fill="rgba(255,255,255,0.85)"
              transform="rotate(-90 100 130)"
            >
              {brandLatin.slice(0, 8).toUpperCase()}
            </text>
          </g>
        );

      case 'palette':
        return (
          <g>
            <ellipse cx="100" cy="178" rx="64" ry="8" fill="rgba(20,16,14,0.14)" />
            <rect x="38" y="56" width="124" height="116" rx="12" fill="#2A211F" />
            <rect x="44" y="62" width="112" height="104" rx="8" fill="#F4EDE5" />
            {[0, 1, 2].map((row) =>
              [0, 1, 2].map((col) => {
                const fills = [
                  '#F3DEC3', shadeColor, '#D9A76A',
                  '#C97F6B', '#8E494D', secondaryColor,
                  '#6A3B3D', '#E6B89C', '#462629',
                ];
                const idx = row * 3 + col;
                return (
                  <rect
                    key={idx}
                    x={52 + col * 34}
                    y={70 + row * 31}
                    width="28"
                    height="25"
                    rx="4"
                    fill={fills[idx]}
                  />
                );
              }),
            )}
          </g>
        );

      case 'foundation':
        return (
          <g>
            <ellipse cx="100" cy="182" rx="34" ry="7" fill="rgba(20,16,14,0.14)" />
            {/* Pump cap */}
            <rect x="86" y="34" width="28" height="30" rx="4" fill="#1C1917" />
            <rect x="82" y="58" width="36" height="12" rx="2" fill={`url(#metal-${uid})`} />
            {/* Glass bottle */}
            <rect x="70" y="70" width="60" height="108" rx="12" fill="rgba(255,255,255,0.6)" stroke="rgba(20,16,14,0.14)" />
            <rect x="75" y="76" width="50" height="96" rx="8" fill={shadeColor} />
            <rect x="80" y="82" width="8" height="84" rx="4" fill="rgba(255,255,255,0.34)" />
            {/* Label */}
            <rect x="78" y="106" width="44" height="44" rx="3" fill="rgba(255,255,255,0.88)" />
            <text x="100" y="124" textAnchor="middle" fontSize="7" letterSpacing="1.2" fill="#17120F">
              TEINT
            </text>
            <text x="100" y="137" textAnchor="middle" fontSize="6" fill="#6B625C">
              SÉRUM
            </text>
          </g>
        );

      case 'compact':
        return (
          <g>
            <ellipse cx="100" cy="176" rx="52" ry="9" fill="rgba(20,16,14,0.14)" />
            <circle cx="100" cy="116" r="54" fill={`url(#metal-${uid})`} />
            <circle cx="100" cy="116" r="46" fill="#FAF6F0" />
            <circle cx="100" cy="116" r="40" fill={shadeColor} />
            <path d="M72 98 A 35 35 0 0 1 124 88" stroke="rgba(255,255,255,0.38)" strokeWidth="5" strokeLinecap="round" fill="none" />
          </g>
        );

      case 'serum':
        return (
          <g>
            <ellipse cx="100" cy="182" rx="34" ry="7" fill="rgba(20,16,14,0.13)" />
            {/* Pipette */}
            <path d="M92 28 C92 20, 108 20, 108 28 L108 52 L92 52 Z" fill="#FAF7F2" stroke="rgba(20,16,14,0.15)" />
            <rect x="84" y="50" width="32" height="16" rx="4" fill={`url(#metal-${uid})`} />
            {/* Bottle */}
            <path d="M76 74 C76 66, 124 66, 124 74 L132 90 L132 168 C132 175, 126 178, 118 178 L82 178 C74 178, 68 175, 68 168 L68 90 Z" fill="rgba(255,255,255,0.55)" stroke="rgba(20,16,14,0.14)" />
            <rect x="73" y="92" width="54" height="80" rx="8" fill={shadeColor} opacity="0.88" />
            {/* Dropper glass stem */}
            <rect x="97" y="72" width="6" height="80" rx="3" fill="rgba(255,255,255,0.5)" />
            <rect x="78" y="98" width="7" height="66" rx="3.5" fill="rgba(255,255,255,0.42)" />
            <rect x="76" y="114" width="48" height="38" rx="4" fill="rgba(255,255,255,0.88)" />
            <text x="100" y="132" textAnchor="middle" fontSize="6.5" letterSpacing="1.2" fill="#17120F">
              SÉRUM
            </text>
            <text x="100" y="143" textAnchor="middle" fontSize="5.5" fill="#5A636A">
              30 ML
            </text>
          </g>
        );

      case 'cream_jar':
        return (
          <g>
            <ellipse cx="100" cy="176" rx="54" ry="9" fill="rgba(20,16,14,0.14)" />
            <rect x="52" y="74" width="96" height="26" rx="6" fill="#231D1A" />
            <rect x="50" y="98" width="100" height="72" rx="14" fill={shadeColor} stroke="rgba(20,16,14,0.12)" />
            <rect x="58" y="106" width="12" height="54" rx="6" fill="rgba(255,255,255,0.42)" />
            <rect x="74" y="118" width="52" height="30" rx="3" fill="rgba(255,255,255,0.85)" />
            <text x="100" y="135" textAnchor="middle" fontSize="7" letterSpacing="1.5" fill="#17120F">
              CRÈME
            </text>
          </g>
        );

      case 'tube':
        return (
          <g>
            <ellipse cx="100" cy="182" rx="32" ry="6" fill="rgba(20,16,14,0.12)" />
            <path d="M68 42 L132 42 L120 150 L80 150 Z" fill={shadeColor} stroke="rgba(20,16,14,0.1)" />
            <rect x="68" y="40" width="64" height="10" rx="2" fill="rgba(255,255,255,0.45)" />
            <rect x="86" y="150" width="28" height="28" rx="4" fill="#FAF7F2" stroke="rgba(20,16,14,0.14)" />
            <rect x="78" y="74" width="44" height="44" rx="4" fill="rgba(255,255,255,0.86)" />
            <text x="100" y="96" textAnchor="middle" fontSize="7" letterSpacing="1" fill="#17120F">
              SOIN
            </text>
            <text x="100" y="108" textAnchor="middle" fontSize="6" fill="#5A636A">
              ARKA
            </text>
          </g>
        );

      case 'perfume':
        return (
          <g>
            <ellipse cx="100" cy="182" rx="44" ry="8" fill="rgba(20,16,14,0.16)" />
            {/* Ornate gold cap */}
            <circle cx="100" cy="44" r="16" fill={`url(#metal-${uid})`} />
            <rect x="88" y="56" width="24" height="14" rx="2" fill={`url(#metal-${uid})`} />
            {/* Crystal flacon */}
            <rect x="58" y="70" width="84" height="108" rx="14" fill="rgba(255,255,255,0.65)" stroke="#B8923F" strokeWidth="1.2" />
            <rect x="64" y="78" width="72" height="92" rx="10" fill={shadeColor} opacity="0.82" />
            {/* Facet lines */}
            <line x1="64" y1="78" x2="80" y2="170" stroke="rgba(255,255,255,0.35)" strokeWidth="2" />
            <line x1="136" y1="78" x2="120" y2="170" stroke="rgba(255,255,255,0.25)" strokeWidth="2" />
            {/* Plaque label */}
            <rect x="75" y="102" width="50" height="44" rx="2" fill="#F8F2E6" stroke="#B8923F" strokeWidth="1" />
            <text x="100" y="121" textAnchor="middle" fontSize="7" letterSpacing="1.5" fill="#14100E" fontFamily="serif">
              MAISON
            </text>
            <text x="100" y="134" textAnchor="middle" fontSize="6" letterSpacing="1" fill="#4A1523" fontFamily="serif">
              PARFUM
            </text>
          </g>
        );

      case 'nail_polish':
        return (
          <g>
            <ellipse cx="100" cy="180" rx="34" ry="7" fill="rgba(20,16,14,0.14)" />
            <rect x="86" y="38" width="28" height="58" rx="6" fill="#1D1918" />
            <rect x="68" y="96" width="64" height="80" rx="14" fill="rgba(255,255,255,0.5)" stroke="rgba(20,16,14,0.14)" />
            <rect x="73" y="102" width="54" height="68" rx="10" fill={shadeColor} />
            <rect x="79" y="108" width="8" height="54" rx="4" fill="rgba(255,255,255,0.4)" />
          </g>
        );

      case 'brush':
        return (
          <g>
            <ellipse cx="100" cy="182" rx="24" ry="5" fill="rgba(20,16,14,0.12)" />
            {/* Bristles */}
            <path d="M74 72 C72 42, 126 30, 126 72 L116 92 L84 92 Z" fill="#E8D8CA" />
            <path d="M74 68 C78 44, 120 34, 124 66" stroke="#8C7362" strokeWidth="1.5" fill="none" opacity="0.5" />
            {/* Ferrule */}
            <rect x="85" y="92" width="30" height="24" rx="2" fill={`url(#metal-${uid})`} />
            {/* Handle */}
            <path d="M88 116 L112 116 L106 178 L94 178 Z" fill="#2A2220" />
          </g>
        );

      case 'sponge':
        return (
          <g>
            <ellipse cx="100" cy="176" rx="42" ry="8" fill="rgba(20,16,14,0.14)" />
            <path
              d="M100 44 C118 44, 146 106, 142 138 C139 162, 120 172, 100 172 C80 172, 61 162, 58 138 C54 106, 82 44, 100 44 Z"
              fill={shadeColor}
            />
            <ellipse cx="86" cy="108" rx="8" ry="22" transform="rotate(-14 86 108)" fill="rgba(255,255,255,0.28)" />
          </g>
        );

      case 'gift_box':
      default:
        return (
          <g>
            <ellipse cx="100" cy="178" rx="64" ry="9" fill="rgba(20,16,14,0.16)" />
            <rect x="44" y="72" width="112" height="100" rx="8" fill={shadeColor} />
            <rect x="40" y="60" width="120" height="22" rx="5" fill="#FAF4EA" stroke={accentColor} strokeWidth="1.2" />
            {/* Ribbon */}
            <rect x="92" y="60" width="16" height="112" fill={accentColor} />
            <path d="M100 60 C82 40, 68 50, 84 60 C116 60, 132 50, 116 60 Z" fill={accentColor} />
            <circle cx="100" cy="116" r="14" fill="#FAF4EA" stroke={accentColor} strokeWidth="1.5" />
            <text x="100" y="120" textAnchor="middle" fontSize="9" fill="#4A1523" fontFamily="serif">
              آ
            </text>
          </g>
        );
    }
  };

  return (
    <svg viewBox="0 0 200 200" className={className} aria-hidden="true">
      <defs>
        <linearGradient id={`metal-${uid}`} x1="0%" y1="0%" x2="100%" y2="0%">
          <stop offset="0%" stopColor="#A68238" />
          <stop offset="35%" stopColor="#EAD292" />
          <stop offset="65%" stopColor="#C8A24E" />
          <stop offset="100%" stopColor="#8E6D28" />
        </linearGradient>
      </defs>
      {renderShape()}
    </svg>
  );
};

interface ProductVisualProps {
  product: Product;
  shadeHex?: string;
  preferPhoto?: boolean;
  skin?: SkinId;
  className?: string;
}

export const ProductVisual: React.FC<ProductVisualProps> = ({
  product,
  shadeHex,
  preferPhoto = true,
  skin = 'modern',
  className = '',
}) => {
  const [imgError, setImgError] = useState(false);
  const activeHex = shadeHex || product.shades[0]?.hex || product.accentColor;

  if (preferPhoto && product.editorialImage && !imgError) {
    return (
      <div className={`relative w-full h-full overflow-hidden ${className}`}>
        <img
          src={product.editorialImage}
          alt={product.name}
          loading="lazy"
          referrerPolicy="no-referrer"
          onError={() => setImgError(true)}
          className="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
        />
      </div>
    );
  }

  const bgBySkin: Record<SkinId, string> = {
    modern: `radial-gradient(circle at 50% 35%, ${activeHex}24 0%, #FFF3E3 72%)`,
    classic: `radial-gradient(circle at 50% 35%, #FFFFFF 0%, #EFE5D3 75%)`,
    glass: `radial-gradient(circle at 30% 25%, ${activeHex}40 0%, rgba(255,255,255,0.65) 50%, #D9F2F0 100%)`,
  };

  return (
    <div
      className={`relative w-full h-full flex items-center justify-center overflow-hidden ${className}`}
      style={{ background: bgBySkin[skin] }}
    >
      <div className="w-[74%] h-[74%] transition-transform duration-300 ease-out group-hover:scale-105">
        <Packshot2D
          shape={product.packshot}
          shadeColor={activeHex}
          secondaryColor={product.shades[0]?.secondaryHex}
          accentColor={product.accentColor}
          brandLatin={product.brandLatin}
        />
      </div>
    </div>
  );
};
