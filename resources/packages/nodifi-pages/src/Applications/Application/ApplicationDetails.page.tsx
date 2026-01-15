import {
  ApplicationDetailsContent,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  useApplicationDetails,
} from '@nodifi/ui';
import { useParams } from 'react-router';

const ApplicationDetails = () => {
  const { application } = useParams();
  const { data: applicationDetailsData, isFetching: isFetchingApplicationDetails } = useApplicationDetails(application);

  if (isFetchingApplicationDetails) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Application'} />
      </PageHeader>
      <PageContent sx={{ height: '100%', minHeight: 0, overflow: 'hidden' }}>
        <ApplicationDetailsContent applicationDetailsData={applicationDetailsData} />
      </PageContent>
    </PageContainer>
  );
};

export default ApplicationDetails;
