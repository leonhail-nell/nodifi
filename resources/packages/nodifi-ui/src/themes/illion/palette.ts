import { getColorSwatches } from '../../utils/getColorSwatches';

const PRIMARY = getColorSwatches('#8B2980');

const COMMON = {
  primary: { ...PRIMARY },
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
