import { LayoutGrid, NavigationCard, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import PostAddOutlined from '@mui/icons-material/PostAddOutlined';
import SendOutlined from '@mui/icons-material/SendOutlined';
import { Link } from 'react-router-dom';

export const NewReferralPage = () => {
  return (
    <PageContainer size="sm">
      <PageHeader>
        <PageTitle title="New Referral" />
      </PageHeader>
      <PageContent spacing={4}>
        <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12 }}>
          <Link to={'../marketplace/owned/create-referral'}>
            <NavigationCard
              id={'internalReferral'}
              icon={PostAddOutlined}
              type="vertical"
              title="Create Internal Referral for Partner"
              description="Manually create a referral for one of your Asset Finance Exchange partners."
              sx={{ height: '100%' }}
            />
          </Link>
          <NavigationCard
            id={'lmgAssetFinanceReferral'}
            icon={SendOutlined}
            onClick={() => (window.location.href = '/tickflick')}
            type="vertical"
            title="Send Referral to LMG Asset Finance"
            description="Let LMG asset finance handle a referral."
            sx={{ height: '100%' }}
          />
        </LayoutGrid>
      </PageContent>
    </PageContainer>
  );
};
