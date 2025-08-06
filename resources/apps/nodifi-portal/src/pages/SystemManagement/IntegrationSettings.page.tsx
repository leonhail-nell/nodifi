import { EnumsCrm } from '@nodifi/types';
import {
  IntegrationTable,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useCurrentUser,
} from '@nodifi/ui';
import { useNavigate } from 'react-router-dom';

const IntegrationSettingsPage = () => {
  const navigate = useNavigate();
  const { data: currentUser } = useCurrentUser();

  return (
    <PageContainer size={'xl'} disableGutters={false}>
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
