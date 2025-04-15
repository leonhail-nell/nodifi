import { Box, Typography } from '@mui/material';
import currency from 'currency.js';
import { KeyOfLenderLogosFromSlug, LenderLogosFromSlug, Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { KeyValue } from '../../../common/KeyValue.component';
import { LayoutGrid } from '../../../common/LayoutGrid/LayoutGrid';
import { QuoteResultsTableData } from '../QuoteResultsTable.component';

interface BasicTermsAndFeesDrawerProps {
  lender?: QuoteResultsTableData & { paymentTerms?: string };
}

export const BasicTermsAndFeesDrawer = ({ lender }: BasicTermsAndFeesDrawerProps) => {
  const [, closeBasicTerms, basicTermsIsOpen] = useModal(Modal.QuoteResultsBasicTerms);

  return (
    <BaseDrawer
      title={'Basic Terms and Fees'}
      open={basicTermsIsOpen}
      onClose={closeBasicTerms}
      primaryAction={{
        text: 'Close',
        onClick: closeBasicTerms,
        buttonProps: {
          variant: 'light',
        },
      }}
    >
      <Box
        marginBottom={2}
        component="img"
        maxWidth={100}
        maxHeight={40}
        justifySelf={'center'}
        src={LenderLogosFromSlug[lender?.lender as KeyOfLenderLogosFromSlug]}
        alt={'alex-bank'}
        loading="lazy"
      />
      <LayoutGrid container spacing={3} marginBottom={4} breakPoints={{ sm: 3 }}>
        <KeyValue keyText={'Amount Financed'} valueText={`${currency(lender?.amountFinanced || '0').format()}`} />
        <KeyValue keyText={'Loan Term'} valueText={`${lender?.term} Months`} />
        {lender?.paymentTerms && <KeyValue keyText={'Payment Terms'} valueText={lender?.paymentTerms} />}
        <KeyValue keyText={'Balloon'} valueText={currency(lender?.balloon || '0').format()} />
        <KeyValue keyText={'Customer Rate'} valueText={`${lender?.customerRate}%`} />
        <KeyValue keyText={'Monthly Payment'} valueText={`${currency(lender?.repayments || '0').format()} /month`} />
        <KeyValue keyText={'Origination Fee'} valueText={`${currency(lender?.originationFee || '0').format()}`} />
        <KeyValue keyText={'Bank Setup Fees'} valueText={`${currency(lender?.bankSetupFee || '0').format()}`} />
        <KeyValue
          keyText={'Monthly Account Fee'}
          valueText={`${currency(lender?.monthlyAccountFee || '0').format()}`}
        />
      </LayoutGrid>
      <Box>
        <Box marginBottom={1}>
          <Typography variant="h6">Advanced Information</Typography>
        </Box>
        <LayoutGrid container spacing={3} breakPoints={{ sm: 3 }}>
          <KeyValue keyText={'Base Rate'} valueText={`${lender?.rate}%`} />
          <KeyValue keyText={'Total Commission'} valueText={`${currency(lender?.totalCommission || '0').format()}`} />
        </LayoutGrid>
      </Box>
    </BaseDrawer>
  );
};
