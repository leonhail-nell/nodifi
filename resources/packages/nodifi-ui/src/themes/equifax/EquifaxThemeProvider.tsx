import { ThemeProvider as MUIThemeProvider, createTheme } from '@mui/material';
import { ReactNode } from 'react';
import { breakpoints } from '../breakpoints';
import { componentsOverride } from '../components';
import { palette } from '../palette';
import { shadows } from '../shadows';
import { ThemeMode } from '../ThemeProvider';
import { typography } from '../typography';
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
