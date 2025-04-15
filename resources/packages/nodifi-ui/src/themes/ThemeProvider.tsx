import {
  CircularProgress,
  CssBaseline,
  ThemeProvider as MUIThemeProvider,
  ThemeOptions,
  createTheme,
} from '@mui/material';
import { ReactNode, useMemo } from 'react';
import '../globals.css?url';
import { useGetTheme } from '../hooks';
import { getColorSwatches } from '../utils';
import { palette as afxPalette } from './assetFinanceExchange/palette';
import { breakpoints } from './breakpoints';
import { componentsOverride } from './components';
import { palette } from './palette';
import { shadows } from './shadows';
import { typography } from './typography';

export type ThemeMode = 'light' | 'dark';

interface ThemeProps {
  children: ReactNode;
  afx?: boolean;
}

export const ThemeProvider = ({ children, afx }: ThemeProps) => {
  const { data: currentTheme, isFetching } = useGetTheme(!afx);

  const mode: ThemeMode = 'light';

  const paletteOverrides = useMemo(
    () =>
      currentTheme
        ? {
            primary: getColorSwatches(currentTheme.primaryColour),
            secondary: getColorSwatches(currentTheme.secondaryColour),
            tertiary: getColorSwatches(currentTheme.tertiaryColour),
          }
        : {},
    [currentTheme]
  );

  const themeOptions: ThemeOptions = useMemo(
    () => ({
      palette: {
        ...palette['light'],
        ...(afx && { ...afxPalette['light'] }),
        ...paletteOverrides,
      },
      typography,
      breakpoints,
      shadows: shadows[mode],
    }),
    [paletteOverrides, mode, afx]
  );

  const defaultTheme = createTheme(themeOptions);

  defaultTheme.components = componentsOverride(defaultTheme);

  if (isFetching) {
    return <CircularProgress sx={{ position: 'absolute', top: '50%', left: '50%' }} />;
  }

  return (
    <MUIThemeProvider theme={defaultTheme}>
      <CssBaseline />
      {children}
    </MUIThemeProvider>
  );
};
