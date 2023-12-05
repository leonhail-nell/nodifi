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
          '&.MuiToggleButton-root': {
            padding: '14px',
            borderColor: theme.palette.grey[400],
            textTransform: 'none',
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
