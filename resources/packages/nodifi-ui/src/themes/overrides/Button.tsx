import { Theme } from '@mui/material/styles';

declare module '@mui/material/Button' {
  interface ButtonPropsVariantOverrides {
    column: true;
    row: true;
    light: true;
  }
}

declare module '@mui/material/ButtonGroup' {
  interface ButtonGroupPropsVariantOverrides {
    light: true;
  }
}

export const Button = (theme: Theme) => {
  return {
    MuiButton: {
      variants: [
        {
          props: { variant: 'light' },
          style: {
            backgroundColor: theme.palette.primary.lighter,
            '&:hover': {
              backgroundColor: theme.palette.primary.light,
            },
            '&.Mui-disabled': {
              backgroundColor: theme.palette.action.disabledBackground,
              color: theme.palette.action.disabled,
            },
          },
        },
        {
          props: { variant: 'light', color: 'warning' },
          style: {
            backgroundColor: theme.palette.warning.lighter,
            color: theme.palette.warning.main,
            '&:hover': {
              backgroundColor: theme.palette.warning.light,
            },
          },
        },
        {
          props: { variant: 'light', color: 'error' },
          style: {
            backgroundColor: theme.palette.red[50],
            color: theme.palette.error.main,
            '&:hover': {
              backgroundColor: theme.palette.red[100],
            },
          },
        },
        {
          props: { variant: 'light', color: 'info' },
          style: {
            backgroundColor: theme.palette.lightBlue[50],
            color: theme.palette.info.main,
            '&:hover': {
              backgroundColor: theme.palette.lightBlue[100],
            },
          },
        },
        {
          props: { variant: 'light', color: 'success' },
          style: {
            backgroundColor: theme.palette.success.lighter,
            color: theme.palette.success.main,
            '&:hover': {
              backgroundColor: theme.palette.success.light,
            },
          },
        },
      ],
      styleOverrides: {
        root: {
          textTransform: 'none',
        },
        sizeSmall: {
          paddingTop: theme.spacing(0.58),
          paddingBottom: theme.spacing(0.58),
        },
        sizeMedium: {
          paddingTop: theme.spacing(0.846),
          paddingBottom: theme.spacing(0.846),
        },
        sizeLarge: {
          fontSize: theme.typography.pxToRem(16),
          paddingTop: theme.spacing(1),
          paddingBottom: theme.spacing(1),
        },
      },
    },
  };
};
