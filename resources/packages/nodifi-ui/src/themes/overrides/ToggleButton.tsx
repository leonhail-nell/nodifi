import { Theme, alpha } from '@mui/material/styles';

export const ToggleButton = (theme: Theme) => {
  return {
    MuiToggleButton: {
      defaultProps: {
        size: 'small',
      },
      styleOverrides: {
        root: {
          transitionProperty: 'all',
          transitionDuration: `${theme.transitions.duration.short}ms`,
          transitionTimingFunction: theme.transitions.easing.easeInOut,
          paddingTop: theme.spacing(0.846),
          paddingBottom: theme.spacing(0.846),
          borderColor: theme.palette.grey[400],
          textTransform: 'none',
          '& .MuiTypography-root': {
            fontWeight: theme.typography.fontWeightMedium,
          },
          '&.MuiToggleButton-sizeSmall': {
            paddingTop: theme.spacing(0.58),
            paddingBottom: theme.spacing(0.58),
          },
          '&.MuiToggleButton-sizeLarge': {
            fontSize: theme.typography.pxToRem(16),
            paddingTop: theme.spacing(1),
            paddingBottom: theme.spacing(1),
          },
          '&.Mui-selected': {
            backgroundColor: theme.palette.primary.main,
            color: theme.palette.primary.contrastText,
          },
          '&.Mui-selected:hover': {
            backgroundColor: theme.palette.primary.main,
          },
          ':hover': {
            backgroundColor: alpha(theme.palette.primary.main, 0.2),
            borderColor: [theme.palette.primary.main, 'important'],
            ['&.MuiToggleButtonGroup-grouped']: {
              borderLeft: `1px solid ${theme.palette.primary.main}`,
            },
          },
        },
      },
    },
  };
};
