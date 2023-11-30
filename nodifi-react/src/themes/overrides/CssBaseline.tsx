import { Theme } from '@mui/material/styles';

export const CssBaseline = (theme: Theme) => {
  return {
    MuiCssBaseline: {
      styleOverrides: {
        root: {
          fontSize: '14px',
          fontWeight: theme.typography.fontWeightRegular,
        },
      },
    },
  };
};
