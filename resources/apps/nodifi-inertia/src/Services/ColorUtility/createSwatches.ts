import { DEFAULT_PALETTE_CONFIG, DEFAULT_STOP } from './constants';
import { HSLToHex, hexToHSL, lightnessFromHSLum, luminanceFromHex } from './helpers';
import { createDistributionValues, createHueScale, createSaturationScale } from './scales';
import type { PaletteConfig } from './types';

export function createSwatches(palette: PaletteConfig) {
  const { value, valueStop } = palette;

  const useLightness = palette.useLightness ?? DEFAULT_PALETTE_CONFIG.useLightness;
  const hue = palette.hue ?? DEFAULT_PALETTE_CONFIG.hue;
  const saturation = palette.saturation ?? DEFAULT_PALETTE_CONFIG.saturation;
  const lMin = palette.lMin ?? DEFAULT_PALETTE_CONFIG.lMin;
  const lMax = palette.lMax ?? DEFAULT_PALETTE_CONFIG.lMax;
  const vS = valueStop ?? DEFAULT_STOP;

  // Create scales for hue & saturation
  const hueScale = createHueScale(hue, vS);
  const saturationScale = createSaturationScale(saturation, vS);

  // Get the base hex HSL values
  const { h: valueH, s: valueS, l: valueL } = hexToHSL(value);

  // Create lightness scales based on tweak + lightness/luminance of current value
  const lightnessValue = useLightness ? valueL : luminanceFromHex(value);
  const distributionScale = createDistributionValues(lMin, lMax, lightnessValue, vS);

  if (hueScale.length === 0 || saturationScale.length === 0) {
    throw new Error(`Error the required scales are not present`);
  }

  const swatches = hueScale.map(({ stop }, stopIndex) => {
    const hue = hueScale[stopIndex]?.tweak ?? 0;
    const saturation = saturationScale[stopIndex]?.tweak ?? 0;
    const distribution = distributionScale[stopIndex]?.tweak ?? 0;

    const newHue = valueH + hue;
    const newSaturation = valueS + saturation;
    const newL = useLightness ? distribution : lightnessFromHSLum(newHue, newSaturation, distribution);

    const newHex = HSLToHex(newHue, newSaturation, newL);

    return {
      stop,
      // Sometimes the initial value is changed slightly during conversion,
      // overriding that with the original value
      hex: stop === vS ? `#${value.toUpperCase()}` : newHex.toUpperCase(),
      hue: newHue,
      hueScale: hue,
      saturation: newSaturation,
      saturationScale: saturation,
      l: newL,
    };
  });

  return swatches;
}
