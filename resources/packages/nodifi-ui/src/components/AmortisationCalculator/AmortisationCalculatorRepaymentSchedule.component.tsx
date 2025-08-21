import { Table, TableBody, TableCell, TableContainer, TableHead } from '@mui/material';
import { StyledTableRow } from '../Tables/StyledTableRow.component';

interface AmortisationCalculatorRepaymentScheduleProps {
  results?: App.Calculators.StructuredPayments.Data.Output;
}

export const AmortisationCalculatorRepaymentSchedule = ({ results }: AmortisationCalculatorRepaymentScheduleProps) => {
  return (
    <TableContainer>
      <Table>
        <TableHead>
          <StyledTableRow noCursor>
            <TableCell>#</TableCell>
            <TableCell sx={{ minWidth: 120 }}>Date</TableCell>
            <TableCell align={'right'}>Payment</TableCell>
            <TableCell align={'right'}>Principal</TableCell>
            <TableCell align={'right'}>Interest</TableCell>
            {results?.shouldDisplayRemainingPrincipal && (
              <TableCell align={'right'} sx={{ minWidth: 180 }}>
                Remaining Principal
              </TableCell>
            )}
            <TableCell align={'right'} sx={{ minWidth: 180 }}>
              Balance Inc Interest
            </TableCell>
          </StyledTableRow>
        </TableHead>
        <TableBody>
          {results?.schedule.map((row, index) => (
            <StyledTableRow noHover noCursor key={index}>
              <TableCell>{row.period}</TableCell>
              <TableCell>{row.date}</TableCell>
              <TableCell align={'right'}>{row.amount.currency}</TableCell>
              <TableCell align={'right'}>{row.principal.currency}</TableCell>
              <TableCell align={'right'}>{row.interest.currency}</TableCell>
              {results?.shouldDisplayRemainingPrincipal && (
                <TableCell align={'right'}>{row.remainingPrincipal.currency}</TableCell>
              )}
              <TableCell align={'right'}>{row.runningBalance.currency}</TableCell>
            </StyledTableRow>
          ))}
        </TableBody>
      </Table>
    </TableContainer>
  );
};
