import { Box, Grid, Typography } from '@mui/material';
import { memo } from 'react';

export const SecurityInformation = memo((props: { security: App.Data.Applications.PurchaseData }) => {
  const { security } = props;

  return (
    <Box display={'flex'} justifyContent="right" width="100%" sx={{ px: 8 }}>
      <Grid container width={'50%'} maxWidth={500}>
        <Grid item xs={12} sm={6}>
          <Typography variant="body1" color="text.secondary">
            Purchase Price
          </Typography>
        </Grid>
        <Grid item xs={12} sm={6} textAlign={'right'}>
          {security.purchasePrice?.currency}
        </Grid>
        <Grid item xs={12} sm={6}>
          <Typography variant="body1" color="text.secondary">
            Cash Deposit
          </Typography>
        </Grid>
        <Grid item xs={12} sm={6} textAlign={'right'}>
          {security.cashDeposit?.currency}
        </Grid>
        <Grid item xs={12} sm={6}>
          <Typography variant="body1" color="text.secondary">
            Trade in Amount
          </Typography>
        </Grid>
        <Grid item xs={12} sm={6} textAlign={'right'}>
          {security.tradeInAmount?.currency}
        </Grid>
        <Grid item xs={12} sm={6}>
          <Typography variant="body1" color="text.secondary">
            Trade in Description
          </Typography>
        </Grid>
        <Grid item xs={12} sm={6} textAlign={'right'}>
          {security.tradeInDescription}
        </Grid>
        <Grid item xs={12} sm={6}>
          <Typography variant="body1" color="text.secondary">
            Payout Amount
          </Typography>
        </Grid>
        <Grid item xs={12} sm={6} textAlign={'right'}>
          {security.payoutAmount?.currency}
        </Grid>
        <Grid item xs={12} sm={6}>
          <Typography variant="body1" color="text.secondary">
            Payout To
          </Typography>
        </Grid>
        <Grid item xs={12} sm={6} textAlign={'right'}>
          {security.payoutTo}
        </Grid>
        <Grid item xs={12} sm={6}>
          <Typography variant="body2" color="text.secondary">
            Amount Required
          </Typography>
        </Grid>
        <Grid item xs={12} sm={6} textAlign={'right'}>
          <Typography variant="body2">{security.requiredLoanAmount?.currency}</Typography>
        </Grid>
      </Grid>
    </Box>
  );
});
