import { Table, TableBody, TableCell, TableContainer, TableHead } from '@mui/material';
import { t } from '@nodifi/i18n';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

export type ServicingFinancialExpensesProps = {
  expenses?: App.Data.Applications.TotalExpensesData;
};

export const ServicingFinancialExpenses = ({ expenses }: ServicingFinancialExpensesProps) => {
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
            <TableCell> {t(`PropertyLoans`, { ns: 'servicingExpenseItems' })}</TableCell>
            <TableCell align={'right'}>{expenses?.propertyLoans.currency}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell> {t(`AssetLoans`, { ns: 'servicingExpenseItems' })}</TableCell>
            <TableCell align={'right'}>{expenses?.assetLoans.currency}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell> {t(`UnsecuredLoans`, { ns: 'servicingExpenseItems' })}</TableCell>
            <TableCell align={'right'}>{expenses?.unsecuredLoans.currency}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell> {t(`CardsAndCredit`, { ns: 'servicingExpenseItems' })}</TableCell>
            <TableCell align={'right'}>{expenses?.cardsAndCredit.currency}</TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell> {t(`OtherExpenses`, { ns: 'servicingExpenseItems' })}</TableCell>
            <TableCell align={'right'}>{expenses?.otherLoans.currency}</TableCell>
          </StyledTableRow>
        </TableBody>
      </Table>
    </TableContainer>
  );
};
