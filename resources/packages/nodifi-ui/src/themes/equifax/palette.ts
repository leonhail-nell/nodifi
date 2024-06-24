import { getColorSwatches } from '@/utils/common/getColorSwatches';

const PRIMARY = getColorSwatches('#9E1C33');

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
