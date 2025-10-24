import { Divider, Stack } from '@mui/material';
import { SubmissionSummary } from '../../SubmissionSummary.component';
import { SubmissionRequirements } from './SubmissionRequirements.component';

interface LenderSubmissionPageContentProps {
  integrationsPath: string;
}

export const LenderSubmissionPageContent = ({ integrationsPath }: LenderSubmissionPageContentProps) => {
  return (
    <Stack spacing={3}>
      <SubmissionSummary />
      <Divider />
      <SubmissionRequirements integrationsPath={integrationsPath} />
    </Stack>
  );
};
