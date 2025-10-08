import { Table, TableBody, TableCell, TableContainer, TableRow, Typography, styled } from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { ReactNode } from 'react';

interface StyledTableContainerProps {
  children?: ReactNode;
}

const StyledTableContainer = styled(TableContainer)<StyledTableContainerProps>(() => ({
  width: '100%',
  '& .MuiTableBody-root': {
    width: '100%',
  },
  '& .MuiTableRow-root': {
    '&:hover': {
      backgroundColor: 'transparent',
    },
  },
  '& .MuiTableCell-root': {
    border: 'none',
  },
}));

export interface StatementOfPositionTotalsProps {
  netPosition?: string;
  assetsAmount?: string;
  liabilitiesAmount?: string;
}

export const StatementOfPositionTotals = ({
  netPosition,
  assetsAmount,
  liabilitiesAmount,
}: StatementOfPositionTotalsProps) => {
  return (
    <StyledTableContainer>
      <Table>
        <TableBody>
          <TableRow>
            <TableCell colSpan={4} align="right">
              <Typography align="right" variant="h2">
                Net Position: {netPosition || formatCurrency(0)}
              </Typography>
            </TableCell>
            <TableCell />
          </TableRow>
          <TableRow>
            <TableCell width={375}>
              <Typography variant="h4" sx={{ color: (theme) => theme.palette.text.secondary }}>
                Assets
              </Typography>
            </TableCell>
            <TableCell align="right">
              <Typography variant="h4" sx={{ whiteSpace: 'nowrap', color: (theme) => theme.palette.text.secondary }}>
                {assetsAmount || formatCurrency(0)}
              </Typography>
            </TableCell>
            <TableCell width={375}>
              <Typography variant="h4" sx={{ color: (theme) => theme.palette.text.secondary }}>
                Liabilities
              </Typography>
            </TableCell>
            <TableCell align="right">
              <Typography variant="h4" sx={{ whiteSpace: 'nowrap', color: (theme) => theme.palette.text.secondary }}>
                {liabilitiesAmount || formatCurrency(0)}
              </Typography>
            </TableCell>
            <TableCell width={55} />
          </TableRow>
        </TableBody>
      </Table>
    </StyledTableContainer>
  );
};
