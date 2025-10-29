import CheckCircleOutlined from '@mui/icons-material/CheckCircleOutlined';
import WarningAmber from '@mui/icons-material/WarningAmber';
import { Alert, Button, Stack, Typography } from '@mui/material';
import { useMemo } from 'react';
import { useNavigate } from 'react-router-dom';

interface DirectIntegrationsValidationMessageProps {
  lenderName: string;
  validationIssues: number;
  integrationsPath: string;
  hasCredentials: boolean;
}

export const DirectIntegrationsValidationMessage = ({
  lenderName,
  validationIssues,
  integrationsPath,
  hasCredentials,
}: DirectIntegrationsValidationMessageProps) => {
  const navigate = useNavigate();

  const validation = useMemo(
    () =>
      validationIssues
        ? {
            icon: WarningAmber,
            message: `${validationIssues} Validation ${validationIssues > 1 ? 'issues' : 'issue'} found.`,
          }
        : {
            icon: CheckCircleOutlined,
            message: `Application data is valid for submission.`,
          },
    [validationIssues]
  );
  return (
    <Stack spacing={2}>
      <Alert severity={validationIssues ? 'warning' : 'success'} icon={<validation.icon fontSize={'small'} />}>
        <Typography>{validation.message}</Typography>
      </Alert>
      {!hasCredentials && (
        <Alert
          severity="info"
          action={
            <Button
              variant="text"
              color="inherit"
              onClick={() => navigate(integrationsPath)}
              sx={{ whiteSpace: 'nowrap' }}
            >
              Edit Credentials
            </Button>
          }
        >
          <Typography>
            There are no valid integration credentials for {lenderName}. Please enter your credentials before submitting
            the application.
          </Typography>
        </Alert>
      )}
      <Typography>Please review any validation issues prior to submitting the application.</Typography>
    </Stack>
  );
};
