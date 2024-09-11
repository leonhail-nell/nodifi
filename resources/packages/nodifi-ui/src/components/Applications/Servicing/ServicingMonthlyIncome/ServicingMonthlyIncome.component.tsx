import { StyledTableRow } from '@/components';
import { Table, TableBody, TableCell, TableContainer, TableFooter, TableHead } from '@mui/material';

export type ServicingMonthlyIncomeProps = {
  application: App.Data.Applications.ApplicationData;
  people: Array<
    App.Data.Applications.PersonData & {
      totalIncomes: App.Data.Applications.TotalIncomesData;
    }
  >;
};

export const ServicingMonthlyIncome = ({ application, people }: ServicingMonthlyIncomeProps) => {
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
          {people.map((person) => (
            <StyledTableRow noCursor noHover>
              <TableCell>{person.fullname}</TableCell>
              <TableCell align={'right'}>{person.totalIncomes.totalPrimaryIncome?.currency}</TableCell>
              <TableCell align={'right'}>{person.totalIncomes.totalSecondaryIncome?.currency}</TableCell>
              <TableCell align={'right'}>{person.totalIncomes.totalIncome?.currency}</TableCell>
            </StyledTableRow>
          ))}
        </TableBody>
        <TableFooter>
          <StyledTableRow noCursor>
            <TableCell colSpan={3}>Total Monthly Income</TableCell>
            <TableCell align={'right'}>{application.totalMonthlyIncome.currency}</TableCell>
          </StyledTableRow>
        </TableFooter>
      </Table>
    </TableContainer>
  );
};
