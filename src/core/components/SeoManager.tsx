import React, { useEffect } from 'react';
import type { Product } from '../types';

interface SeoManagerProps {
  title: string;
  description: string;
  product?: Product;
}

export const SeoManager: React.FC<SeoManagerProps> = ({ title, description, product }) => {
  useEffect(() => {
    document.title = title;
    const descEl = document.querySelector('meta[name="description"]');
    if (descEl) descEl.setAttribute('content', description);
    const ogTitle = document.querySelector('meta[property="og:title"]');
    if (ogTitle) ogTitle.setAttribute('content', title);
    const ogDesc = document.querySelector('meta[property="og:description"]');
    if (ogDesc) ogDesc.setAttribute('content', description);

    const orgSchema = {
      '@context': 'https://schema.org',
      '@type': 'Organization',
      name: 'آرکا بیوتی',
      alternateName: 'Arka Beauty',
      url: window.location.origin,
      telephone: '09123456789',
      sameAs: ['https://instagram.com/arka.beauty'],
    };

    const productSchema = product
      ? {
          '@context': 'https://schema.org',
          '@type': 'Product',
          name: product.name,
          brand: { '@type': 'Brand', name: product.brand },
          description: product.shortDescription,
          offers: {
            '@type': 'Offer',
            priceCurrency: 'IRR',
            price: (product.salePrice ?? product.price) * 10,
            availability:
              product.stockStatus === 'out_of_stock'
                ? 'https://schema.org/OutOfStock'
                : 'https://schema.org/InStock',
          },
          aggregateRating: {
            '@type': 'AggregateRating',
            ratingValue: product.rating,
            reviewCount: product.reviewCount,
          },
        }
      : null;

    let script = document.getElementById('arka-jsonld') as HTMLScriptElement | null;
    if (!script) {
      script = document.createElement('script');
      script.id = 'arka-jsonld';
      script.type = 'application/ld+json';
      document.head.appendChild(script);
    }
    script.textContent = JSON.stringify(productSchema ? [orgSchema, productSchema] : orgSchema);
  }, [title, description, product]);

  return null;
};
