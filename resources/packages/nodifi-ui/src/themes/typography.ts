const FONT_PRIMARY = 'Inter';

export const typography = {
  htmlFontSize: 14,
  fontSize: 14,
  fontFamily: [FONT_PRIMARY, 'sans-serif'].join(','),
  body1: {
    color: 'rgba(0, 0, 0, 0.87)',
    fontSize: '1rem',
    fontWeight: 400,
  },
  body2: {
    fontSize: '1rem',
    fontWeight: 600,
  },
  subtitle1: {
    fontSize: '1.14rem',
  },
  subtitle2: {
    fontSize: '0.85rem',
    fontWeight: 500,
  },
  overline: {
    fontSize: '1rem',
    fontWeight: 700,
  },
  caption: {
    fontSize: '0.86rem',
  },
  h6: {
    fontSize: '1.14rem',
    fontWeight: 600,
  },
  h5: {
    fontSize: '1.35rem',
    fontWeight: 600,
  },
  h4: {
    fontSize: '1.42rem',
    fontWeight: 600,
  },
  h3: {
    fontSize: '1.71rem',
    fontWeight: 600,
  },
  h2: {
    fontSize: '2.07rem',
    fontWeight: 600,
  },
  h1: {
    fontSize: '2.5rem',
    fontWeight: 600,
  },
  small: {
    color: 'rgba(0, 0, 0, 0.6)',
    fontSize: '0.86rem',
  },
  buttonMedium: {
    textTransform: 'capitalize',
    fontSize: '14px',
    lineHeight: '24px',
    fontWeight: 500,
  },
} as const;
