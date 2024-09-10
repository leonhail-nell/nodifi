import { StyledTableRow } from '@/components';
import { booleanToYesNoString } from '@/utils';
import { Table, TableBody, TableCell, TableContainer, TableHead, Typography } from '@mui/material';

interface FeesAndInsuranceTableProps {
  loan: App.Data.Applications.LoanData;
}

export const FeesAndInsuranceTable = ({ loan }: FeesAndInsuranceTableProps) => {
  return (
    <TableContainer>
      <Table>
        <TableHead>
          <StyledTableRow noCursor>
            <TableCell>Fees and Insurance</TableCell>
            <TableCell colSpan={5} />
          </StyledTableRow>
        </TableHead>
        <TableBody>
          <StyledTableRow noCursor noHover>
            <TableCell>
              <Typography variant={'body2'}>Bank Fees</Typography>
            </TableCell>
            <TableCell />
            <TableCell align={'right'}>
              <Typography variant={'body2'}>Financed</Typography>
            </TableCell>
            <TableCell>
              <Typography variant={'body2'}>Other Fees</Typography>
            </TableCell>
            <TableCell />
            <TableCell align={'right'}>
              <Typography variant={'body2'}>Financed</Typography>
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Establishment Fee</TableCell>
            <TableCell align={'right'}>{loan.totalBankFees.currency}</TableCell>
            <TableCell align={'right'}>{booleanToYesNoString(loan.bankFeesFinanced)}</TableCell>
            <TableCell>Origination Fee</TableCell>
            <TableCell align={'right'}>{loan.originationFee.currency}</TableCell>
            <TableCell align={'right'}>{booleanToYesNoString(loan.originationFeeFinanced)}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Risk Fee</TableCell>
            <TableCell align={'right'}>{loan.riskFee.currency}</TableCell>
            <TableCell align={'right'}>{booleanToYesNoString(loan.riskFeeFinanced)}</TableCell>
            <TableCell>Lender Rebate</TableCell>
            <TableCell align={'right'}>{loan.actualLenderRebate.currency}</TableCell>
            <TableCell />
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>PPSR Fee</TableCell>
            <TableCell align={'right'}>{loan.ppsrFee.currency}</TableCell>
            <TableCell align={'right'}>{booleanToYesNoString(loan.ppsrFeeFinanced)}</TableCell>
            <TableCell>
              <Typography variant={'body2'}>Total Financed Fees</Typography>
            </TableCell>
            <TableCell align={'right'}>{loan.actualTotalAmountFinanced.currency}</TableCell>
            <TableCell />
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Other Bank Fees</TableCell>
            <TableCell align={'right'}>{loan.actualOtherBankFees.currency}</TableCell>
            <TableCell align={'right'}>{booleanToYesNoString(loan.otherBankFeesFinanced)}</TableCell>
            <TableCell>
              <Typography variant={'body2'}>Total Upfront Fees</Typography>
            </TableCell>
            <TableCell align={'right'}>{loan.actualTotalAmountFinanced.currency}</TableCell>
            <TableCell />
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Total Bank Fees</TableCell>
            <TableCell align={'right'}>{loan.totalBankFees.currency}</TableCell>
            <TableCell />
            <TableCell>
              <Typography variant={'body2'}>Insurance</Typography>
            </TableCell>
            <TableCell colSpan={2} />
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell colSpan={3} />
            <TableCell>NAF Before Insurance</TableCell>
            <TableCell align={'right'}>{loan.actualAccountFee.currency}</TableCell>
            <TableCell />
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell colSpan={3} />
            <TableCell>Financed Insurance</TableCell>
            <TableCell align={'right'}>{loan.actualAccountFee.currency}</TableCell>
            <TableCell />
          </StyledTableRow>
        </TableBody>
      </Table>
    </TableContainer>
  );
};
