import { LoadingStatus } from '@/constants';
import { useCurrentUser } from '@/hooks';
import { breakpoints, componentsOverride, palette, shadows, typography } from '@/themes';
import { getColorSwatches } from '@/utils/common/getColorSwatches';
import {
  CircularProgress,
  CssBaseline,
  ThemeProvider as MUIThemeProvider,
  ThemeOptions,
  createTheme,
} from '@mui/material';
import { ReactNode, useCallback, useMemo } from 'react';
import '../globals.css';

export type ThemeMode = 'light' | 'dark';

interface ThemeProps {
  children: ReactNode;
}

export const ThemeProvider = ({ children }: ThemeProps) => {
  const { data, status } = useCurrentUser();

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
      hasColorData
        ? {
            primary: getColorSwatches(getColor('primaryColour')),
            secondary: getColorSwatches(getColor('secondaryColour')),
            tertiary: getColorSwatches(getColor('tertiaryColour')),
          }
        : {},
    [getColor, hasColorData]
  );

  const themeOptions: ThemeOptions = useMemo(
    () => ({
      palette: {
        ...palette['light'],
        ...(hasColorData && { ...paletteOverrides }),
      },
      typography,
      breakpoints,
      shadows: shadows[mode],
    }),
    [paletteOverrides, mode, hasColorData]
  );

  const defaultTheme = createTheme(themeOptions);

  defaultTheme.components = componentsOverride(defaultTheme);

  if (status === LoadingStatus.Loading) {
    return <CircularProgress sx={{ position: 'absolute', top: '50%', left: '50%' }} />;
  }

  return (
    <MUIThemeProvider theme={defaultTheme}>
      <CssBaseline />
      {children}
    </MUIThemeProvider>
  );
};
