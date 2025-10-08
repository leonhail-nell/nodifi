import { getColorSwatches } from '@nodifi/utils';

const GRADIENTS = {
  primary: `radial-gradient(50% 50% at 50% 50%, #E3E2F8 0%, #EEEEEE 100%)`,
};

const PRIMARY = getColorSwatches('#4E47D1');
const SECONDARY = getColorSwatches('#110F3D');

const COMMON = {
  primary: PRIMARY,
  secondary: SECONDARY,
  gradients: GRADIENTS,
};

export const palette = {
  light: {
    ...COMMON,
    mode: 'light',
  },
  dark: {
    ...COMMON,
    mode: 'dark',
  },
} as const;

export const shadows = {
  light: {
    primary: '0 6px 16px -8px rgba(69, 63, 199, 0.80)',
    primaryLarge: '0 6px 32px -12px rgba(69, 63, 199, 0.80)',
    grey: '0 6px 16px -8px rgba(0, 0, 0, 0.70)',
    greyLarge: '0 6px 32px -12px rgba(0, 0, 0, 0.70)',
  },
};
