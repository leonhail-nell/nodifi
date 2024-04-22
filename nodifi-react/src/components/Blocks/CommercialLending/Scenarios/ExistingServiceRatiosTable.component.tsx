import { StyledTableRow } from '@/components';
import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';

// TODO: Add data when available from backend
export const ExistingServiceRatiosTable = () => {
  return (
    <Stack spacing={2}>
      <Typography variant="h4">Existing Servicing Ratios</Typography>

      <TableContainer>
        <Table aria-label="collapsible table" id="securities-table">
          <TableHead>
            <TableRow sx={{ cursor: 'auto' }}>
              <TableCell></TableCell>
              <TableCell align={'right'}>2019</TableCell>
              <TableCell align={'right'}>2020</TableCell>
              <TableCell align={'right'}>2021</TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {[1, 2, 3].map((_, index) => (
              <StyledTableRow key={index}>
                <TableCell>
                  <Typography>Wine Brothers</Typography>
                </TableCell>
                <TableCell align="right">1.10</TableCell>
                <TableCell align="right">1.52</TableCell>
                <TableCell align="right">1.48</TableCell>
              </StyledTableRow>
            ))}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
