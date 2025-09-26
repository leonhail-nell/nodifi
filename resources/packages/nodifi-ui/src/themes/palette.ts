import { SimplePaletteColorOptions, alpha } from '@mui/material';
import { green, lightBlue, orange, red } from '@mui/material/colors';
import { TypeOfEnumsBrandLogoPreference } from '@nodifi/types';
import { getColorSwatches } from '@nodifi/utils';

function createGradient(color1?: string, color2?: string) {
  return `linear-gradient(to bottom, ${color1}, ${color2})`;
}

interface IGradientsPaletteOptions {
  primary: string;
  info: string;
  success: string;
  warning: string;
  error: string;
}

declare module '@mui/material/styles/createPalette' {
  interface SimplePaletteColorOptions {
    lighter: string;
    darker: string;
  }
  interface PaletteColor {
    lighter: string;
    darker: string;
  }
  interface Palette {
    gradients: IGradientsPaletteOptions;
  }
  interface PaletteOptions {
    gradients: IGradientsPaletteOptions;
  }
  interface TypeBackground {
    sidebar: string;
    sidebarContrast: string;
  }

  interface Palette {
    sidebar: {
      main: string;
      contrast: string;
      contrastText: string;
      logoPreference: TypeOfEnumsBrandLogoPreference;
    };
    branding: {
      introducerPortalHeroImage: string;
      logos: {
        small: {
          light: string;
          dark: string;
        };
        large: {
          light: string;
          dark: string;
        };
        crmLogo?: string;
      };
    };
  }
}

declare module '@mui/material/styles' {
  interface PaletteOptions {
    tertiary: SimplePaletteColorOptions;
    red: typeof red;
    green: typeof green;
    lightBlue: typeof lightBlue;
    orange: typeof orange;
  }
  interface Palette {
    tertiary: SimplePaletteColorOptions;
    red: typeof red;
    green: typeof green;
    lightBlue: typeof lightBlue;
    orange: typeof orange;
  }
}

declare module '@mui/material' {
  interface Color {
    0: string;
    500_8: string;
    500_12: string;
    500_16: string;
    500_24: string;
    500_32: string;
    500_48: string;
    500_56: string;
    500_80: string;
  }
}

export type ThemeMode = 'light' | 'dark';

const PRIMARY = getColorSwatches('#201547');
const SECONDARY = getColorSwatches('#685BC7');
const TERTIARY = getColorSwatches('#009CDE');
const INFO = getColorSwatches('#0288D1');
const SUCCESS = getColorSwatches('#2E7D32');
const WARNING = getColorSwatches('#EF6C00');
const ERROR = getColorSwatches('#D32F2F');

const GREY = {
  0: '#FFFFFF',
  100: '#F5F5F5',
  200: '#EEEEEE',
  300: '#E0E0E0',
  400: '#BDBDBD',
  500: '#9E9E9E',
  600: '#757575',
  700: '#616161',
  800: '#424242',
  900: '#212121',
};

const GRADIENTS = {
  primary: createGradient(PRIMARY.light, PRIMARY.main),
  info: createGradient(INFO.light, INFO.main),
  success: createGradient(SUCCESS.light, SUCCESS.main),
  warning: createGradient(WARNING.light, WARNING.main),
  error: createGradient(ERROR.light, ERROR.main),
};

const COMMON = {
  common: { black: '#000', white: '#fff' },
  primary: { ...PRIMARY },
  secondary: SECONDARY,
  tertiary: TERTIARY,
  info: { ...INFO, contrastText: '#fff' },
  success: { ...SUCCESS, contrastText: GREY[800] },
  warning: { ...WARNING, contrastText: GREY[800] },
  error: { ...ERROR, contrastText: '#fff' },
  grey: GREY,
  gradients: GRADIENTS,
  text: {
    primary: alpha('#000000', 0.87),
    secondary: alpha('#000000', 0.6),
    disabled: '#9E9E9E',
  },
  red,
  green,
  lightBlue,
  orange,
};

export const palette = {
  light: {
    ...COMMON,
    mode: 'light',
    sidebar: {
      background: 'red',
      contrast: 'blue',
      contrastText: 'white',
    },
    background: { paper: '#fff', default: '#fff', sidebar: 'red', sidebarContrast: 'blue' },
  },
  dark: {
    ...COMMON,
    mode: 'dark',
    background: { paper: GREY[800], default: GREY[900], neutral: GREY[200], sidebar: 'red', sidebarContrast: 'blue' },
  },
} as const;
