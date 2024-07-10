import { getColorSwatches } from '@/utils/common/getColorSwatches';

const PRIMARY = getColorSwatches('#52BC77');
const SECONDARY = getColorSwatches('#072221');
const TERTIARY = getColorSwatches('#A2D5AE');

const COMMON = {
  primary: { ...PRIMARY },
  secondary: { ...SECONDARY },
  tertiary: { ...TERTIARY },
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
