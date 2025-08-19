export interface PaletteConfig {
  value: string;
  valueStop?: number;
  swatches?: SwatchValue[];
  useLightness?: boolean;
  hue?: number;
  saturation?: number;
  lMin?: number;
  lMax?: number;
}

export interface SwatchValue {
  hex: string;
  stop: number;
  hue: number;
  hueScale: number;
  saturation: number;
  saturationScale: number;
  l: number;
}
