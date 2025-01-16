import ExpandMore from '@mui/icons-material/ExpandMore';
import { Theme } from '@mui/material/styles';

declare module '@mui/material/InputBase' {
  interface InputBasePropsSizeOverrides {
    large: true;
  }
}

export const Select = (theme: Theme) => {
  return {
    MuiSelect: {
      styleOverrides: {
        root: {
          fontWeight: theme.typography.fontWeightRegular,
          '& .Mui-disabled': {
            background: theme.palette.grey[200],
          },
          '& .MuiSelect-select.MuiInputBase-input': {
            paddingTop: theme.spacing(1.243),
            paddingBottom: theme.spacing(1.243),
          },
          '&.MuiInputBase-sizeSmall .MuiSelect-select.MuiInputBase-input': {
            paddingTop: theme.spacing(0.868),
            paddingBottom: theme.spacing(0.868),
          },
          '&.MuiInputBase-sizeLarge .MuiSelect-select.MuiInputBase-input': {
            paddingTop: theme.spacing(1.618),
            paddingBottom: theme.spacing(1.618),
          },
        },
      },
      defaultProps: {
        IconComponent: ExpandMore,
      },
    },
  };
};
