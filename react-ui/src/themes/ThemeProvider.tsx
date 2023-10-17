import { useComponentTheme, usePaletteTheme, useTypographyTheme } from '@/themes';
import { CssBaseline, ThemeProvider as MUIThemeProvider, createTheme } from '@mui/material';
import { ReactNode } from 'react';

interface ThemeType {
  [key: string]: Partial<Record<string, { [property: string]: string | number } | object>>;
}

interface ThemeProps {
  children: ReactNode;
}

declare module '@mui/material/styles' {
  interface Theme {
    ui: ThemeType;
  }
}

export const useDefaultTheme = () => {
  const paletteTheme = usePaletteTheme();
  return createTheme({ ...paletteTheme });
};

export const ThemeProvider = ({ children }: ThemeProps) => {
  const defaultTheme = useDefaultTheme();
  const componentTheme = useComponentTheme();
  const typographyTheme = useTypographyTheme();
  const theme = createTheme(defaultTheme, { ...typographyTheme, ...componentTheme });

  return (
    <MUIThemeProvider theme={theme}>
      <CssBaseline />
      {children}
    </MUIThemeProvider>
  );
};
