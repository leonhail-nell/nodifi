import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  SubmissionAcknowledgementContent,
  useGetSubmissionAcknowledgements,
} from '@nodifi/ui';
import { ReactElement } from 'react';
import { Navigate, useParams } from 'react-router';

const SubmissionAcknowledgements = (): ReactElement => {
  const { application } = useParams();
  const {
    data,
    isLoading: isLoadingAcknowledgements,
    error,
    isSuccess,
  } = useGetSubmissionAcknowledgements(application);

  if (isLoadingAcknowledgements) {
    return <PageLoader isLoading />;
  }

  if (isSuccess || (data?.acknowledgements && data.acknowledgements.length === 0)) {
    return <Navigate to={paths.applications.application.submitViaApi.href(application)} />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack
              label="Application Summary"
              to={paths.applications.application.loanDetails.href(application)}
            />
          }
          title={'Submit to Lender via API'}
        />
      </PageHeader>

      <PageContent>
        <SubmissionAcknowledgementContent
          submissionAcknowledgements={data?.acknowledgements}
          submissionErrors={error?.response?.data?.errors}
        />
      </PageContent>
    </PageContainer>
  );
};

export default SubmissionAcknowledgements;
