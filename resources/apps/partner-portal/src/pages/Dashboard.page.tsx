import DashboardOutlined from '@mui/icons-material/DashboardOutlined';
import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleWithIcon,
  ReferralOverview,
  ReferralsTable,
} from '@nodifi/ui';

const Dashboard = () => {
  return (
    <PageContainer size={'lg'} disableGutters={false} sx={{ paddingTop: 4 }}>
      <PageHeader>
        <PageTitleWithIcon title={'Dashboard'} icon={DashboardOutlined} />
      </PageHeader>

      <PageContent sx={{ display: 'flex', flexDirection: 'column', gap: 4 }}>
        <ReferralOverview referralHubs={[]} disableUserFilter disablePartnerFilter />

        <ReferralsTable referralHubs={[]} disablePartnerFilter disablePartnerColumn disableTypeColumn />
      </PageContent>
    </PageContainer>
  );
};

export default Dashboard;
