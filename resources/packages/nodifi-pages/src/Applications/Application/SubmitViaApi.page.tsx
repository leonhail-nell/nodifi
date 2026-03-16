import { CircularProgress, Stack, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NavigationBack, useGetLoanSpecificDetails, useSubmitToLender } from '@nodifi/ui';
import { ReactElement, useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router';

const SubmitViaApi = (): ReactElement => {
  const { application } = useParams();
  const [loading, setLoading] = useState(false);
  const { data: loanDetails } = useGetLoanSpecificDetails(application, { throwOnError: true });
  const { mutate: submitToLender } = useSubmitToLender();
  const navigate = useNavigate();

  useEffect(() => {
    setLoading(true);
    submitToLender(
      {
        application,
      },
      {
        onSuccess: (data) => {
          navigate(`/applications/${application}/submit-via-api/${data?.id}`);
        },
        onError: () => {
          navigate(`/applications/${application}/api-submissions`);
        },
      }
    );
  }, [submitToLender, application, navigate]);

  return (
    <Stack sx={{ height: '100%' }}>
      <Stack p={2}>
        <NavigationBack label="Application Summary" to={paths.applications.application.loanDetails.href(application)} />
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
    </Stack>
  );
};

export default SubmitViaApi;
