import { paths } from '@/routes';
import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const IncomeDetails = () => {
  const { applicationId } = useParams();

  if (!applicationId) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader marginBottom={4}>
        <NavigationBack to={paths.applications.application.href(applicationId)} />

        <PageTitle title={'Income Details'} />
      </PageHeader>

      <PageContent>income details</PageContent>
    </PageContainer>
  );
};

export default IncomeDetails;
