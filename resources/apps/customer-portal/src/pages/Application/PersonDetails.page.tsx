import { paths } from '@/routes';
import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const PersonDetails = () => {
  const { applicationId } = useParams();

  if (!applicationId) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader marginBottom={4}>
        <NavigationBack to={paths.applications.application.href(applicationId)} />

        <PageTitle title={'Person Details'} />
      </PageHeader>

      <PageContent>person details</PageContent>
    </PageContainer>
  );
};

export default PersonDetails;
