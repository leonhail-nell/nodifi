import { ExpandMore } from '@mui/icons-material';
import { Theme } from '@mui/material/styles';

export const Autocomplete = (theme: Theme) => {
  return {
    MuiAutocomplete: {
      styleOverrides: {
        root: {
          fontWeight: theme.typography.fontWeightRegular,
        },
      },
      defaultProps: {
        popupIcon: <ExpandMore />,
      },
    },
  };
};
