import { Theme } from '@mui/material/styles';

declare module '@mui/material/Alert' {
  interface AlertPropsVariantOverrides {
    compact: true;
  }

  interface AlertPropsColorOverrides {
    primary: true;
    'nodifi-blue': true;
  }
}

export const Alert = (theme: Theme) => {
  return {
    MuiAlert: {
      variants: [
        {
          props: { color: 'primary' },
          style: {
            backgroundColor: theme.palette.primary.main,
          },
        },
        {
          props: { color: 'nodifi-blue' },
          style: {
            backgroundColor: '#685BC7',
            color: theme.palette.common.white,
          },
        },
        {
          props: { variant: 'compact' },
          style: {
            padding: theme.spacing('3px', 0.75),
          },
        },
      ],
      styleOverrides: {
        root: {
          '& .MuiAlertTitle-root': {
            color: 'inherit',
            fontSize: '1.1rem',
            fontWeight: 600,
          },
        },
      },
    },
  };
};
