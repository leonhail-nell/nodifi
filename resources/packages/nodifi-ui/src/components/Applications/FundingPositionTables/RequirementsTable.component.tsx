import { Table, TableBody, TableCell, TableContainer, TableHead, Typography } from '@mui/material';
import { EnumsApplicationsProductType, TypeOfEnumsApplicationsProductType } from '@nodifi/types';
import { useMemo } from 'react';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

interface RequirementsTableProps {
  fundingRequirements: App.Enablement.Data.Responses.FundingRequirementsData;
  productType?: TypeOfEnumsApplicationsProductType | null;
}

export const RequirementsTable = ({ fundingRequirements, productType }: RequirementsTableProps) => {
  const isCommercialProperty = useMemo(
    () => productType === EnumsApplicationsProductType.InvestmentCommercialProperty,
    [productType]
  );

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
            <TableCell align={'right'}>{fundingRequirements.saleType ?? '-'}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Purchase Price</TableCell>
            <TableCell align={'right'}>{fundingRequirements.purchasePrice.currency}</TableCell>
          </StyledTableRow>
          {isCommercialProperty && (
            <StyledTableRow noCursor noHover>
              <TableCell>GST</TableCell>
              <TableCell align={'right'}>{fundingRequirements.gst.currency}</TableCell>
            </StyledTableRow>
          )}
          {isCommercialProperty && (
            <StyledTableRow noCursor noHover>
              <TableCell>Stamp Duty</TableCell>
              <TableCell align={'right'}>{fundingRequirements.stampDuty.currency}</TableCell>
            </StyledTableRow>
          )}
          <StyledTableRow noCursor noHover>
            <TableCell>Deposit</TableCell>
            <TableCell align={'right'}>{fundingRequirements.deposit.currency}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Trade in Amount</TableCell>
            <TableCell align={'right'}>{fundingRequirements.tradeInAmount.currency}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Payout Amount</TableCell>
            <TableCell align={'right'}>{fundingRequirements.payoutAmount.currency}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Financed Policies</TableCell>
            <TableCell align={'right'}>{fundingRequirements.financedPolicies.currency}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>
              <Typography variant={'body2'}>Required Loan Amount</Typography>
            </TableCell>
            <TableCell align={'right'}>
              <Typography variant={'body2'}>{fundingRequirements.requiredLoanAmount.currency}</Typography>
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>Upfront Policies</TableCell>
            <TableCell align={'right'}>{fundingRequirements.upfrontPolicies.currency}</TableCell>
          </StyledTableRow>
        </TableBody>
      </Table>
    </TableContainer>
  );
};
