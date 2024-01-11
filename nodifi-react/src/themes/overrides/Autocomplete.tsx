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
          '& .MuiInputBase-root.MuiOutlinedInput-root': {
            padding: theme.spacing(0),
          },
          '& .MuiOutlinedInput-root .MuiAutocomplete-input': {
            padding: theme.spacing(0),
          },
          '& .MuiTextField-root ': {
            '& .MuiInputBase-root': {
              '& .MuiInputBase-input.MuiAutocomplete-input': {
                paddingTop: theme.spacing(1),
                paddingBottom: theme.spacing(1),
                paddingLeft: theme.spacing(1.75),
                paddingRight: theme.spacing(1.75),
              },
            },
            '& .MuiInputBase-root.MuiInputBase-sizeSmall': {
              '& .MuiInputBase-input.MuiAutocomplete-input': {
                paddingTop: theme.spacing(0.625),
                paddingBottom: theme.spacing(0.625),
              },
            },
            '& .MuiInputBase-root.MuiInputBase-sizeLarge': {
              '& .MuiInputBase-input.MuiAutocomplete-input': {
                paddingTop: theme.spacing(1.375),
                paddingBottom: theme.spacing(1.375),
              },
            },
          },
        },
      },
      defaultProps: {
        popupIcon: <ExpandMore sx={{ width: theme.spacing(3) }} />,
      },
    },
  };
};
