import {
  BrokerHubLenderResourcesPageContent,
  NavigationBack,
  NodifiIntegrations,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useEmbed,
} from '@nodifi/ui';
import { useNavigate } from 'react-router-dom';

const LenderResources = () => {
  const { isContext } = useEmbed();
  const navigate = useNavigate();

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        {!isContext(NodifiIntegrations.salesforce) ? (
          <NavigationBack label="Broker Hub" buttonProps={{ onClick: () => navigate(`/broker-hub`) }} />
        ) : null}
        <PageTitle title="Lender Resources" />
      </PageHeader>
      <PageContent>
        <BrokerHubLenderResourcesPageContent />
      </PageContent>
    </PageContainer>
  );
};

export default LenderResources;
