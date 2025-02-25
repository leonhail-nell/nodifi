import { Components, Theme } from '@mui/material/styles';

declare module '@mui/material/TextField' {
  interface TextFieldPropsSizeOverrides {
    large: true;
  }
}

export const OutlinedInput = (theme: Theme): Pick<Components, 'MuiOutlinedInput'> => {
  return {
    MuiOutlinedInput: {
      styleOverrides: {
        root: {
          '& .Mui-disabled': {
            background: theme.palette.grey[200],
          },
          '& .MuiInputBase-input': {
            paddingTop: theme.spacing(1.243),
            paddingBottom: theme.spacing(1.243),
          },
          '& textarea': {
            paddingTop: '0px !important',
            paddingBottom: '0px !important',
          },
          '& fieldset': {
            borderColor: theme.palette.grey[300],
          },
          '& .MuiInputBase-sizeSmall .MuiInputBase-input': {
            paddingTop: theme.spacing(0.868),
            paddingBottom: theme.spacing(0.868),
          },
          '& .MuiInputBase-sizeLarge .MuiInputBase-input': {
            paddingTop: theme.spacing(1.618),
            paddingBottom: theme.spacing(1.618),
          },
        },
      },
      defaultProps: {
        inputProps: {
          maxLength: 255,
        },
      },
    },
  };
};
