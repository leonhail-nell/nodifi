import { ExpandMore } from '@mui/icons-material';
import { alpha } from '@mui/material';
import { grey } from '@mui/material/colors';
import { useDefaultTheme } from './ThemeProvider';

declare module '@mui/material/Button' {
  interface ButtonPropsVariantOverrides {
    column: true;
    row: true;
  }
}

declare module '@mui/material/Typography' {
  interface TypographyPropsVariantOverrides {
    custom: true;
  }
}

export const useComponentTheme = () => {
  const defaultTheme = useDefaultTheme();
  return {
    components: {
      MuiCssBaseline: {
        styleOverrides: () => ({
          ':root': {
            fontSize: '14px',
          },
        }),
      },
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
              borderColor: grey[300],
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
              borderColor: grey[300],
            },
          },
        ],
        styleOverrides: {
          root: {
            textTransform: 'none',
          },
          sizeSmall: {
            fontSize: '0.92rem',
          },
          sizeMedium: {
            fontSize: '1rem',
          },
          sizeLarge: {
            fontSize: '1.14rem',
          },
        },
      },
      MuiTypography: {
        variants: [
          {
            props: { variant: 'custom' },
            style: {
              fontSize: '1rem',
              fontWeight: 500,
              lineHeight: '24px',
              letterSpacing: '0.17px',
            },
          },
        ],
      },
      MuiAutocomplete: {
        defaultProps: {
          popupIcon: <ExpandMore />,
        },
      },
      MuiSelect: {
        defaultProps: {
          IconComponent: ExpandMore,
        },
      },
      MuiToggleButton: {
        defaultProps: {
          size: 'small',
        },
        styleOverrides: {
          root: {
            transitionProperty: 'all',
            transitionDuration: `${defaultTheme.transitions.duration.short}ms`,
            transitionTimingFunction: defaultTheme.transitions.easing.easeInOut,
            '&.MuiToggleButton-root': {
              padding: '14px',
            },
            '&.Mui-selected': {
              backgroundColor: defaultTheme.palette.primary.main,
              color: defaultTheme.palette.primary.contrastText,
            },
            '&.Mui-selected:hover': {
              backgroundColor: defaultTheme.palette.primary.main,
            },
            ':hover': {
              backgroundColor: alpha(defaultTheme.palette.primary.main, 0.2),
              borderColor: [defaultTheme.palette.primary.main, 'important'],
              ['&.MuiToggleButtonGroup-grouped']: {
                borderLeft: `1px solid ${defaultTheme.palette.primary.main}`,
              },
            },
          },
        },
      },
      MuiFormLabel: {
        styleOverrides: {
          root: {
            fontWeight: 500,
          },
        },
      },
      MuiFormHelperText: {
        styleOverrides: {
          root: {
            lineHeight: 1,
          },
        },
      },
    },
  };
};
