import { LayoutGrid, NavigationCard, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { PostAddOutlined, SendOutlined } from '@mui/icons-material';
import { Link } from 'react-router-dom';

export const NewReferralPage = () => {
  return (
    <PageContainer size="sm">
      <PageHeader>
        <PageTitle title="New Referral" />
      </PageHeader>
      <PageContent spacing={4}>
        <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12 }}>
          <NavigationCard
            id={'internalReferral'}
            icon={PostAddOutlined}
            onClick={() => (window.location.href = '/tickflick')}
            type="vertical"
            title="Create Internal Referral for Partner"
            description="Manually create a referral for one of your Asset Finance Exchange partners."
            sx={{ height: '100%' }}
          />
          <Link to={'/create-referral'}>
            <NavigationCard
              id={'lmgAssetFinanceReferral'}
              icon={SendOutlined}
              type="vertical"
              title="Send Referral to LMG Asset Finance"
              description="Let LMG asset finance handle a referral."
              sx={{ height: '100%' }}
            />
          </Link>
        </LayoutGrid>
      </PageContent>
    </PageContainer>
  );
};
