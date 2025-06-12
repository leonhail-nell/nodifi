import { getColorSwatches } from '../../utils/getColorSwatches';

const PRIMARY = getColorSwatches('#201547');
const SECONDARY = getColorSwatches('#685BC7');
const TERTIARY = getColorSwatches('#009CDE');

const COMMON = {
  primary: { ...PRIMARY },
  secondary: { ...SECONDARY },
  tertiary: { ...TERTIARY },
  sidebar: {
    main: '',
    contrast: '',
    contrastText: '',
  },
  branding: {
    logos: {
      small: {
        light: '',
        dark: '',
      },
      large: {
        light: '',
        dark: '',
      },
    },
  },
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
