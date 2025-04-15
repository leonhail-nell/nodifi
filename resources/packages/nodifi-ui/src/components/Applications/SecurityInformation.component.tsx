import { Stack, Typography } from '@mui/material';
import { memo } from 'react';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export const SecurityInformation = memo((props: { security: App.Enablement.Data.Responses.SecurityIndexData }) => {
  const { security } = props;

  return (
    <Stack direction="row" justifyContent="right" width="100%" sx={{ px: 8 }}>
      <LayoutGrid width={'50%'} maxWidth={500} breakPoints={{ xs: 12, sm: 6 }}>
        <Typography variant="body1" color="text.secondary">
          Purchase Price
        </Typography>
        <Typography textAlign={'right'}>{security.purchasePrice?.currency}</Typography>
        <Typography variant="body1" color="text.secondary">
          Cash Deposit
        </Typography>
        <Typography textAlign={'right'}>{security.cashDeposit?.currency}</Typography>
        <Typography variant="body1" color="text.secondary">
          Trade in Amount
        </Typography>
        <Typography textAlign={'right'}>{security.tradeInAmount?.currency}</Typography>
        <Typography variant="body1" color="text.secondary">
          Trade in Description
        </Typography>
        <Typography textAlign={'right'}>{security.tradeInDescription}</Typography>
        <Typography variant="body1" color="text.secondary">
          Payout Amount
        </Typography>
        <Typography textAlign={'right'}>{security.payoutAmount?.currency}</Typography>
        <Typography variant="body1" color="text.secondary">
          Payout To
        </Typography>
        <Typography textAlign={'right'}>{security.payoutTo}</Typography>
        <Typography variant="body2" color="text.secondary">
          Amount Required
        </Typography>
        <Typography textAlign={'right'} variant="body2">
          {security.loanAmount?.currency}
        </Typography>
      </LayoutGrid>
    </Stack>
  );
});
