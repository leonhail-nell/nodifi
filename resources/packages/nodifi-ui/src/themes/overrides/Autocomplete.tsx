import { ExpandMore } from '@mui/icons-material';
import { Autocomplete as MuiAutocomplete, Theme } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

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
        inputRoot: ({ ownerState }: { ownerState: ComponentPropsWithoutRef<typeof MuiAutocomplete> }) => ({
          ...(ownerState.multiple && {
            ['&.MuiInputBase-root']: {
              minHeight: theme.spacing(5),
              paddingTop: theme.spacing(0.625),
              paddingBottom: theme.spacing(0.625),
            },
            ['&.MuiInputBase-root.MuiInputBase-sizeSmall']: {
              minHeight: theme.spacing(4.25),
              paddingTop: theme.spacing(0.375),
              paddingBottom: theme.spacing(0.375),
            },
            ['&.MuiInputBase-root.MuiInputBase-sizeLarge']: {
              minHeight: theme.spacing(5.75),
              paddingTop: theme.spacing(1),
              paddingBottom: theme.spacing(1),
            },
          }),
        }),
      },
      defaultProps: {
        popupIcon: <ExpandMore sx={{ width: theme.spacing(3) }} />,
        autoHighlight: true,
        autoSelect: true,
        openOnFocus: true,
      },
    },
  };
};
