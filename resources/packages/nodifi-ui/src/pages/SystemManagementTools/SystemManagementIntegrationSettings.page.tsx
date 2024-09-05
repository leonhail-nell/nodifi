import { IntegrationTable, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { useNavigate } from 'react-router-dom';

export const SystemManagementIntegrationSettingsPage = () => {
  const navigate = useNavigate();

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <NavigationBack label="Back" buttonProps={{ onClick: () => navigate(-1) }} />
        <PageTitle title="Integration Settings" />
      </PageHeader>
      <PageContent>
        <IntegrationTable />
      </PageContent>
    </PageContainer>
  );
};
