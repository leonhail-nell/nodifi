import { Theme } from '@mui/material/styles';

export const Tabs = (theme: Theme) => {
  return {
    MuiTabs: {
      styleOverrides: {
        root: {
          borderBottom: 'solid',
          borderBottomColor: theme.palette.divider,
          borderBottomWidth: 'thin',
        },
      },
    },
  };
};
