import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { StyledTableRow } from './';

// TODO: Add data when available from backend
export const DebtServicingExerciseTable = () => {
  return (
    <Stack spacing={2}>
      <Typography variant="h4">Debt Servicing Exercise</Typography>

      <TableContainer>
        <Table aria-label="collapsible table" id="securities-table">
          <TableHead>
            <TableRow sx={{ cursor: 'auto' }}>
              <TableCell>Borrowing Entity A</TableCell>
              <TableCell align={'right'}>2019</TableCell>
              <TableCell align={'right'}>2020</TableCell>
              <TableCell align={'right'}>2021</TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {[1, 2, 3].map((_, index) => (
              <StyledTableRow key={index}>
                <TableCell>
                  <Typography>Net Profit Before Tax</Typography>
                </TableCell>
                <TableCell align="right">$15,000,000</TableCell>
                <TableCell align="right">$15,000,000</TableCell>
                <TableCell align="right">$15,000,000</TableCell>
              </StyledTableRow>
            ))}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
