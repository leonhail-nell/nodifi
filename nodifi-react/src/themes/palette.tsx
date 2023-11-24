import { alpha } from '@mui/material';

export const usePaletteTheme = () => {
  return {
    typography: {
      fontFamily: ['Inter', 'sans-serif'].join(','),
    },
    palette: {
      primary: {
        main: '#1128B3',
        contrastText: '#ffffff',
      },
      secondary: {
        main: '#6A1B9A',
        contrastText: '#ffffff',
      },
      error: {
        main: '#D32F2F',
        contrastText: '#ffffff',
      },
      warning: {
        main: '#EF6C00',
        contrastText: '#ffffff',
      },
      info: {
        main: '#0288D1',
        contrastText: '#ffffff',
      },
      success: {
        main: '#2E7D32',
        contrastText: '#ffffff',
      },
      text: {
        primary: alpha('#000000', 0.87),
        secondary: alpha('#000000', 0.6),
        disabled: '#9E9E9E',
      },
    },
  };
};
