import { paths } from '@/routes';
import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const AssetsAndLiabilitiesDetails = () => {
  const { applicationId } = useParams();

  if (!applicationId) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader marginBottom={4}>
        <NavigationBack to={paths.applications.application.href(applicationId)} />

        <PageTitle title={'Assets & Liabilities'} />
      </PageHeader>

      <PageContent>assets & liabilities household</PageContent>
    </PageContainer>
  );
};

export default AssetsAndLiabilitiesDetails;
