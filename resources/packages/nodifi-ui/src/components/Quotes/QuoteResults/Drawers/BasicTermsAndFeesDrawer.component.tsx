import { Stack, Table, TableBody, TableCell, TableContainer, Typography } from '@mui/material';
import { memo } from 'react';
import { Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { LenderLogo } from '../../../common/LenderLogo.component';
import { StyledTableRow } from '../../../Tables/StyledTableRow.component';
import { QuoteResultsTableData } from '../QuoteResultsTable.component';

interface BasicTermsAndFeesDrawerProps {
  lender?: QuoteResultsTableData & { paymentTerms?: string };
}

export const BasicTermsAndFeesDrawer = ({ lender }: BasicTermsAndFeesDrawerProps) => {
  const [, closeBasicTerms, basicTermsIsOpen] = useModal(Modal.QuoteResultsBasicTerms);

  const QuoteDetailsRow = memo(
    ({ fieldName, value, noBorderBottom = false }: { fieldName: string; value: string; noBorderBottom?: boolean }) => {
      return (
        <StyledTableRow noHover noCursor noBorderBottom={noBorderBottom}>
          <TableCell sx={{ paddingX: 3 }}>
            <Typography variant={'body2'}>{fieldName}</Typography>
          </TableCell>
          <TableCell>{value}</TableCell>
        </StyledTableRow>
      );
    }
  );

  return (
    <BaseDrawer
      title={'Lender Details'}
      open={basicTermsIsOpen}
      onClose={closeBasicTerms}
      disableContentPadding
      primaryAction={{
        text: 'Close',
        onClick: closeBasicTerms,
        buttonProps: {
          variant: 'light',
        },
      }}
      size={{ xs: '100%', md: '50%', lg: '35%', xl: '25%' }}
    >
      <Stack spacing={2}>
        {lender?.lender && (
          <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} paddingX={3.3}>
            <LenderLogo name={lender.lender} slug={lender.lender} />
          </Stack>
        )}

        <TableContainer>
          <Table>
            <TableBody>
              <QuoteDetailsRow fieldName={'Repayments (inc AKF)'} value={lender?.monthlyPayment ?? ''} />
              <QuoteDetailsRow fieldName={'Total Amount Financed'} value={lender?.amountFinanced ?? ''} />
              <QuoteDetailsRow fieldName={'Loan Term'} value={lender?.term ? `${lender.term} Months` : ''} />
              <QuoteDetailsRow fieldName={'Balloon'} value={lender?.balloon ?? ''} />
              <QuoteDetailsRow
                fieldName={'Customer Rate'}
                value={lender?.customerRate ? `${lender.customerRate}%` : ''}
              />
              <QuoteDetailsRow fieldName={'Base Rate'} value={lender?.rate ? `${lender.rate}%` : ''} />
              <QuoteDetailsRow fieldName={'Brokerage Inc GST'} value={lender?.commission ?? ''} />
              <QuoteDetailsRow fieldName={'Origination Fee'} value={lender?.originationFee ?? ''} />
              {lender?.paymentTerms && <QuoteDetailsRow fieldName={'Payment Terms'} value={lender.paymentTerms} />}
              <QuoteDetailsRow fieldName={'Monthly Account Keeping (AKF)'} value={lender?.monthlyAccountFee ?? ''} />
              <QuoteDetailsRow fieldName={'Establishment Fee'} value={lender?.bankSetupFee ?? ''} />
              <QuoteDetailsRow fieldName={'PPSR Fee'} value={lender?.ppsrFee ?? ''} />
              <QuoteDetailsRow fieldName={'Risk Fee'} value={lender?.riskFee ?? ''} />
              <QuoteDetailsRow fieldName={'Total Commission'} value={lender?.totalCommission ?? ''} noBorderBottom />
            </TableBody>
          </Table>
        </TableContainer>
      </Stack>
    </BaseDrawer>
  );
};
