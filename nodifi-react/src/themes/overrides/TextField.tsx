import { Theme } from '@mui/material/styles';

declare module '@mui/material/TextField' {
  interface TextFieldPropsSizeOverrides {
    large: true;
  }
}

export const TextField = (theme: Theme) => {
  return {
    MuiTextField: {
      styleOverrides: {
        root: {
          '& .Mui-disabled': {
            background: theme.palette.grey[200],
          },
          '& .MuiInputAdornment-positionStart': {
            margin: theme.spacing(0),
          },
          '& .MuiInputAdornment-positionEnd': {
            margin: theme.spacing(0),
          },
          '& .MuiInputBase-root': {
            gap: theme.spacing(1.75),
          },
          '& .MuiInputBase-input': {
            paddingTop: theme.spacing(1),
            paddingBottom: theme.spacing(1),
          },
          '& .MuiInputBase-sizeSmall .MuiInputBase-input': {
            paddingTop: theme.spacing(0.625),
            paddingBottom: theme.spacing(0.625),
          },
          '& .MuiInputBase-sizeLarge .MuiInputBase-input': {
            paddingTop: theme.spacing(1.375),
            paddingBottom: theme.spacing(1.375),
          },
        },
      },
    },
  };
};
