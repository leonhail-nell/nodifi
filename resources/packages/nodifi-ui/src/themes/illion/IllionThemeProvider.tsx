import { ThemeProvider as MUIThemeProvider, createTheme } from '@mui/material';
import { ReactNode } from 'react';
import { breakpoints } from '../breakpoints';
import { componentsOverride } from '../components';
import { palette } from '../palette';
import { shadows } from '../shadows';
import { ThemeMode } from '../ThemeProvider';
import { typography } from '../typography';
import { palette as illionPalette } from './palette';

interface ThemeProps {
  children: ReactNode;
}

export const IllionThemeProvider = ({ children }: ThemeProps) => {
  const mode: ThemeMode = 'light';

  const illionTheme = createTheme({
    palette: {
      ...palette['light'],
      ...illionPalette['light'],
    },
    typography,
    breakpoints,
    shadows: shadows[mode],
  });

  illionTheme.components = componentsOverride(illionTheme);

  return <MUIThemeProvider theme={illionTheme}>{children}</MUIThemeProvider>;
};
