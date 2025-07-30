import { useNavigate } from 'react-router-dom';
import {
  BrokerHubLenderResourcesPageContent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../components';
import { NodifiIntegrations } from '../../constants';
import { useEmbed } from '../../hooks';

export const BrokerHubLenderResourcesPage = () => {
  const navigate = useNavigate();
  const { isContext } = useEmbed();

  return (
    <PageContainer>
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
export default BrokerHubLenderResourcesPage;
