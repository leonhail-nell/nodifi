export const useTypographyTheme = () => {
  return {
    typography: {
      htmlFontSize: 14,
      fontSize: 14,
      fontFamily: ['Inter', 'sans-serif'].join(','),
      body1: {
        color: 'rgba(0, 0, 0, 0.87)',
        fontSize: '1rem',
        fontWeight: 400,
        letterSpacing: '0.15px',
        lineHeight: '21px',
      },
      body2: {
        fontSize: '1rem',
        fontWeight: 600,
      },
      subtitle1: {
        fontSize: '1.14rem',
        lineHeight: '28px',
        letterSpacing: '0.15px',
      },
      subtitle2: {
        fontSize: '0.85rem',
        fontWeight: 500,
        lineHeight: '18.84px',
        letterSpacing: '0.1px',
      },
      overline: {
        fontSize: '1rem',
        fontWeight: 700,
        lineHeight: '37.24px',
        letterSpacing: '1px',
      },
      caption: {
        fontSize: '0.86rem',
        lineHeight: '19.92px',
        letterSpacing: '0.4px',
      },
      h6: {
        fontSize: '1.14rem',
        fontWeight: 600,
        lineHeight: '25.6px',
        letterSpacing: '0.15px',
      },
      h5: {
        fontSize: '1.35rem',
        fontWeight: 600,
        lineHeight: '19px',
        letterSpacing: '25.35px',
      },
      h4: {
        fontSize: '1.42rem',
        fontWeight: 600,
        lineHeight: '24.7px',
        letterSpacing: '0.25px',
      },
      h3: {
        fontSize: '1.71rem',
        fontWeight: 600,
        lineHeight: '28.01px',
      },
      h2: {
        fontSize: '2.07rem',
        fontWeight: 600,
        lineHeight: '34.8px',
        letterSpacing: '-0.5px',
      },
      h1: {
        fontSize: '2.5rem',
        fontWeight: 600,
        lineHeight: '40.85px',
        letterSpacing: '-1.5px',
      },
    },
  };
};
