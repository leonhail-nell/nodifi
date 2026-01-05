import { systemManagement as paths } from '@nodifi/paths/shared/systemManagement.paths';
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

const IntegrationSettingsPage = () => {
  const { data: currentUser } = useCurrentUser();

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={'Back'} to={paths.systemManagement.href()} />}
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
