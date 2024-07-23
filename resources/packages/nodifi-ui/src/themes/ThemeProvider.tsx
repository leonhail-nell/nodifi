import { useCurrentUser } from '@/hooks';
import { breakpoints, componentsOverride, palette, shadows, typography } from '@/themes';
import { getColorSwatches } from '@/utils';
import {
  CircularProgress,
  CssBaseline,
  ThemeProvider as MUIThemeProvider,
  ThemeOptions,
  createTheme,
} from '@mui/material';
import { ReactNode, useCallback, useMemo } from 'react';
import '../globals.css?url';
import { palette as afxPalette } from './assetFinanceExchange';

export type ThemeMode = 'light' | 'dark';

interface ThemeProps {
  children: ReactNode;
  afx?: boolean;
}

export const ThemeProvider = ({ children, afx }: ThemeProps) => {
  const { data, isFetching } = useCurrentUser(!afx);

  const mode: ThemeMode = 'light';
  const hasColorData = useMemo(() => data && (data.user.defaultGroup || data.tenant.theme), [data]);

  const getColor = useCallback(
    (colorType: 'primaryColour' | 'secondaryColour' | 'tertiaryColour') => {
      const groupColor = data?.user.defaultGroup?.[colorType];
      const tenantColor = data?.tenant.theme?.[colorType];
      return groupColor || tenantColor || '';
    },
    [data]
  );

  const paletteOverrides = useMemo(
    () =>
      hasColorData && !afx
        ? {
            primary: getColorSwatches(getColor('primaryColour')),
            secondary: getColorSwatches(getColor('secondaryColour')),
            tertiary: getColorSwatches(getColor('tertiaryColour')),
          }
        : {},
    [getColor, hasColorData, afx]
  );

  const themeOptions: ThemeOptions = useMemo(
    () => ({
      palette: {
        ...palette['light'],
        ...(afx && { ...afxPalette['light'] }),
        ...(hasColorData && { ...paletteOverrides }),
      },
      typography,
      breakpoints,
      shadows: shadows[mode],
    }),
    [paletteOverrides, mode, hasColorData, afx]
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
