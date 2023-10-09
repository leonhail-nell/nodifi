import { CssBaseline, ThemeProvider as MUIThemeProvider, ThemeOptions, createTheme } from '@mui/material';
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

export const ThemeProvider = ({ children }: ThemeProps) => {
  const themeOptions: ThemeOptions = {
    palette: {
      primary: {
        main: '#327e73',
        dark: '#000000',
      },
      secondary: {
        main: '#327e73',
      },
    },
    typography: {
      fontFamily: ['Inter', 'sans-serif'].join(','),
    },
  };

  const defaultTheme = createTheme(themeOptions);

  return (
    <MUIThemeProvider theme={defaultTheme}>
      <CssBaseline />
      {children}
    </MUIThemeProvider>
  );
};
