import {
  Motion,
  ServicingFinancialExpenses,
  ServicingGeneralExpenses,
  StyledTableRow,
  TableRowCollapse,
} from '@/components';
import { ExpandMoreOutlined } from '@mui/icons-material';
import {
  Box,
  IconButton,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  Typography,
} from '@mui/material';
import { useState } from 'react';

export type ServicingMonthlyExpensesProps = {
  application: App.Data.Applications.ApplicationData & {
    expenses: App.Data.Applications.ExpenseData[];
    totalExpenses: App.Data.Applications.TotalExpensesData;
    loan: App.Data.Applications.LoanData;
  };
};

export const ServicingMonthlyExpenses = ({ application }: ServicingMonthlyExpensesProps) => {
  const [openGeneralExpenses, setOpenGeneralExpenses] = useState(false);
  const [openFinancialExpenses, setOpenFinancialExpenses] = useState(false);

  return (
    <TableContainer>
      <Table>
        <TableHead>
          <StyledTableRow noCursor>
            <TableCell>Description</TableCell>
            <TableCell align={'right'} width={250}>
              Monthly Amount
            </TableCell>
            <TableCell width={34}></TableCell>
          </StyledTableRow>
        </TableHead>
        <TableBody>
          <StyledTableRow noCursor noHover>
            <TableCell>
              <Typography variant="body2">This Commitment</Typography>
            </TableCell>
            <TableCell align={'right'}>
              <Typography variant="body2">{application.loan.actualMonthlyPayments.currency}</Typography>
            </TableCell>
            <TableCell></TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell>
              <Typography variant="body2">General Expenses</Typography>
            </TableCell>
            <TableCell align={'right'}>
              <Typography variant="body2">{application.totalExpenses.totalHouseholdExpenses.currency}</Typography>
            </TableCell>
            <TableCell align={'right'}>
              <IconButton
                size={'small'}
                onClick={(e) => {
                  e.stopPropagation();
                  setOpenGeneralExpenses(!openGeneralExpenses);
                }}
              >
                <Motion type="rotate" animate={openGeneralExpenses}>
                  <ExpandMoreOutlined fontSize={'small'} />
                </Motion>
              </IconButton>
            </TableCell>
          </StyledTableRow>
          <TableRowCollapse
            open={openGeneralExpenses}
            tableRowProps={{
              sx: {
                cursor: 'auto',
                '&:hover': {
                  background: 'none',
                },
              },
            }}
            tableCellProps={{ colSpan: 3, padding: 'none' }}
          >
            <Stack direction={'row'}>
              <ServicingGeneralExpenses expenses={application.totalExpenses} />
              <Box width={250} sx={(theme) => ({ backgroundColor: theme.palette.grey[100] })} />
            </Stack>
          </TableRowCollapse>
          <StyledTableRow noCursor noHover>
            <TableCell>
              <Typography variant="body2">Financial Expenses</Typography>
            </TableCell>
            <TableCell align={'right'}>
              <Typography variant="body2">{application.totalExpenses.totalFinancialExpenses.currency}</Typography>
            </TableCell>
            <TableCell align={'right'}>
              <IconButton
                size={'small'}
                onClick={(e) => {
                  e.stopPropagation();
                  setOpenFinancialExpenses(!openFinancialExpenses);
                }}
              >
                <Motion type="rotate" animate={openFinancialExpenses}>
                  <ExpandMoreOutlined fontSize={'small'} />
                </Motion>
              </IconButton>
            </TableCell>
          </StyledTableRow>
          <TableRowCollapse
            open={openFinancialExpenses}
            tableRowProps={{
              sx: {
                cursor: 'auto',
                '&:hover': {
                  background: 'none',
                },
              },
            }}
            tableCellProps={{ colSpan: 3, padding: 'none' }}
          >
            <Stack direction={'row'}>
              <ServicingFinancialExpenses expenses={application.totalExpenses} />
              <Box width={250} sx={(theme) => ({ backgroundColor: theme.palette.grey[100] })} />
            </Stack>
          </TableRowCollapse>
        </TableBody>
        <TableHead>
          <StyledTableRow noCursor>
            <TableCell>Total Monthly Expenses</TableCell>
            <TableCell align={'right'} colSpan={2}>
              {application.totalMonthlyExpenses.currency}
            </TableCell>
          </StyledTableRow>
        </TableHead>
      </Table>
    </TableContainer>
  );
};
