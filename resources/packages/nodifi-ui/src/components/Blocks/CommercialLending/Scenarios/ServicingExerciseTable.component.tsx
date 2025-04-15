import {
  styled,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableFooter,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { Fragment } from 'react';
import { StyledTableRow } from '../../../Tables/StyledTableRow.component';

interface ServicingExerciseTableProps {
  servicingExercises?: App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.ServicingExercise[];
  surplusOrDeficit?: App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.ServicingExercise;
}

export const StyledTableFooter = styled(TableFooter)(() => ({
  '& .MuiTableRow-root .MuiTableCell-root': {
    background: 'none',
    borderBottom: 'none',
    borderTop: 'none',
  },
}));

export const ServicingExerciseTable = ({ servicingExercises, surplusOrDeficit }: ServicingExerciseTableProps) => {
  return (
    <TableContainer>
      <Table data-testid="servicing-exercise-table">
        {servicingExercises?.map((exercise, index) => (
          <Fragment key={`servicingtablerow-${index}`}>
            {exercise.businessName !== null && (
              <TableHead>
                <TableRow sx={{ cursor: 'auto' }}>
                  <TableCell>{exercise.businessName}&nbsp;</TableCell>
                  {exercise.years.map((year) => (
                    <TableCell key={year} align={'right'} width="160px">
                      <Typography variant={'body2'}>{year}</Typography>
                    </TableCell>
                  ))}
                </TableRow>
              </TableHead>
            )}
            <TableBody>
              {exercise?.data.map((data, index) => {
                const totalsRowStyle = exercise.businessName !== null ? 'body1' : 'body2';
                return (
                  <StyledTableRow key={data.label + index} noCursor noHover>
                    <TableCell>
                      <Typography variant={totalsRowStyle}>{data.label}</Typography>
                    </TableCell>
                    {data.values.map((value, index) => (
                      <TableCell key={index} align={'right'}>
                        <Typography variant={totalsRowStyle}>{value.data.currency}</Typography>
                      </TableCell>
                    ))}
                  </StyledTableRow>
                );
              })}
            </TableBody>
            <StyledTableFooter>
              {index === servicingExercises.length - 1 &&
                surplusOrDeficit?.data.map((data, index) => {
                  return (
                    <Fragment key={`tablefooterrow-${index}`}>
                      <StyledTableRow key={data.label} noCursor noHover>
                        <TableCell>
                          <Typography variant={'body2'}>{data.label}</Typography>
                        </TableCell>
                        {data.values.map((value, index) => (
                          <TableCell key={index} align={'right'}>
                            <Typography variant={'body2'}>{value.data.currency}</Typography>
                          </TableCell>
                        ))}
                      </StyledTableRow>
                    </Fragment>
                  );
                })}
            </StyledTableFooter>
          </Fragment>
        ))}
      </Table>
    </TableContainer>
  );
};
