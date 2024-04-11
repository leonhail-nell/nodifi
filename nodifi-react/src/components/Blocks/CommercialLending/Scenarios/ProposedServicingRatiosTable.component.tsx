import {
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
  styled,
} from '@mui/material';

export const StyledTableRow = styled(TableRow)(() => ({
  cursor: 'auto',
  '&:hover': {
    background: 'none',
  },
  '&:last-child': {
    '& .MuiTableCell-root': {
      borderBottom: 'none',
    },
  },
}));

// TODO: Add data when available from backend
export const ProposedServicingRatiosTable = () => {
  return (
    <Stack spacing={2}>
      <Typography variant="h4">Proposed Servicing Ratios</Typography>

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
                  <Typography>Debt to EBITDAO</Typography>
                </TableCell>
                <TableCell align="right">2.33</TableCell>
                <TableCell align="right">2.55</TableCell>
                <TableCell align="right">1.74</TableCell>
              </StyledTableRow>
            ))}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
