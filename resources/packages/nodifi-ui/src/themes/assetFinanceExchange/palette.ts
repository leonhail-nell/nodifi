import { getColorSwatches } from '../../utils/getColorSwatches';

const PRIMARY = getColorSwatches('#52BC77');
const SECONDARY = getColorSwatches('#072221');
const TERTIARY = getColorSwatches('#52BC77');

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
    sidebar: {
      main: '#2A2A2A',
      contrast: '#52BC77',
      contrastText: '#FFFFFF',
    },
    branding: {
      logos: {
        small: {
          light: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-mini.svg`,
          dark: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-mini.svg`,
        },
        large: {
          light: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-light.svg`,
          dark: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-dark.svg`,
        },
        crmLogo: '',
      },
    },
  },
  dark: {
    ...COMMON,
    mode: 'dark',
  },
} as const;
