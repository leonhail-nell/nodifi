import { ExpandMore } from '@mui/icons-material';
import { Theme } from '@mui/material/styles';

export const Select = (theme: Theme) => {
  return {
    MuiSelect: {
      styleOverrides: {
        root: {
          fontWeight: theme.typography.fontWeightRegular,
        },
      },
      defaultProps: {
        IconComponent: ExpandMore,
      },
    },
  };
};
