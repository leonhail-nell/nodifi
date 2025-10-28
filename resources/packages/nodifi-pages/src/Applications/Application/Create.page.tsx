import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { CreateApplicationForm, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const CreateApplication = () => {
  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to={paths.applications.href()} />
        <PageTitle title={'New Application'} />
      </PageHeader>

      <PageContent>
        <CreateApplicationForm />
      </PageContent>
    </PageContainer>
  );
};

export default CreateApplication;
