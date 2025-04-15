import Edit from '@mui/icons-material/Edit';
import {
  IconButton,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

type AccommodationExpensesProps = {
  expenses?: App.ApplicationForms.Expenses.Data.Responses.ExpenseData[];
  onClickEditRow?: (data: App.ApplicationForms.Expenses.Data.Responses.ExpenseData) => void;
};

export const AccommodationExpenses = ({ onClickEditRow, expenses = [] }: AccommodationExpensesProps) => {
  return (
    <TableContainer>
      <Table id="expenses-table">
        <TableHead>
          <TableRow>
            <TableCell>Expense Owner</TableCell>
            <TableCell>Type</TableCell>
            <TableCell align="right">Payment Amount</TableCell>
            <TableCell>Payment Frequency</TableCell>
            <TableCell align="right">Monthly Amount</TableCell>
            <TableCell></TableCell>
          </TableRow>
        </TableHead>
        <TableBody>
          {expenses && expenses.length > 0 ? (
            expenses.map((expense, index) => (
              <StyledTableRow key={index} onClick={() => onClickEditRow?.(expense)}>
                <TableCell>
                  <Typography textTransform={'capitalize'}>{expense.owner}</Typography>
                </TableCell>
                <TableCell>{expense.kind.name}</TableCell>
                <TableCell align="right">{expense.amount.currency}</TableCell>
                <TableCell>{expense.frequency}</TableCell>
                <TableCell align="right">{expense.monthlyAmount.currency}</TableCell>
                <TableCell align="center">
                  <IconButton size="small">
                    <Edit fontSize="small" />
                  </IconButton>
                </TableCell>
              </StyledTableRow>
            ))
          ) : (
            <StyledTableRow noHover noCursor noBorderBottom>
              <TableCell colSpan={6}>
                <Typography color="text.secondary">
                  No accommodation expenses found, please add the current occupancy for the person first.
                </Typography>
              </TableCell>
            </StyledTableRow>
          )}
        </TableBody>
      </Table>
    </TableContainer>
  );
};
