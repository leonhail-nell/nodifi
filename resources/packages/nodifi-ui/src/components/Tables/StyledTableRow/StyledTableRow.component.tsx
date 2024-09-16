import { TableRow, styled } from '@mui/material';

type StyledTableRowProps = { noCursor?: boolean; noHover?: boolean; noBorderBottom?: boolean };

export const StyledTableRow = styled(TableRow, {
  shouldForwardProp: (prop) => prop !== 'noCursor' && prop !== 'noHover' && prop !== 'noBorderBottom',
})<StyledTableRowProps>(({ noCursor, noHover, noBorderBottom = false }) => ({
  cursor: noCursor ? 'auto' : 'pointer',
  ...(noHover && {
    '&:hover': {
      background: 'none',
    },
  }),
  ...(noBorderBottom && {
    '& .MuiTableCell-root': {
      borderBottom: 'none',
    },
  }),
}));
