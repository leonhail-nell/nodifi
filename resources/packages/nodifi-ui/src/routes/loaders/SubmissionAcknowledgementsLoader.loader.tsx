import { useMemo, useState } from 'react';
import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../components';
import { LendersWithoutFlow } from '../../constants';
import { useApplication, useGetSubmissionAcknowledgements, useSubmitToLender } from '../../hooks';
import { SubmissionAcknowledgements } from '../../pages';
import { useNotifications } from '../../providers';

export const SubmissionAcknowledgementsLoader = () => {
  const { application } = useParams();
  const { data: applicationData, isLoading: isLoadingApplication } = useApplication(application);
  const { data, isLoading: isLoadingAcknowledgements, error, isError } = useGetSubmissionAcknowledgements(application);
  const { mutate: submitToLender, isLoading: isSubmittingToLender } = useSubmitToLender();
  const [isLenderSubmitComplete, setIsLenderSubmitComplete] = useState(false);
  const { addNotification } = useNotifications();

  const shouldNotRedirectToLenderFlow = useMemo(() => {
    return LendersWithoutFlow.includes(applicationData?.loan?.lender?.slug ?? '');
  }, [applicationData?.loan?.lender?.slug]);

  if (isLoadingAcknowledgements || isLoadingApplication || isSubmittingToLender) {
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

  if (shouldNotRedirectToLenderFlow) {
    if (isLenderSubmitComplete) {
      return <Navigate to={`/v2/applications/${application}/loan-details`} />;
    } else {
      submitToLender(
        {
          application,
        },
        {
          onSuccess: () => {
            addNotification({
              title: 'Details submitted to lender successfully!',
              severity: 'success',
            });
          },
          onError: () => {
            addNotification({
              title: 'Failed to submit details to lender.',
              severity: 'error',
            });
          },
          onSettled: () => {
            setIsLenderSubmitComplete(true);
          },
        }
      );
    }
  } else {
    return <Navigate to={`/v2/applications/${application}/submit-via-api`} />;
  }
};
