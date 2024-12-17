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
        <NavigationBack label={'Back'} buttonProps={{ onClick: () => navigate(-1) }} />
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
