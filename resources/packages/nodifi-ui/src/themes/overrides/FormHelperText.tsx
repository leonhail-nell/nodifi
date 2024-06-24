import { Theme } from '@mui/material/styles';

export const FormHelperText = (theme: Theme) => {
  return {
    MuiFormHelperText: {
      styleOverrides: {
        root: {
          fontWeight: theme.typography.fontWeightRegular,
          lineHeight: 1,
        },
      },
    },
  };
};
