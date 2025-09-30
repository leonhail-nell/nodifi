import DashboardOutlined from '@mui/icons-material/DashboardOutlined';
import { Stack } from '@mui/material';
import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleWithIcon,
  ReferralOverview,
  ReferralsTable,
} from '../../../../components';
import { useGetReferralHubs } from '../../../../hooks';

export const DashboardIndex = () => {
  const { items: referralHubs } = useGetReferralHubs({ perPage: 10 });

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitleWithIcon title={'Dashboard'} icon={DashboardOutlined} />
      </PageHeader>
      <PageContent spacing={1}>
        <Stack spacing={3}>
          <ReferralOverview referralHubs={referralHubs} />
          <ReferralsTable referralHubs={referralHubs} />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
