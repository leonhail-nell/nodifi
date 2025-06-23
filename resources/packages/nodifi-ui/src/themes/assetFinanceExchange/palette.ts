import { getColorSwatches } from '../../utils/getColorSwatches';

// IMPORTANT: Colours must always be defined and not empty string. MUI requires this at runtime
// https://github.com/mui/material-ui/blob/37d70201d4cb05ac9a982e0594a95cbffc99d043/packages/mui-system/src/colorManipulator/colorManipulator.js#L65

const PRIMARY = getColorSwatches('#52BC77');
const SECONDARY = getColorSwatches('#072221');
const TERTIARY = getColorSwatches('#52BC77');
const SIDEBAR = {
  main: '#2A2A2A',
  contrast: '#52BC77',
  contrastText: '#FFFFFF',
  logoPreference: 'light',
} as const;

const COMMON = {
  primary: PRIMARY,
  secondary: SECONDARY,
  tertiary: TERTIARY,
  sidebar: SIDEBAR,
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
