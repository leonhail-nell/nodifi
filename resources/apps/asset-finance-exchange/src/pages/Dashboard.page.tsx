import DashboardOutlined from '@mui/icons-material/DashboardOutlined';
import { Stack } from '@mui/material';
import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleWithIcon,
  ReferralOverview,
  ReferralsTable,
  useGetReferralHubs,
} from '@nodifi/ui';

const DashboardPage = () => {
  const { items: referralHubs } = useGetReferralHubs({ perPage: 10 });

  return (
    <PageContainer size={'lg'} disableGutters={false} sx={{ pt: '3vh' }}>
      <PageHeader>
        <PageTitleWithIcon title={'Dashboard'} icon={DashboardOutlined} />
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
