import { Theme } from '@mui/material/styles';

declare module '@mui/material/Chip' {
  interface ChipPropsVariantOverrides {
    light: true;
    success: true;
    info: true;
    error: true;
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
      ],
    },
  };
};
