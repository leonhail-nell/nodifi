import { Stack } from '@mui/material';
import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReferralOverview,
  ReferralsTable,
  useGetReferralHubs,
} from '@nodifi/ui';

const DashboardPage = () => {
  const { items: referralHubs } = useGetReferralHubs({ perPage: 10 });

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'AFX Referrals'} />
      </PageHeader>
      <PageContent>
        <Stack spacing={2}>
          <ReferralOverview referralHubs={referralHubs} />
          <ReferralsTable referralHubs={referralHubs} />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default DashboardPage;
