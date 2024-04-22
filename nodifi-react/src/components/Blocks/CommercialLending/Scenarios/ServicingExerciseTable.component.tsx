import { StyledTableRow } from '@/components';
import { Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';

interface ServicingExerciseTableProps {
  servicingExercises?: App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.ServicingExercise[];
}

export const ServicingExerciseTable = ({ servicingExercises }: ServicingExerciseTableProps) => {
  return (
    <TableContainer>
      <Table aria-label="collapsible table" id="securities-table">
        {servicingExercises?.map((exercise) => (
          <>
            {exercise.businessName && (
              <TableHead>
                <TableRow sx={{ cursor: 'auto' }}>
                  <TableCell>{exercise.businessName}&nbsp;</TableCell>
                  {exercise.years.map((year) => (
                    <TableCell align="right">
                      <Typography>{year}</Typography>
                    </TableCell>
                  ))}
                </TableRow>
              </TableHead>
            )}
            <TableBody>
              {exercise?.data.map((data) => {
                const totalsRowStyle = exercise.businessName ? 'body1' : 'body2';
                return (
                  <StyledTableRow>
                    <TableCell>
                      <Typography variant={totalsRowStyle}>{data.label}</Typography>
                    </TableCell>
                    {data.values.map((value) => (
                      <TableCell align="right">
                        <Typography variant={totalsRowStyle}>{value.data.currency}</Typography>
                      </TableCell>
                    ))}
                  </StyledTableRow>
                );
              })}
            </TableBody>
          </>
        ))}
      </Table>
    </TableContainer>
  );
};
