import ExpandMoreOutlined from '@mui/icons-material/ExpandMoreOutlined';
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
import { useParams } from 'react-router-dom';
import { useGetServicingDetails } from '../../hooks';
import { Motion } from '../common/Motion';
import { StyledTableRow } from '../Tables/StyledTableRow.component';
import { TableRowCollapse } from '../Tables/TableRowCollapse.component';
import { ServicingFinancialExpenses } from './ServicingExpensesDetails/ServicingFinancialExpenses.component';
import { ServicingGeneralExpenses } from './ServicingExpensesDetails/ServicingGeneralExpenses.component';

export const ServicingMonthlyExpenses = () => {
  const [openGeneralExpenses, setOpenGeneralExpenses] = useState(false);
  const [openFinancialExpenses, setOpenFinancialExpenses] = useState(false);
  const { application } = useParams();
  const { data: servicingDetails } = useGetServicingDetails(application);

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
              <Typography variant="body2">General Expenses</Typography>
            </TableCell>
            <TableCell align={'right'}>
              <Typography variant="body2">{servicingDetails?.totalExpenses.totalHouseholdExpenses.currency}</Typography>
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
              <ServicingGeneralExpenses expenses={servicingDetails?.totalExpenses} />
              <Box width={250} sx={(theme) => ({ backgroundColor: theme.palette.grey[100] })} />
            </Stack>
          </TableRowCollapse>
          <StyledTableRow noCursor noHover>
            <TableCell>
              <Typography variant="body2">Financial Expenses</Typography>
            </TableCell>
            <TableCell align={'right'}>
              <Typography variant="body2">{servicingDetails?.totalExpenses.totalFinancialExpenses.currency}</Typography>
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
              <ServicingFinancialExpenses expenses={servicingDetails?.totalExpenses} />
              <Box width={250} sx={(theme) => ({ backgroundColor: theme.palette.grey[100] })} />
            </Stack>
          </TableRowCollapse>
        </TableBody>
        <TableHead>
          <StyledTableRow noCursor>
            <TableCell>Total Monthly Expenses</TableCell>
            <TableCell align={'right'}>{servicingDetails?.totalExpenses.totalMonthlyExpense.currency}</TableCell>
            <TableCell />
          </StyledTableRow>
        </TableHead>
      </Table>
    </TableContainer>
  );
};
