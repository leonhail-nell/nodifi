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
          fontSize: theme.typography.pxToRem(13),
          padding: `${theme.spacing(0.625)} ${theme.spacing(1.5)}`,
        },
        sizeMedium: {
          padding: `${theme.spacing(1)} ${theme.spacing(2)}`,
        },
        sizeLarge: {
          fontSize: theme.typography.pxToRem(16),
          padding: `${theme.spacing(1.375)} ${theme.spacing(2.75)}`,
        },
      },
    },
  };
};
