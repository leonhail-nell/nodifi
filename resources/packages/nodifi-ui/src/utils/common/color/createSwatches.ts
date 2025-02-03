import { DARK_CONTRAST, DEFAULT_PALETTE_CONFIG, DEFAULT_STOP, LIGHT_CONTRAST, LUMINACE_THRESHOLD } from './constants';
import { HSLToHex, hexToHSL, lightnessFromHSLum, luminanceFromHex } from './helpers';
import { createDistributionValues, createHueScale, createSaturationScale } from './scales';

export const createSwatches = (hexColor: string) => {
  const value = hexColor.startsWith(`#`) ? hexColor.slice(1) : hexColor;
  const useLightness = DEFAULT_PALETTE_CONFIG.useLightness;
  const hue = DEFAULT_PALETTE_CONFIG.hue;
  const saturation = DEFAULT_PALETTE_CONFIG.saturation;
  const lMin = DEFAULT_PALETTE_CONFIG.lMin;
  const lMax = DEFAULT_PALETTE_CONFIG.lMax;
  const vS = DEFAULT_STOP;
  const hueScale = createHueScale(hue, vS);
  const saturationScale = createSaturationScale(saturation, vS);
  const { h: valueH, s: valueS, l: valueL } = hexToHSL(value);
  const lightnessValue = useLightness ? valueL : luminanceFromHex(value);
  const distributionScale = createDistributionValues(lMin, lMax, lightnessValue, vS);
  const isLightColor = luminanceFromHex(value) > LUMINACE_THRESHOLD;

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

    return stop === vS ? `#${value.toUpperCase()}` : newHex.toUpperCase();
  });

  return [isLightColor ? DARK_CONTRAST : LIGHT_CONTRAST, ...swatches];
};
