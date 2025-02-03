import type { PaletteConfig } from './types';

export const DEFAULT_STOP = 500;
export const DEFAULT_STOPS = [0, 50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950, 1000];
export const LUMINACE_THRESHOLD = 17.15;
export const LIGHT_CONTRAST = '#FFFFFF';
export const DARK_CONTRAST = '#000000';

// lMin and lMax can be lightness or luminance depending on useLightness property
export const DEFAULT_PALETTE_CONFIG: PaletteConfig = {
  value: ``,
  valueStop: DEFAULT_STOP,
  swatches: [],
  hue: 0,
  saturation: 0,
  lMin: 0,
  lMax: 100,
  useLightness: true,
};
