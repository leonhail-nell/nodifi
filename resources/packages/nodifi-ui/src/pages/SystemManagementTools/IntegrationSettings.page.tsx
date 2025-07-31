import { EnumsCrm } from '@nodifi/types';
import { useNavigate } from 'react-router-dom';
import { IntegrationTable, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '../../components';
import { useCurrentUser } from '../../hooks';

export const IntegrationSettingsPage = () => {
  const navigate = useNavigate();
  const { data: currentUser } = useCurrentUser();

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <NavigationBack label={'Back'} buttonProps={{ onClick: () => navigate(-1) }} />
        <PageTitle
          title={
            currentUser?.user?.defaultGroup?.crm === EnumsCrm.MyCRM
              ? 'Lender Integration Settings'
              : 'Integration Settings'
          }
        />
      </PageHeader>
      <PageContent>
        <IntegrationTable />
      </PageContent>
    </PageContainer>
  );
};
export default IntegrationSettingsPage;
