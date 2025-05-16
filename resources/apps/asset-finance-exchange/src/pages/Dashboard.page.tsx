import DashboardOutlined from '@mui/icons-material/DashboardOutlined';
import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleWithIcon,
  ReferralOverview,
  ReferralsTable,
  useGetReferralHubs,
} from '@nodifi/ui';

export const Dashboard = () => {
  const { items: referralHubs } = useGetReferralHubs({ perPage: 10 });

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitleWithIcon title={'Dashboard'} icon={DashboardOutlined} />
      </PageHeader>
      <PageContent>
        <ReferralOverview referralHubs={referralHubs} />
        <ReferralsTable referralHubs={referralHubs} />
      </PageContent>
    </PageContainer>
  );
};
