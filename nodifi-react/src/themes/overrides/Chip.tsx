import { Theme } from '@mui/material/styles';

declare module '@mui/material/Chip' {
  interface ChipPropsVariantOverrides {
    light: true;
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
      ],
    },
  };
};
