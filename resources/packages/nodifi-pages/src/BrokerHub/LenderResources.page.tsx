import { CrmLoaderData } from '@nodifi/loaders';
import { brokerHub as paths } from '@nodifi/paths/shared/brokerHub.paths';
import {
  BrokerHubLenderResourcesPageContent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useRouteLoaderData,
} from '@nodifi/ui';
import { useNavigate } from 'react-router';

const LenderResources = () => {
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.brokerHub.lenderResources.path);
  const navigate = useNavigate();

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            !isNodifiCRM && <NavigationBack label="Broker Hub" onClick={() => navigate(paths.brokerHub.href())} />
          }
          title="Lender Resources"
        />
      </PageHeader>
      <PageContent>
        <BrokerHubLenderResourcesPageContent />
      </PageContent>
    </PageContainer>
  );
};

export default LenderResources;
