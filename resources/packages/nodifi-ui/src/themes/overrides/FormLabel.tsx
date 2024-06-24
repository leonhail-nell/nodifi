import { Theme } from '@mui/material/styles';

export const FormLabel = (theme: Theme) => {
  return {
    MuiFormLabel: {
      styleOverrides: {
        root: {
          fontWeight: theme.typography.fontWeightMedium,
          '&.Mui-focused': {
            color: theme.palette.text.primary,
          },
        },
      },
    },
  };
};
