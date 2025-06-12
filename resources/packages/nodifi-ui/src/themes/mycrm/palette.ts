import { getColorSwatches } from '../../utils/getColorSwatches';

const PRIMARY = getColorSwatches('#1128B3');
const SECONDARY = getColorSwatches('#D0D4F1');
const TERTIARY = getColorSwatches('#FEC91D');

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
