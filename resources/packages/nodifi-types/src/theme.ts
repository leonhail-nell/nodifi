import { SimplePaletteColorOptions } from "@mui/material";

export type ThemeLogo = {
  small: { light: string; dark: string };
  large: { light: string; dark: string };
  crmLogo?: string;
};

export interface PaletteOverride {
  primary: SimplePaletteColorOptions;
  secondary: SimplePaletteColorOptions;
  tertiary: SimplePaletteColorOptions;
  sidebar?: {
    main: string;
    contrast: string;
    contrastText: string;
  };
  branding?: {
    logos: {
      small: {
        light: string;
        dark: string;
      };
      large: {
        light: string;
        dark: string;
      };
    };
  };
}
