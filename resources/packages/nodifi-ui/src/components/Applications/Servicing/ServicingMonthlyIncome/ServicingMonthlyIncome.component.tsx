import { StyledTableRow } from '@/components';
import { useGetServicingDetails } from '@/hooks';
import { Table, TableBody, TableCell, TableContainer, TableFooter, TableHead } from '@mui/material';
import { useParams } from 'react-router-dom';

export const ServicingMonthlyIncome = () => {
  const { application } = useParams();
  const { data: servicingDetails } = useGetServicingDetails(application);

  return (
    <TableContainer>
      <Table>
        <TableHead>
          <StyledTableRow noCursor>
            <TableCell>Applicant</TableCell>
            <TableCell align={'right'} width={250}>
              Primary Income
            </TableCell>
            <TableCell align={'right'} width={250}>
              Secondary Income
            </TableCell>
            <TableCell align={'right'} width={150}>
              Total
            </TableCell>
          </StyledTableRow>
        </TableHead>
        <TableBody>
          {servicingDetails?.incomes.map((income) => (
            <StyledTableRow noCursor noHover>
              <TableCell>{income.name}</TableCell>
              <TableCell align={'right'}>{income.totalIncomesData.totalPrimaryIncome?.currency}</TableCell>
              <TableCell align={'right'}>{income.totalIncomesData.totalSecondaryIncome?.currency}</TableCell>
              <TableCell align={'right'}>{income.totalIncomesData.totalIncome?.currency}</TableCell>
            </StyledTableRow>
          ))}
        </TableBody>
        <TableFooter>
          <StyledTableRow noCursor>
            <TableCell colSpan={3}>Total Monthly Income</TableCell>
            <TableCell align={'right'}>{servicingDetails?.totalMonthlyIncome.currency}</TableCell>
          </StyledTableRow>
        </TableFooter>
      </Table>
    </TableContainer>
  );
};
