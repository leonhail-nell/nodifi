import { Table, TableBody, TableCell, TableContainer, TableHead, Typography } from '@mui/material';
import { EnumsApplicationsProductType, TypeOfEnumsApplicationsProductType } from '@nodifi/types';
import { booleanToYesNoString } from '@nodifi/utils';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

interface FeesAndInsuranceTableProps {
  fundingInsurance?: App.Enablement.Data.Responses.FundingInsuranceData;
  productType?: TypeOfEnumsApplicationsProductType | null;
}

export const FeesAndInsuranceTable = ({ fundingInsurance, productType }: FeesAndInsuranceTableProps) => {
  const showAllFees = productType !== EnumsApplicationsProductType.InvestmentCommercialProperty;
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
            <TableCell align={'right'}>{fundingInsurance?.establishmentFee.currency}</TableCell>
            <TableCell align={'right'}>{booleanToYesNoString(fundingInsurance?.establishmentFeeFinanced)}</TableCell>
            {showAllFees ? (
              <>
                <TableCell>Origination Fee</TableCell>
                <TableCell align={'right'}>{fundingInsurance?.originationFee.currency}</TableCell>
                <TableCell align={'right'}>{booleanToYesNoString(fundingInsurance?.originationFeeFinanced)}</TableCell>
              </>
            ) : (
              <>
                <TableCell>Lender Rebate</TableCell>
                <TableCell align={'right'}>{fundingInsurance?.lenderRebate.currency}</TableCell>
                <TableCell />
              </>
            )}
          </StyledTableRow>
          {showAllFees && (
            <StyledTableRow noCursor noHover>
              <TableCell>Risk Fee</TableCell>
              <TableCell align={'right'}>{fundingInsurance?.riskFee.currency}</TableCell>
              <TableCell align={'right'}>{booleanToYesNoString(fundingInsurance?.riskFeeFinanced)}</TableCell>
              <TableCell>Lender Rebate</TableCell>
              <TableCell align={'right'}>{fundingInsurance?.lenderRebate.currency}</TableCell>
              <TableCell />
            </StyledTableRow>
          )}
          {showAllFees && (
            <StyledTableRow noCursor noHover>
              <TableCell>PPSR Fee</TableCell>
              <TableCell align={'right'}>{fundingInsurance?.ppsrFee.currency}</TableCell>
              <TableCell align={'right'}>{booleanToYesNoString(fundingInsurance?.ppsrFeeFinanced)}</TableCell>
              <TableCell colSpan={3} />
            </StyledTableRow>
          )}
          <StyledTableRow noCursor noHover>
            <TableCell>Other Bank Fees</TableCell>
            <TableCell align={'right'}>{fundingInsurance?.otherBankFees.currency}</TableCell>
            <TableCell align={'right'}>{booleanToYesNoString(fundingInsurance?.otherBankFeesFinanced)}</TableCell>
            <TableCell>
              <Typography variant={'body2'}>Total Financed Fees</Typography>
            </TableCell>
            <TableCell align={'right'}>
              <Typography variant={'body2'}>{fundingInsurance?.totalFinancedFees?.currency}</Typography>
            </TableCell>
            <TableCell />
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>
              <Typography variant={'body2'}>Total Bank Fees</Typography>
            </TableCell>
            <TableCell align={'right'}>
              <Typography variant={'body2'}>{fundingInsurance?.totalBankFees?.currency}</Typography>
            </TableCell>
            <TableCell />
            <TableCell>
              <Typography variant={'body2'}>Total Upfront Fees</Typography>
            </TableCell>
            <TableCell align={'right'}>
              <Typography variant={'body2'}>{fundingInsurance?.totalUpfrontFees?.currency}</Typography>
            </TableCell>
            <TableCell />
          </StyledTableRow>
        </TableBody>
      </Table>
    </TableContainer>
  );
};
