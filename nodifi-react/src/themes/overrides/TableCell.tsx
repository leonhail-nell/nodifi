import { Theme } from '@mui/material/styles';

export const TableCell = (theme: Theme) => {
  return {
    MuiTableCell: {
      styleOverrides: {
        root: {
          '&.MuiTableCell-body': {
            fontWeight: theme.typography.body1.fontWeight,
          },
          '&.MuiTableCell-head': {
            fontWeight: theme.typography.body2.fontWeight,
            backgroundColor: theme.palette.grey[100],
          },
        },
      },
    },
  };
};
