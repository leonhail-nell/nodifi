import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useGetSubmissionAcknowledgements } from '../../../../hooks';
import SubmissionAcknowledgements from '../../pages/Applications/SubmissionAcknowledgements.page';

export const SubmissionAcknowledgementsLoader = () => {
  const { application } = useParams();
  const { data, isLoading: isLoadingAcknowledgements, error, isError } = useGetSubmissionAcknowledgements(application);

  if (isLoadingAcknowledgements) {
    return <PageLoader isLoading={true} />;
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
