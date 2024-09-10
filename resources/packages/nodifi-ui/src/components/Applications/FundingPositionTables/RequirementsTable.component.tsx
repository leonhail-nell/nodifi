import { StyledTableRow } from '@/components';
import { Table, TableBody, TableCell, TableContainer, TableHead } from '@mui/material';

interface RequirementsTableProps {
  loan: App.Data.Applications.LoanData;
}

export const RequirementsTable = ({ loan }: RequirementsTableProps) => {
  return (
    <TableContainer>
      <Table>
        <TableHead>
          <StyledTableRow noCursor noHover>
            <TableCell>Requirements</TableCell>
            <TableCell />
          </StyledTableRow>
        </TableHead>
        <TableBody>
          <StyledTableRow noCursor noHover>
            <TableCell>Sale Type</TableCell>
            <TableCell align={'right'}>{loan.saleType}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Purchase Price</TableCell>
            <TableCell align={'right'}>{loan.purchasePrice.currency}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Deposit</TableCell>
            <TableCell align={'right'}>{loan.cashDeposit.currency}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Trade in Amount</TableCell>
            <TableCell align={'right'}>{loan.tradeInAmount.currency}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Payout Amount</TableCell>
            <TableCell align={'right'}>{loan.payoutAmount.currency}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Required Loan Amount</TableCell>
            <TableCell align={'right'}>{loan.requiredLoanAmount.currency}</TableCell>
          </StyledTableRow>
        </TableBody>
      </Table>
    </TableContainer>
  );
};
