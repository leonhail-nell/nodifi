import { ThemeProvider as MUIThemeProvider, SimplePaletteColorOptions, ThemeOptions, createTheme } from '@mui/material';
import CssBaseline from '@mui/material/CssBaseline';
import { ReactNode, useMemo } from 'react';
import '../globals.css?url';
import { breakpoints } from './breakpoints';
import { componentsOverride } from './components';
import { palette } from './palette';
import { shadows } from './shadows';
import { typography } from './typography';

export type ThemeMode = 'light' | 'dark';

interface ThemeProviderProps {
  children: ReactNode;
  paletteOverride?: {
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
  };
}

export const ThemeProvider = ({ children, paletteOverride }: ThemeProviderProps) => {
  const mode: ThemeMode = 'light';

  const themeOptions: ThemeOptions = useMemo(() => {
    return {
      palette: {
        ...palette[mode],
        ...(paletteOverride && paletteOverride),
      },
      typography,
      breakpoints,
      shadows: shadows[mode],
    };
  }, [paletteOverride]);

  const defaultTheme = createTheme(themeOptions);

  defaultTheme.components = componentsOverride(defaultTheme);

  return (
    <MUIThemeProvider theme={defaultTheme}>
      <CssBaseline />

      {children}
    </MUIThemeProvider>
  );
};
