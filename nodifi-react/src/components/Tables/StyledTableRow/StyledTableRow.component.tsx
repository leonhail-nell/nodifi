import { TableRow, styled } from '@mui/material';

type StyledTableRowProps = { noCursor?: boolean; noHover?: boolean; borderBottom?: boolean };

export const StyledTableRow = styled(TableRow, {
  shouldForwardProp: (prop) => prop !== 'noCursor' && prop !== 'noHover' && prop !== 'borderBottom',
})<StyledTableRowProps>(({ noCursor, noHover, borderBottom }) => ({
  cursor: noCursor ? 'auto' : 'pointer',
  ...(noHover && {
    '&:hover': {
      background: 'none',
    },
  }),
  ...(!borderBottom && {
    '&:last-child': {
      '& .MuiTableCell-root': {
        borderBottom: 'none',
      },
    },
  }),
}));
