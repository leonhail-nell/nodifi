import { Table, TableBody, TableCell, TableContainer, Typography } from '@mui/material';
import { memo } from 'react';
import { SelectedApplicationQuote } from '../../types';
import { StyledTableRow } from '../Tables/StyledTableRow.component';

const QuoteDetailsRow = memo(
  ({ fieldName, value, noBorderBottom = false }: { fieldName: string; value: string; noBorderBottom?: boolean }) => {
    return (
      <StyledTableRow noHover noCursor noBorderBottom={noBorderBottom}>
        <TableCell>
          <Typography variant={'body2'}>{fieldName}</Typography>
        </TableCell>
        <TableCell>{value}</TableCell>
      </StyledTableRow>
    );
  }
);

export const ApplicationQuoteDetails = ({ quoteDetails }: { quoteDetails: SelectedApplicationQuote }) => {
  const {
    amountFinanced,
    balloon,
    term,
    rate,
    customerRate,
    commission,
    bankSetupFee,
    originationFee,
    monthlyPayment,
    monthlyAccountFee,
    totalCommission,
    ppsrFee,
    riskFee,
    paymentTerms,
  } = quoteDetails;

  return (
    <TableContainer>
      <Table>
        <TableBody>
          <QuoteDetailsRow fieldName={'Repayments (inc AKF)'} value={monthlyPayment} />
          <QuoteDetailsRow fieldName={'Total Amount Financed'} value={amountFinanced} />
          <QuoteDetailsRow fieldName={'Loan Term'} value={`${term} Months`} />
          <QuoteDetailsRow fieldName={'Balloon'} value={balloon} />
          <QuoteDetailsRow fieldName={'Customer Rate'} value={`${customerRate}%`} />
          <QuoteDetailsRow fieldName={'Base Rate'} value={`${rate}%`} />
          <QuoteDetailsRow fieldName={'Brokerage Inc GST'} value={commission} />
          {paymentTerms && <QuoteDetailsRow fieldName={'Payment Terms'} value={paymentTerms} />}
          <QuoteDetailsRow fieldName={'Monthly Account Keeping (AKF)'} value={monthlyAccountFee} />
          <QuoteDetailsRow fieldName={'Monthly Payment (inc AKF)'} value={monthlyPayment} />
          <QuoteDetailsRow fieldName={'Origination Fee'} value={originationFee} />
          <QuoteDetailsRow fieldName={'Establishment Fee'} value={bankSetupFee} />
          <QuoteDetailsRow fieldName={'Risk Fee'} value={riskFee} />
          <QuoteDetailsRow fieldName={'PPSR Fee'} value={ppsrFee} noBorderBottom />
          <QuoteDetailsRow fieldName={'Total Commission'} value={totalCommission} />
        </TableBody>
      </Table>
    </TableContainer>
  );
};
