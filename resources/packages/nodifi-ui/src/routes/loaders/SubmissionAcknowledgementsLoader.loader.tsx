import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../components';
import { useGetSubmissionAcknowledgements } from '../../hooks';
import { SubmissionAcknowledgements } from '../../pages';

export const SubmissionAcknowledgementsLoader = () => {
  const { application } = useParams();
  const { data, isLoading, error, isError } = useGetSubmissionAcknowledgements(application);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  if (isError || (data?.acknowledgements && data.acknowledgements.length > 0)) {
    return (
      <SubmissionAcknowledgements
        submissionAcknowledgements={data?.acknowledgements}
        submissionErrors={error?.response?.data?.errors}
      />
    );
  }

  return <Navigate to={`/v2/applications/${application}/submit-via-api`} />;
};
