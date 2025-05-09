import { Stack, Typography } from '@mui/material';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export interface LendingRequirementsProps {
  referral: App.PartnerPortal.Referrals.Data.Responses.ReferralData;
}

export const LendingRequirements = ({ referral }: LendingRequirementsProps) => {
  const { proposedLoanAmount, isForBusiness, security, notes } = referral;

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Lending Requirements</Typography>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
        <KeyValue keyText={'Preferred Loan Amount'} valueText={proposedLoanAmount?.currency} />
        <KeyValue keyText={'Is This For Business Use?'} valueText={isForBusiness ? 'Yes' : 'No'} />
        <KeyValue keyText={'Is there a security backing the finance?'} valueText={security} />
      </LayoutGrid>

      <Stack>
        <Typography variant={'h6'}>Submission Notes</Typography>
        <Typography whiteSpace={'pre-line'}>{notes}</Typography>
      </Stack>
    </Stack>
  );
};
