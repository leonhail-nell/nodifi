import { Stack, Typography } from '@mui/material';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export const RealEstateInformation = ({ security }: { security: App.Enablement.Data.Responses.SecurityIndexData }) => {
  return (
    <Stack direction="row" justifyContent="right" width="100%" sx={{ px: 8 }}>
      <LayoutGrid width={'50%'} maxWidth={500} breakPoints={{ xs: 12, sm: 6 }}>
        <Typography variant="body1" color="text.secondary">
          Purchase Price
        </Typography>
        <Typography textAlign={'right'}>{security.purchasePrice?.currency}</Typography>
        <Typography variant="body1" color="text.secondary">
          GST
        </Typography>
        <Typography textAlign={'right'}>{security.gstOnProperty?.currency}</Typography>
        <Typography variant="body1" color="text.secondary">
          Stamp Duty
        </Typography>
        <Typography textAlign={'right'}>{security.stampDuty?.currency}</Typography>
        <Typography variant="body1" color="text.secondary">
          Cash Deposit
        </Typography>
        <Typography textAlign={'right'}>{security.cashDeposit?.currency}</Typography>
        <Typography variant="body2" color="text.secondary">
          Amount Required
        </Typography>
        <Typography textAlign={'right'} variant="body2">
          {security.loanAmount?.currency}
        </Typography>
      </LayoutGrid>
    </Stack>
  );
};
