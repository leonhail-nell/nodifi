import { Theme } from '@mui/material/styles';

export const TableRow = (theme: Theme) => {
  return {
    MuiTableRow: {
      styleOverrides: {
        root: {
          '&.MuiTableRow-head': {
            backgroundColor: theme.palette.grey[100],
          },
          '& > *': {
            borderBottom: 'unset',
          },
          cursor: 'pointer',
          '&:hover': {
            backgroundColor: theme.palette.grey[100],
          },
        },
      },
    },
  };
};
