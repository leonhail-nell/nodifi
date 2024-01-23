import { Theme } from '@mui/material/styles';

export const TableRow = (theme: Theme) => {
  return {
    MuiTableRow: {
      styleOverrides: {
        root: {
          '&.MuiTableRow-head': {
            backgroundColor: theme.palette.grey[100],
          },
          '&:last-child td': {
            borderBottom: 0,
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
