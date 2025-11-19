import {
  Alert,
  Button,
  Checkbox,
  FormControlLabel,
  List,
  ListItem,
  ListItemProps,
  Stack,
  Typography,
  styled,
} from '@mui/material';
import { EnablementDirectIntegrationsEnumsDirectIntegrationStepStatus } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useGetCurrentDirectIntegration, useSubmitToLender, useValidatedParams } from '../../../../../hooks';
import { useNotifications } from '../../../.././../providers';
import { SubmissionStatus } from './SubmissionStatus.component';

interface SubmissionRequirementsProps {
  integrationsPath: string;
}

const StyledListItem = styled(ListItem)<ListItemProps>(() => ({
  display: 'list-item',
  listStyleType: 'disc',
  color: 'inherit',
  padding: 0,
}));

export const SubmissionRequirements = ({ integrationsPath }: SubmissionRequirementsProps) => {
  const { application } = useValidatedParams('application');
  const [acknowledgement, setAcknowledgement] = useState(false);
  const { data: directIntegrationData } = useGetCurrentDirectIntegration(application);
  const {
    mutate: submitToLender,
    isPending: isPendingSubmitToLender,
    isSuccess: isSuccessSubmitToLender,
    data: submitToLenderData,
  } = useSubmitToLender();
  const navigate = useNavigate();
  const { addNotification } = useNotifications();

  const handleSubmitApplication = useCallback(() => {
    submitToLender(
      {
        application,
      },
      {
        onError: () => {
          addNotification({
            description: 'Failed to submit application',
            severity: 'error',
          });
        },
      }
    );
  }, [addNotification, application, submitToLender]);

  const isValid = useMemo(
    () =>
      directIntegrationData?.validationStatus === EnablementDirectIntegrationsEnumsDirectIntegrationStepStatus.Valid &&
      directIntegrationData?.lenderSpecificDataStatus ===
        EnablementDirectIntegrationsEnumsDirectIntegrationStepStatus.Valid,
    [directIntegrationData?.validationStatus, directIntegrationData?.lenderSpecificDataStatus]
  );

  const buttonDisabled = useMemo(() => {
    if (isValid && directIntegrationData?.hasCredentials) {
      if (directIntegrationData?.hasSuccessfulSubmission) {
        return !acknowledgement;
      }
      return false;
    }
    return true;
  }, [directIntegrationData, isValid, acknowledgement]);

  return (
    <Stack spacing={2}>
      <Stack direction={{ xs: 'column', md: 'row' }} spacing={3}>
        <Stack spacing={2} maxWidth={230} width={'100%'}>
          <Typography variant="h3">Submission</Typography>
          <Typography color="text.secondary">Submit application to the lender</Typography>
        </Stack>
        {isPendingSubmitToLender || isSuccessSubmitToLender ? (
          <SubmissionStatus submissionId={submitToLenderData?.id} lenderName={directIntegrationData?.lenderName} />
        ) : (
          <Stack flexGrow={1} spacing={2}>
            {!isValid && (
              <Alert severity="warning">
                <Typography variant="body2">Application not valid for submission.</Typography>
                <Typography>
                  Please ensure the previous steps are complete prior to submitting to the lender:
                </Typography>
                <List sx={{ pl: 2, py: 0 }}>
                  {directIntegrationData?.validationStatus !==
                    EnablementDirectIntegrationsEnumsDirectIntegrationStepStatus.Valid && (
                    <StyledListItem>
                      <Typography color="inherit">Validation</Typography>
                    </StyledListItem>
                  )}
                  {directIntegrationData?.lenderSpecificDataStatus !==
                    EnablementDirectIntegrationsEnumsDirectIntegrationStepStatus.Valid && (
                    <StyledListItem>
                      <Typography color="inherit">Lender Specific Data</Typography>
                    </StyledListItem>
                  )}
                </List>
              </Alert>
            )}

            {!directIntegrationData?.hasCredentials && directIntegrationData?.canEditCredentials && (
              <Alert
                severity="info"
                action={
                  !!integrationsPath && (
                    <Button
                      variant="text"
                      color="inherit"
                      onClick={() => navigate(integrationsPath)}
                      sx={{ whiteSpace: 'nowrap' }}
                    >
                      Edit Credentials
                    </Button>
                  )
                }
              >
                <Typography>
                  There are no valid integration credentials for {directIntegrationData?.lenderSpecificForm}. Please
                  enter your credentials before submitting the application.
                </Typography>
              </Alert>
            )}

            {!directIntegrationData?.hasCredentials && !directIntegrationData?.canEditCredentials && (
              <Alert severity="info">
                <Typography>
                  The owner of this application has no valid integration credentials for{' '}
                  {directIntegrationData?.lenderSpecificForm}. They will need to enter their credentials before
                  submitting the application.
                </Typography>
              </Alert>
            )}

            {directIntegrationData?.hasSuccessfulSubmission && isValid && (
              <Alert severity="warning" sx={{ background: 'transparent' }}>
                <Typography variant="body2" color="warning">
                  Successful Submission
                </Typography>
                <Typography color="warning">
                  This application has already been successfully submitted to a lender, re-submitting could result in an
                  additional credit inquiry.
                </Typography>
                <FormControlLabel
                  control={<Checkbox checked={acknowledgement} onChange={(_, value) => setAcknowledgement(value)} />}
                  label="I acknowledge and understand the risks when re-submitting this application."
                />
              </Alert>
            )}

            {directIntegrationData?.hasCredentials && isValid && !directIntegrationData?.hasSuccessfulSubmission && (
              <Alert severity="info">
                <Typography variant="body2">Application ready for submission.</Typography>
              </Alert>
            )}
          </Stack>
        )}
      </Stack>

      {!isPendingSubmitToLender && !submitToLenderData && (
        <Stack direction={'row'} justifyContent={'end'}>
          <Button
            variant="contained"
            color="success"
            onClick={handleSubmitApplication}
            disabled={buttonDisabled}
            sx={{ color: 'common.white' }}
          >
            Submit Application
          </Button>
        </Stack>
      )}
    </Stack>
  );
};
