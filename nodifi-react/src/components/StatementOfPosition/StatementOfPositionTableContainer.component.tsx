import { TableContainer, styled } from '@mui/material';

export const StatementOfPositionTableContainer = styled(TableContainer)(({ theme }) => ({
  width: '100%',
  marginBottom: theme.spacing(2),
  '& .MuiTableRow-root': {
    '&:last-child': {
      '& .MuiTableCell-root': {
        borderBottom: 'none',
      },
    },
    '&:hover': {
      backgroundColor: 'transparent',
    },
  },
}));
