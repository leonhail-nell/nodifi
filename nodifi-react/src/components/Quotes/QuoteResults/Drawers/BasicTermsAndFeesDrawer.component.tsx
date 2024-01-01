import { BaseDrawer, BasicTermsAndFeesDrawerProps, KeyValue } from '@/components';
import { KeyOfLenderLogosFromSlug, LenderLogosFromSlug, Modal } from '@/constants';
import { useModal } from '@/hooks';
import { Box, Grid, Typography } from '@mui/material';
import currency from 'currency.js';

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
      <Grid container spacing={3} marginBottom={4}>
        <Grid item sm={3}>
          <KeyValue keyText={'Amount Financed'} valueText={`${currency(lender?.amountFinanced || '0').format()}`} />
        </Grid>
        <Grid item sm={3}>
          <KeyValue keyText={'Loan Term'} valueText={`${lender?.term} Months`} />
        </Grid>
        {lender?.paymentTerms && (
          <Grid item sm={3}>
            <KeyValue keyText={'Payment Terms'} valueText={lender?.paymentTerms} />
          </Grid>
        )}
        <Grid item sm={3}>
          <KeyValue keyText={'Balloon'} valueText={currency(lender?.balloon || '0').format()} />
        </Grid>
        <Grid item sm={3}>
          <KeyValue keyText={'Customer Rate'} valueText={`${lender?.customerRate}%`} />
        </Grid>
        <Grid item sm={3}>
          <KeyValue keyText={'Monthly Payment'} valueText={`${currency(lender?.repayments || '0').format()} /month`} />
        </Grid>
        <Grid item sm={3}>
          <KeyValue keyText={'Origination Fee'} valueText={`${currency(lender?.originationFee || '0').format()}`} />
        </Grid>
        <Grid item sm={3}>
          <KeyValue keyText={'Bank Setup Fees'} valueText={`${currency(lender?.bankSetupFee || '0').format()}`} />
        </Grid>
        <Grid item sm={3}>
          <KeyValue
            keyText={'Monthly Account Fee'}
            valueText={`${currency(lender?.monthlyAccountFee || '0').format()}`}
          />
        </Grid>
      </Grid>
      <Box>
        <Box marginBottom={1}>
          <Typography variant="h6">Advanced Information</Typography>
        </Box>
        <Grid container spacing={3}>
          <Grid item sm={3}>
            <KeyValue keyText={'Base Rate'} valueText={`${lender?.rate}%`} />
          </Grid>
          <Grid item sm={3}>
            <KeyValue keyText={'Brokerage'} valueText={`${currency(lender?.commission || '0').format()}`} />
          </Grid>
          <Grid item sm={3}>
            <KeyValue keyText={'Total Commission'} valueText={`${currency(lender?.totalCommission || '0').format()}`} />
          </Grid>
        </Grid>
      </Box>
    </BaseDrawer>
  );
};
