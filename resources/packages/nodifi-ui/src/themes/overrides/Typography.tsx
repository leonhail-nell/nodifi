declare module '@mui/material/Typography' {
  interface TypographyPropsVariantOverrides {
    label: true;
    small: true;
    buttonMedium: true;
  }
}

export const Typography = () => {
  return {
    MuiTypography: {
      variants: [
        {
          props: { variant: 'label' },
          style: {
            fontSize: '1rem',
            fontWeight: 500,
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
