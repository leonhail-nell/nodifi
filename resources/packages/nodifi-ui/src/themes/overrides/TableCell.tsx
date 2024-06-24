import { Theme } from '@mui/material/styles';

export const TableCell = (theme: Theme) => {
  return {
    MuiTableCell: {
      styleOverrides: {
        root: {
          '&.MuiTableCell-body': {
            fontWeight: theme.typography.body1.fontWeight,
            paddingTop: theme.spacing(1.5),
            paddingBottom: theme.spacing(1.5),
          },
          '&.MuiTableCell-head': {
            fontWeight: theme.typography.body2.fontWeight,
            backgroundColor: theme.palette.grey[100],
            color: theme.palette.text.primary,
            paddingTop: theme.spacing(1.5),
            paddingBottom: theme.spacing(1.5),
            lineHeight: 'inherit',
          },
          '&.MuiTableCell-footer': {
            fontSize: '14px',
            fontWeight: theme.typography.body2.fontWeight,
            backgroundColor: theme.palette.grey[100],
            color: theme.palette.text.primary,
            paddingTop: theme.spacing(1.5),
            paddingBottom: theme.spacing(1.5),
            lineHeight: 'inherit',
            borderTopColor: theme.palette.divider,
            borderTopStyle: 'solid',
          },
        },
      },
    },
  };
};
