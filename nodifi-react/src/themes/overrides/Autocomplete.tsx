import { ExpandMore } from '@mui/icons-material';
import { Theme } from '@mui/material/styles';

declare module '@mui/material/Autocomplete' {
  interface AutocompletePropsSizeOverrides {
    large: true;
  }
}

export const Autocomplete = (theme: Theme) => {
  return {
    MuiAutocomplete: {
      styleOverrides: {
        root: {
          fontWeight: theme.typography.fontWeightRegular,
          '& .MuiInputBase-input.MuiAutocomplete-input': {
            paddingTop: theme.spacing(0.12),
            paddingBottom: theme.spacing(0.12),
          },
          '& .MuiInputBase-sizeSmall .MuiInputBase-input.MuiAutocomplete-input': {
            paddingTop: theme.spacing(0.12),
            paddingBottom: theme.spacing(0.12),
          },
          '& .MuiInputBase-sizeLarge .MuiInputBase-input.MuiAutocomplete-input': {
            paddingTop: theme.spacing(0.495),
            paddingBottom: theme.spacing(0.495),
          },
        },
      },
      defaultProps: {
        popupIcon: <ExpandMore sx={{ width: theme.spacing(3) }} />,
        autoHighlight: true,
      },
    },
  };
};
