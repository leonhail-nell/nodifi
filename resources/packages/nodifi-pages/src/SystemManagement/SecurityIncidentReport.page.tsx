import { systemManagement as paths } from '@nodifi/paths/shared/systemManagement.paths';
import { EnumsCrm } from '@nodifi/types';
import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle, useCurrentUser } from '@nodifi/ui';

const SecurityIncidentReport = () => {
  const { data: currentUser } = useCurrentUser();

  return (
    <PageContainer size="sm" disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack
              label={'Back'}
              to={paths.systemManagement.href()}
              hide={currentUser?.user?.defaultGroup?.crm === EnumsCrm.MyCRM}
            />
          }
        />
      </PageHeader>
      <PageContent alignItems={'center'}>
        <iframe
          src="https://forms.clickup.com/36826178/f/133v22-90922/8KO5CAYLZCG6F4GDL4"
          style={{
            width: '590px',
            height: '1500px',
            border: 'none',
            display: 'block',
          }}
        ></iframe>
      </PageContent>
    </PageContainer>
  );
};

export default SecurityIncidentReport;
