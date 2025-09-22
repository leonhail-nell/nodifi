import { CrmLoaderData } from '@/routes/loaders/crmLoader';
import { paths } from '@/routes/paths';
import {
  BrokerHubLenderResourcesPageContent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useRouteLoaderData,
} from '@nodifi/ui';
import { useNavigate } from 'react-router-dom';

const LenderResources = () => {
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.brokerHub.lenderResources.path);
  const navigate = useNavigate();

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        {!isNodifiCRM && (
          <NavigationBack label="Broker Hub" buttonProps={{ onClick: () => navigate(paths.brokerHub.href()) }} />
        )}
        <PageTitle title="Lender Resources" />
      </PageHeader>
      <PageContent>
        <BrokerHubLenderResourcesPageContent />
      </PageContent>
    </PageContainer>
  );
};

export default LenderResources;
