import { TableRow, styled } from '@mui/material';

export const StyledTableRow = styled(TableRow)(() => ({
  cursor: 'auto',
  '&:hover': {
    background: 'none',
  },
  '&:last-child': {
    '& .MuiTableCell-root': {
      borderBottom: 'none',
    },
  },
}));
