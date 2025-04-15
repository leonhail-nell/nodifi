import { Table, TableBody, TableCell, TableContainer, TableHead } from '@mui/material';
import { t } from '@nodifi/i18n';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

export type ServicingGeneralExpensesProps = {
  expenses?: App.Data.Applications.TotalExpensesData;
};

export const ServicingGeneralExpenses = ({ expenses }: ServicingGeneralExpensesProps) => {
  return (
    <TableContainer>
      <Table
        sx={{
          tableLayout: 'fixed',
        }}
      >
        <TableHead>
          <StyledTableRow noCursor noHover>
            <TableCell>Description</TableCell>
            <TableCell align={'right'}>Monthly Amount</TableCell>
          </StyledTableRow>
        </TableHead>
        <TableBody>
          <StyledTableRow noCursor noHover>
            <TableCell>{t(`RentAndBoard`, { ns: 'servicingExpenseItems' })}</TableCell>
            <TableCell align={'right'}>{expenses?.rentAndBoard.currency}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover noBorderBottom>
            <TableCell>{t(`Living`, { ns: 'servicingExpenseItems' })}</TableCell>
            <TableCell align={'right'}>{expenses?.totalLivingExpenses.currency}</TableCell>
          </StyledTableRow>
        </TableBody>
      </Table>
    </TableContainer>
  );
};
