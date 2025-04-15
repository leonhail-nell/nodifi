import { Stack, Typography } from '@mui/material';
import { ServicingExerciseTable } from './ServicingExerciseTable.component';

interface DebtServicingExerciseTableProps {
  availableServicing?: App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.ServicingExercise[];
  commitments?: App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.ServicingExercise[];
  surplusOrDeficit?: App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.ServicingExercise;
}

export const DebtServicingExerciseTable = ({
  availableServicing,
  commitments,
  surplusOrDeficit,
}: DebtServicingExerciseTableProps) => {
  return (
    <Stack spacing={2}>
      <Typography variant="h4">Debt Servicing Exercise</Typography>

      <ServicingExerciseTable servicingExercises={availableServicing} />

      <Typography variant="h6">Less Commitments</Typography>

      <ServicingExerciseTable servicingExercises={commitments} surplusOrDeficit={surplusOrDeficit} />
    </Stack>
  );
};
