import { Theme } from '@mui/material/styles';

declare module '@mui/material/Chip' {
  interface ChipPropsVariantOverrides {
    light: true;
    success: true;
    info: true;
    error: true;
    warning: true;
  }
}

export const Chip = (theme: Theme) => {
  return {
    MuiChip: {
      variants: [
        {
          props: { variant: 'light' },
          style: {
            backgroundColor: theme.palette.primary.lighter,
            color: theme.palette.primary.main,
          },
        },
        {
          props: { variant: 'light', color: 'info' },
          style: {
            backgroundColor: theme.palette.info.lighter,
            color: theme.palette.info.main,
          },
        },
        {
          props: { variant: 'light', color: 'warning' },
          style: {
            backgroundColor: theme.palette.warning.lighter,
            color: theme.palette.warning.main,
          },
        },
        {
          props: { variant: 'light', color: 'success' },
          style: {
            backgroundColor: theme.palette.success.lighter,
            color: theme.palette.success.main,
          },
        },
        {
          props: { variant: 'light', color: 'error' },
          style: {
            backgroundColor: theme.palette.error.lighter,
            color: theme.palette.error.main,
          },
        },
        {
          props: { variant: 'success' },
          style: {
            color: theme.palette.success.main,
            backgroundColor: theme.palette.success.lighter,
          },
        },
        {
          props: { variant: 'info' },
          style: {
            color: theme.palette.info.main,
            backgroundColor: theme.palette.info.lighter,
          },
        },
        {
          props: { variant: 'error' },
          style: {
            color: theme.palette.error.main,
            backgroundColor: theme.palette.error.lighter,
          },
        },
        {
          props: { variant: 'warning' },
          style: {
            color: theme.palette.warning.main,
            backgroundColor: theme.palette.warning.lighter,
          },
        },
      ],
    },
  };
};
