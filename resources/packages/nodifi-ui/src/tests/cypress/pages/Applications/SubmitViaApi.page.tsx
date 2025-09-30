import { CircularProgress, Stack, Typography } from '@mui/material';
import { getAccessToken } from '@nodifi/auth';
import { ReactElement, useCallback, useEffect, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { NavigationBack, PageLoader } from '../../../../components';
import { LendersWithoutFlow } from '../../../../constants';
import {
  useApplication,
  useCurrentUser,
  useGetLenderFlow,
  useGetLoanSpecificDetails,
  useSubmitToLender,
} from '../../../../hooks';

export const SubmitViaApi = (): ReactElement => {
  const { application } = useParams();
  const [loading, setLoading] = useState(false);
  const [authToken, setAuthToken] = useState<string | null>();
  const { data: currentUser, isLoading: isLoadingCurrentUser } = useCurrentUser();
  const { data: applicationData, isLoading: isLoadingApplication } = useApplication(application);
  const { data: lenderFlow, isLoading: isLoadingLenderFlow } = useGetLenderFlow(application);
  const { data: loanDetails } = useGetLoanSpecificDetails(application, { useErrorBoundary: true });
  const { mutate: submitToLender } = useSubmitToLender();
  const navigate = useNavigate();

  const submitToLenderSource = useMemo(() => {
    const query = new URLSearchParams();
    query.set('access_token', authToken ?? '');
    query.set('embed', 'nodifi');

    const userGroup = currentUser?.user.defaultGroup?.slug ?? 'nodifi';
    const baseUrl = `${currentUser?.tenant.nodifiCloudUrl ?? ''}/${userGroup}/flows/${lenderFlow?.flow}/first/${applicationData?.guid}`;

    return `${baseUrl}?${query.toString()}`;
  }, [authToken, currentUser?.user, currentUser?.tenant, applicationData?.guid, lenderFlow?.flow]);

  const shouldRedirectToLenderFlow = useMemo(() => {
    return !LendersWithoutFlow.includes(applicationData?.loan?.lender?.slug ?? '');
  }, [applicationData?.loan?.lender?.slug]);

  const handleMessage = useCallback(
    (e: MessageEvent) => {
      if (e.data.type === 'FLEXAPP_ON_LENDER_SUBMIT') {
        setLoading(true);
      }

      if (e.data.type === 'FLEXAPP_LENDER_SUBMIT' && e.data?.id) {
        navigate(`./${e.data.id}`);
      }
    },
    [navigate, setLoading]
  );

  useEffect(() => {
    if (shouldRedirectToLenderFlow) {
      getAccessToken().then(setAuthToken);
    } else {
      setLoading(true);
      submitToLender(
        {
          application,
        },
        {
          onSuccess: (data) => {
            navigate(`/v2/applications/${application}/submit-via-api/${data?.id}`);
          },
          onError: () => {
            navigate(`/v2/applications/${application}/api-submissions`);
          },
        }
      );
    }
  }, [setAuthToken, submitToLender, application, navigate, shouldRedirectToLenderFlow]);

  useEffect(() => {
    window.addEventListener('message', handleMessage);

    return () => {
      window.removeEventListener('message', handleMessage);
    };
  }, [handleMessage]);

  if (
    (!authToken || isLoadingCurrentUser || isLoadingApplication || isLoadingLenderFlow) &&
    shouldRedirectToLenderFlow
  ) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack sx={{ height: '100%' }}>
      <Stack p={2}>
        <NavigationBack
          label="Application Summary"
          buttonProps={{ onClick: () => navigate(`/v2/applications/${application}/loan-details`) }}
        />
      </Stack>
      {loading && (
        <Stack spacing={2} justifyContent="center" alignItems="center" flexGrow={1} alignSelf="center">
          <CircularProgress sx={{ mb: 3 }} />
          <Typography variant="body2">
            Submitting Application to {loanDetails?.lenderDetailsData?.lender?.name ?? 'Lender'}
          </Typography>
          <Typography variant="small">
            Feel free to leave this page while this submission is processed in the background.
          </Typography>
        </Stack>
      )}
      <iframe
        width={'100%'}
        height={'100%'}
        src={submitToLenderSource}
        title={'LMG Asset Finance Submit via API'}
        style={{ display: loading ? 'none' : 'block' }}
      />
    </Stack>
  );
};
export default SubmitViaApi;
