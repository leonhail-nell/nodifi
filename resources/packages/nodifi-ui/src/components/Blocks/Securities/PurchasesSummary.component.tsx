import { Stack, Typography } from '@mui/material';
import { KeyValue } from '../../common/KeyValue.component';

export const PurchasesSummary = ({ summary }: { summary: App.Enablement.Data.Responses.PurchasesSummaryData }) => {
  return (
    <Stack useFlexGap flexWrap={'wrap'} rowGap={2} columnGap={6} direction={'row'}>
      <Stack>
        <Typography variant={'body2'}>Assets</Typography>
        <Stack spacing={4} direction={'row'}>
          <KeyValue keyText={'Total'} valueText={summary.totalAssets.currency} />
          <KeyValue keyText={'Amount Financed'} valueText={summary.totalAssetsFinanced.currency} />
        </Stack>
      </Stack>
      {summary.showPolicies && (
        <Stack>
          <Typography variant={'body2'}>Policies</Typography>
          <Stack spacing={4} direction={'row'}>
            <KeyValue keyText={'Total'} valueText={summary.totalPolicies.currency} />
            <KeyValue keyText={'Amount Financed'} valueText={summary.totalPoliciesFinanced.currency} />
          </Stack>
        </Stack>
      )}
      <Stack>
        <Typography variant={'body2'}>Loan</Typography>
        <KeyValue keyText={'Required Amount'} valueText={summary.totalRequiredLoanAmount.currency} />
      </Stack>
    </Stack>
  );
};
