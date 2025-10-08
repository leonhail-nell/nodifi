import { ThemeProvider as MUIThemeProvider, createTheme } from '@mui/material';
import { deepmerge } from '@mui/utils';
import { ReactNode } from 'react';
import { breakpoints } from '../breakpoints';
import { componentsOverride } from '../components';
import { palette } from '../palette';
import { shadows } from '../shadows';
import { ThemeMode } from '../ThemeProvider';
import { typography } from '../typography';
import { palette as insightsPalette, shadows as insightsShadows } from './palette';

interface ThemeProps {
  children: ReactNode;
}

export const InsightsThemeProvider = ({ children }: ThemeProps) => {
  const mode: ThemeMode = 'light';

  const insightsTheme = createTheme(
    deepmerge(
      {
        palette: palette['light'],
        typography,
        breakpoints,
        shadows: shadows[mode],
      },
      {
        palette: insightsPalette[mode],
        customShadows: insightsShadows[mode],
      }
    )
  );

  insightsTheme.components = componentsOverride(insightsTheme);

  return <MUIThemeProvider theme={insightsTheme}>{children}</MUIThemeProvider>;
};
