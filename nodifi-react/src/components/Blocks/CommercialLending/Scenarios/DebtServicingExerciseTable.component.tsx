import { ServicingExerciseTable, StyledTableRow } from '@/components';
import { Stack, Table, TableBody, TableCell, Typography } from '@mui/material';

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

      <ServicingExerciseTable servicingExercises={commitments} />

      <Table>
        <TableBody>
          {surplusOrDeficit?.data.map((data) => {
            return (
              <StyledTableRow>
                <TableCell>
                  <Typography variant={'body2'}>{data.label}</Typography>
                </TableCell>
                {data.values.map((value) => (
                  <TableCell align="right">
                    <Typography variant={'body2'}>{value.data.currency}</Typography>
                  </TableCell>
                ))}
              </StyledTableRow>
            );
          })}
        </TableBody>
      </Table>
    </Stack>
  );
};
