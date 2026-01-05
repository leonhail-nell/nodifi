import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { CreateApplicationForm, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const CreateApplication = () => {
  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <PageHeader>
        <PageTitle startAdornment={<NavigationBack to={paths.applications.href()} />} title={'New Application'} />
      </PageHeader>

      <PageContent>
        <CreateApplicationForm />
      </PageContent>
    </PageContainer>
  );
};

export default CreateApplication;
