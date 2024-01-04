import { Theme } from '@mui/material/styles';

export const TextField = (theme: Theme) => {
  return {
    MuiTextField: {
      styleOverrides: {
        root: {
          '& .Mui-disabled': {
            background: theme.palette.grey[200],
          },
        },
      },
    },
  };
};
