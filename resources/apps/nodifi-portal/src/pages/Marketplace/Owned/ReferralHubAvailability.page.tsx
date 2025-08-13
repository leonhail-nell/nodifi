import { Stack, Typography } from '@mui/material';
import { PageContainer, PageContent, PageHeader, PageTitle, ReferralHubAvailabilitySelector } from '@nodifi/ui';

const ReferralHubAvailability = () => {
  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Referral Hub Availability" />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <Typography>
            Manage the availability of your group for receiving referrals through MyCRM. Only when your hub is open will
            you be able to receive referrals from your referral partners.
          </Typography>

          <ReferralHubAvailabilitySelector />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default ReferralHubAvailability;
