import { ApplicationDetailsContent, PageContainer, PageContent, PageLoader, useApplicationDetails } from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const ApplicationDetails = () => {
  const { application } = useParams();
  const { data: applicationDetailsData, isFetching: isFetchingApplicationDetails } = useApplicationDetails(application);

  if (isFetchingApplicationDetails) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageContent sx={{ height: '100%', minHeight: 0, overflow: 'hidden', mt: 4, pb: 0 }}>
        <ApplicationDetailsContent applicationDetailsData={applicationDetailsData} />
      </PageContent>
    </PageContainer>
  );
};

export default ApplicationDetails;
