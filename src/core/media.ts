export const GENERATED_ASSETS = {
  modernHero: '/src/assets/images/modern_pop_beauty_hero_1796322817594.jpg',
  classicHero: '/src/assets/images/classic_maison_hero_1796322817630.jpg',
  glassHero: '/src/assets/images/glass_aqua_hero_1796322818413.jpg',
  skincareSerum: '/src/assets/images/skincare_serum_editorial_1796322818503.jpg',
  velvetLipstick: '/src/assets/images/velvet_lipstick_editorial_1796322818393.jpg',
  botanicalFragrance: '/src/assets/images/botanical_fragrance_editorial_1796322818680.jpg',
  eyeMascaraPalette: '/src/assets/images/eye_mascara_palette_1796331967717.jpg',
  foundationStudio: '/src/assets/images/foundation_concealer_studio_1796331968780.jpg',
  blushPowderCompact: '/src/assets/images/blush_powder_compact_1796331969770.jpg',
  sunscreenCreamJar: '/src/assets/images/sunscreen_cream_jar_1796331970044.jpg',
  nailToolsBrushes: '/src/assets/images/nail_tools_brushes_1796331970023.jpg',
  luxuryGiftSet: '/src/assets/images/luxury_gift_set_1796331970349.jpg',
} as const;

export interface ImageSlotNote {
  slot: string;
  aspectRatio: string;
  lighting: string;
  crop: string;
  colorGrade: string;
}
