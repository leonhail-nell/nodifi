import { StyledTableRow } from '@/components';
import { booleanToYesNoString } from '@/utils';
import { Table, TableBody, TableCell, TableContainer, TableHead, Typography } from '@mui/material';

interface FeesAndInsuranceTableProps {
  fundingInsurance: App.Enablement.Data.Responses.FundingInsuranceData;
}

export const FeesAndInsuranceTable = ({ fundingInsurance }: FeesAndInsuranceTableProps) => {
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
            <TableCell align={'right'}>{fundingInsurance.establishmentFee.currency}</TableCell>
            <TableCell align={'right'}>{booleanToYesNoString(fundingInsurance.establishmentFeeFinanced)}</TableCell>
            <TableCell>Origination Fee</TableCell>
            <TableCell align={'right'}>{fundingInsurance.originationFee.currency}</TableCell>
            <TableCell align={'right'}>{booleanToYesNoString(fundingInsurance.originationFeeFinanced)}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Risk Fee</TableCell>
            <TableCell align={'right'}>{fundingInsurance.riskFee.currency}</TableCell>
            <TableCell align={'right'}>{booleanToYesNoString(fundingInsurance.riskFeeFinanced)}</TableCell>
            <TableCell>Lender Rebate</TableCell>
            <TableCell align={'right'}>{fundingInsurance.lenderRebate.currency}</TableCell>
            <TableCell />
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>PPSR Fee</TableCell>
            <TableCell align={'right'}>{fundingInsurance.ppsrFee.currency}</TableCell>
            <TableCell align={'right'}>{booleanToYesNoString(fundingInsurance.ppsrFeeFinanced)}</TableCell>
            <TableCell>
              <Typography variant={'body2'}>Total Financed Fees</Typography>
            </TableCell>
            <TableCell align={'right'}>{fundingInsurance.totalFinancedFees?.currency}</TableCell>
            <TableCell />
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Other Bank Fees</TableCell>
            <TableCell align={'right'}>{fundingInsurance.otherBankFees.currency}</TableCell>
            <TableCell align={'right'}>{booleanToYesNoString(fundingInsurance.otherBankFeesFinanced)}</TableCell>
            <TableCell>
              <Typography variant={'body2'}>Total Upfront Fees</Typography>
            </TableCell>
            <TableCell align={'right'}>{fundingInsurance.totalUpfrontFees?.currency}</TableCell>
            <TableCell />
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Total Bank Fees</TableCell>
            <TableCell align={'right'}>{fundingInsurance.totalBankFees?.currency}</TableCell>
            <TableCell />
            <TableCell>
              <Typography variant={'body2'}>Insurance</Typography>
            </TableCell>
            <TableCell colSpan={2} />
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell colSpan={3} />
            <TableCell>NAF Before Insurance</TableCell>
            <TableCell align={'right'}>{fundingInsurance.nafBeforeInsurance?.currency}</TableCell>
            <TableCell />
          </StyledTableRow>
          {/* Removed for MVP as per Product Discussion
          <StyledTableRow noCursor noHover>
            <TableCell colSpan={3} />
            <TableCell>Financed Insurance</TableCell>
            <TableCell align={'right'}></TableCell>
            <TableCell />
          </StyledTableRow> */}
        </TableBody>
      </Table>
    </TableContainer>
  );
};
