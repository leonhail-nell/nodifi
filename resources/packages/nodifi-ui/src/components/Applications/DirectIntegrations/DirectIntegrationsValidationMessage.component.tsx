import CheckOutlined from '@mui/icons-material/CheckOutlined';
import WarningAmber from '@mui/icons-material/WarningAmber';
import { Alert, Stack, Typography } from '@mui/material';
import { useMemo } from 'react';

export const DirectIntegrationsValidationMessage = ({ validationIssues }: { validationIssues: number }) => {
  const validation = useMemo(
    () =>
      !!validationIssues
        ? {
            icon: WarningAmber,
            message: `${validationIssues} Validation ${validationIssues > 1 ? 'issues' : 'issue'} found.`,
          }
        : {
            icon: CheckOutlined,
            message: `Application data is valid for submission.`,
          },
    [validationIssues]
  );
  return (
    <Stack spacing={2}>
      <Alert severity={!!validationIssues ? 'warning' : 'info'} icon={<validation.icon fontSize={'small'} />}>
        <Typography>{validation.message}</Typography>
      </Alert>
      <Typography>Please review any validation issues prior to submitting the application.</Typography>
    </Stack>
  );
};
