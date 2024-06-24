import { PageContainer, PageContent, PageHeader, PageTitle, ReferralHubsMarketplaceList } from '@/components';
import { Stack, Typography } from '@mui/material';

export const ReferralHubsMarketplace = () => {
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Referral Hubs" />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <Stack>
            <Typography variant={'body2'}>
              Manage the referral hubs your group has access to, each referral hub specialises in different referral
              types.
            </Typography>
            <Typography color={(theme) => theme.palette.text.secondary}>
              Sending referrals to these hubs are a great way to manage leads you do not have time for or do not do in
              house. When you refer one of your contacts to a hub you are retained as their marketing contact so these
              referral hubs can not send additional marketing to your client or refer them to other brokers.
            </Typography>
          </Stack>

          <ReferralHubsMarketplaceList />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
