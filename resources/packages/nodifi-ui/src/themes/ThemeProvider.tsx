import { ThemeProvider as MUIThemeProvider, ThemeOptions, createTheme } from '@mui/material';
import CssBaseline from '@mui/material/CssBaseline';
import { PaletteOverride } from '@nodifi/types';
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
  paletteOverride?: PaletteOverride;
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
