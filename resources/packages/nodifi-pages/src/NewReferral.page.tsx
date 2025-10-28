import PostAddOutlined from '@mui/icons-material/PostAddOutlined';
import { marketplace as paths } from '@nodifi/paths/shared/marketplace.paths';
import { LayoutGrid, NavigationCard, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { Link } from 'react-router-dom';

const NewReferral = () => {
  return (
    <PageContainer size="sm">
      <PageHeader>
        <PageTitle title="New Referral" />
      </PageHeader>
      <PageContent spacing={4}>
        <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12 }}>
          <Link to={paths.marketplace.owned.createReferral.href()}>
            <NavigationCard
              id={'internalReferral'}
              icon={PostAddOutlined}
              type="vertical"
              title="Create Internal Referral for Partner"
              description="Manually create a referral for one of your Asset Finance Exchange partners."
              sx={{ height: '100%' }}
            />
          </Link>
        </LayoutGrid>
      </PageContent>
    </PageContainer>
  );
};

export default NewReferral;
