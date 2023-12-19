import { Theme } from '@mui/material/styles';

declare module '@mui/material/Typography' {
  interface TypographyPropsVariantOverrides {
    custom: true;
    small: true;
  }
}

export const Typography = (theme: Theme) => {
  return {
    MuiTypography: {
      variants: [
        {
          props: { variant: 'custom' },
          style: {
            fontSize: '1rem',
            fontWeight: theme.typography.fontWeightRegular,
            lineHeight: '24px',
            letterSpacing: '0.17px',
          },
        },
        {
          props: { variant: 'button' },
          style: {
            textTransform: 'none',
          },
        },
      ],
    },
  };
};
