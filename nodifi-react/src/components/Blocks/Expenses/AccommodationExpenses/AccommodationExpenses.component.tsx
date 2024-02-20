import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { Edit } from '@mui/icons-material';
import { IconButton, Table, TableBody, TableCell, TableContainer, TableHead, TableRow } from '@mui/material';

export const AccommodationExpenses = ({
  expenses,
}: {
  expenses: { name: string; type: string; paymentAmount: string; paymentFrequency: string; monthlyAmount: string }[];
}) => {
  const [open] = useModal(Modal.EditAccommodationExpenses);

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
          {expenses.length > 0 ? (
            expenses.map((expense, index) => (
              <TableRow key={index} onClick={open}>
                <TableCell>{expense.name}</TableCell>
                <TableCell>{expense.type}</TableCell>
                <TableCell align="right">{expense.paymentAmount}</TableCell>
                <TableCell>{expense.paymentFrequency}</TableCell>
                <TableCell align="right">{expense.monthlyAmount}</TableCell>
                <TableCell align="center">
                  <IconButton size="small">
                    <Edit fontSize="small" />
                  </IconButton>
                </TableCell>
              </TableRow>
            ))
          ) : (
            <TableRow>
              <TableCell colSpan={6}>No accommodation expenses found.</TableCell>
            </TableRow>
          )}
        </TableBody>
      </Table>
    </TableContainer>
  );
};
