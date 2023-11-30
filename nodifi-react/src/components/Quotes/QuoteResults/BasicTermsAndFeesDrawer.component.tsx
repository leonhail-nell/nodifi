import { BasicTermsAndFeesDrawerProps, KeyValue } from '@/components';
import { KeyOfLenderLogosFromSlug, LenderLogosFromSlug } from '@/constants';
import { Close } from '@mui/icons-material';
import { Box, Button, Drawer, Grid, IconButton, Stack, Typography } from '@mui/material';
import currency from 'currency.js';
import { isFunction } from 'lodash';
import { useCallback } from 'react';

export const BasicTermsAndFeesDrawer = ({ open, setOpenState, onCancel, lender }: BasicTermsAndFeesDrawerProps) => {
  const handleCancel = useCallback(() => {
    if (isFunction(onCancel)) {
      onCancel();
    }
    setOpenState(false);
  }, [setOpenState, onCancel]);

  return (
    <Drawer
      open={open}
      anchor={'right'}
      aria-labelledby="alert-dialog-title"
      aria-describedby="alert-dialog-description"
      ModalProps={{ onClose: () => setOpenState(false) }}
    >
      <Box padding={3} display={'flex'} flexDirection={'column'} height={'100%'}>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} marginBottom={3}>
          <Typography variant={'h3'}>Basic Terms and Fees</Typography>
          <IconButton onClick={() => setOpenState(false)}>
            <Close />
          </IconButton>
        </Stack>
        <Box sx={{ width: { xs: '100vw', md: '50vw' } }} flex={1}>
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
              <KeyValue
                keyText={'Monthly Payment'}
                valueText={`${currency(lender?.repayments || '0').format()} /month`}
              />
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
                <KeyValue
                  keyText={'Total Commission'}
                  valueText={`${currency(lender?.totalCommission || '0').format()}`}
                />
              </Grid>
            </Grid>
          </Box>
        </Box>
        <Stack direction={'row'} justifyContent={'space-between'}>
          <Button onClick={handleCancel} color={'secondary'}>
            Cancel
          </Button>
        </Stack>
      </Box>
    </Drawer>
  );
};
