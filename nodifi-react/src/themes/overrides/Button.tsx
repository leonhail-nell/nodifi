import { Theme } from '@mui/material/styles';
declare module '@mui/material/Button' {
  interface ButtonPropsVariantOverrides {
    column: true;
    row: true;
    light: true;
  }
}

export const Button = (theme: Theme) => {
  return {
    MuiButton: {
      variants: [
        {
          props: { variant: 'column' },
          style: {
            maxWidth: 350,
            borderRadius: '4px',
            padding: 16,
            fontWeight: 600,
            border: '1px solid',
            borderColor: theme.palette.grey[300],
          },
        },
        {
          props: { variant: 'row' },
          style: {
            maxWidth: 350,
            borderRadius: '4px',
            padding: 16,
            fontWeight: 600,
            border: '1px solid',
            borderColor: theme.palette.grey[300],
          },
        },
        {
          props: { variant: 'light' },
          style: {
            backgroundColor: theme.palette.primary.lighter,
            '&:hover': {
              backgroundColor: theme.palette.primary.light,
            },
            fontWeight: 600,
          },
        },
      ],
      styleOverrides: {
        root: {
          textTransform: 'none',
        },
        sizeSmall: {
          fontSize: '0.92rem',
        },
        sizeMedium: {
          fontSize: '1rem',
        },
        sizeLarge: {
          fontSize: '1.14rem',
        },
      },
    },
  };
};
