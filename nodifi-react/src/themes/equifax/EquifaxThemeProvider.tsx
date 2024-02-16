import { ThemeMode, breakpoints, componentsOverride, palette, shadows, typography } from '@/themes';
import { ThemeProvider as MUIThemeProvider, createTheme } from '@mui/material';
import { ReactNode } from 'react';
import { palette as equifaxPalette } from './palette';

interface ThemeProps {
  children: ReactNode;
}

export const EquifaxThemeProvider = ({ children }: ThemeProps) => {
  const mode: ThemeMode = 'light';

  const equifaxTheme = createTheme({
    palette: {
      ...palette['light'],
      ...equifaxPalette['light'],
    },
    typography,
    breakpoints,
    shadows: shadows[mode],
  });

  equifaxTheme.components = componentsOverride(equifaxTheme);

  return <MUIThemeProvider theme={equifaxTheme}>{children}</MUIThemeProvider>;
};
