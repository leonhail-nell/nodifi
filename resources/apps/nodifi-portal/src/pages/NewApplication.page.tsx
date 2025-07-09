import { paths } from '@/routes/paths';
import { CreateApplicationForm, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const NewApplicationPage = () => {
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

export default NewApplicationPage;
