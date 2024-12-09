import { IntegrationTable, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { NodifiIntegrations } from '@/constants';
import { useEmbed } from '@/hooks';
import { useNavigate } from 'react-router-dom';

export const IntegrationSettingsPage = () => {
  const navigate = useNavigate();

  const { isContext } = useEmbed();

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <NavigationBack
          // Note: this needs to be removed once MyCRM point to top level tools page
          hide={isContext(NodifiIntegrations.mycrm)}
          label="Back"
          buttonProps={{ onClick: () => navigate(-1) }}
        />
        <PageTitle
          title={isContext(NodifiIntegrations.mycrm) ? 'Lender Integration Settings' : 'Integration Settings'}
        />
      </PageHeader>
      <PageContent>
        <IntegrationTable />
      </PageContent>
    </PageContainer>
  );
};
