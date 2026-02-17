import PostAddOutlined from '@mui/icons-material/PostAddOutlined';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { marketplace as marketplacePaths } from '@nodifi/paths/shared/marketplace.paths';
import { LayoutGrid, NavigationCard, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { Link } from 'react-router';

const NewReferral = () => {
  return (
    <PageContainer size="sm">
      <PageHeader>
        <PageTitle title="New Referral" />
      </PageHeader>
      <PageContent spacing={4}>
        <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12 }}>
          <Link to={paths.newReferral.privateIntroducer.href()}>
            <NavigationCard
              id={'privateIntroducerReferral'}
              icon={PostAddOutlined}
              type="vertical"
              title="Create Referral for Private Introducer"
              description="Manually create a referral for one of your private Introducers."
              sx={{ height: '100%' }}
            />
          </Link>
          <Link to={marketplacePaths.marketplace.owned.createReferral.href()}>
            <NavigationCard
              id={'afxReferral'}
              icon={PostAddOutlined}
              type="vertical"
              title="Create Referral for AFX Partner"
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
