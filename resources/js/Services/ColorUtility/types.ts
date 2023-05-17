export interface PaletteConfig {
  value: string;
  valueStop?: number;
  swatches?: SwatchValue[];
  useLightness?: boolean;
  h?: number;
  s?: number;
  lMin?: number;
  lMax?: number;
}

export interface SwatchValue {
  hex: string;
  stop: number;
  h: number;
  hScale: number;
  s: number;
  sScale: number;
  l: number;
}
