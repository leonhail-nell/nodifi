import { StyledTableRow } from '@/components';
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
      <Table>
        {servicingExercises?.map((exercise, index) => (
          <Fragment key={`servicingtablerow-${index}`}>
            {exercise.businessName && (
              <TableHead>
                <TableRow sx={{ cursor: 'auto' }}>
                  <TableCell>{exercise.businessName}&nbsp;</TableCell>
                  {exercise.years.map((year) => (
                    <TableCell align={'right'}>
                      <Typography variant={'body2'}>{year}</Typography>
                    </TableCell>
                  ))}
                </TableRow>
              </TableHead>
            )}
            <TableBody>
              {exercise?.data.map((data) => {
                const totalsRowStyle = exercise.businessName ? 'body1' : 'body2';
                return (
                  <StyledTableRow key={data.label}>
                    <TableCell>
                      <Typography variant={totalsRowStyle}>{data.label}</Typography>
                    </TableCell>
                    {data.values.map((value) => (
                      <TableCell align={'right'}>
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
                      <StyledTableRow key={'spacer-row'}>
                        <TableCell />
                        {data.values.map(() => (
                          <TableCell />
                        ))}
                      </StyledTableRow>
                      <StyledTableRow key={data.label}>
                        <TableCell>
                          <Typography variant={'body2'}>{data.label}</Typography>
                        </TableCell>
                        {data.values.map((value) => (
                          <TableCell align={'right'}>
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
