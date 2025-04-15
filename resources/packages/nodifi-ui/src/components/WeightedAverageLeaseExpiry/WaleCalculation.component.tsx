import { Table, TableBody, TableCell, TableHead, Typography, styled } from '@mui/material';
import { ReactNode } from 'react';
import { CalculatorTableContainer } from '../common/CalculatorTableContainer.component';
import { StyledTableRow } from '../Tables/StyledTableRow.component';

export interface WaleCalculationProps {
  waleTotal?: App.Calculators.WALE.Data.WaleTotal;
}
export const StyledTableHead = styled(TableHead)({
  '&.MuiTableHead-root > .MuiTableRow-root': { backgroundColor: 'transparent' },
  '& .MuiTableCell-head': {
    backgroundColor: 'transparent',
    paddingLeft: 0,
  },
});

export const ResultTableHeader = ({ children }: { children: ReactNode }) => (
  <StyledTableHead>
    <StyledTableRow>
      <TableCell colSpan={2}>{children}</TableCell>
    </StyledTableRow>
  </StyledTableHead>
);

export const WaleCalculation = ({ waleTotal }: WaleCalculationProps) => {
  return (
    <>
      <Typography variant={'h3'}>Results</Typography>

      <CalculatorTableContainer sx={{ width: '50%' }}>
        <Table>
          <ResultTableHeader>
            <Typography variant={'h6'}>Weight Average Lease Expiry</Typography>
          </ResultTableHeader>
          <TableBody>
            <StyledTableRow>
              <TableCell>By Rent</TableCell>
              <TableCell align={'right'}>{waleTotal?.totalYearsByIncome ?? 0} years</TableCell>
            </StyledTableRow>
            <StyledTableRow>
              <TableCell>By Area</TableCell>
              <TableCell align={'right'}>{waleTotal?.totalYearsByArea ?? 0} years</TableCell>
            </StyledTableRow>
          </TableBody>
        </Table>
      </CalculatorTableContainer>
    </>
  );
};
