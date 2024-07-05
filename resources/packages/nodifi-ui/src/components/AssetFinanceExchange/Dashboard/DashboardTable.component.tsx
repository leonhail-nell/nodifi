import { StyledTableRow } from '@/components';
import {
  Box,
  Chip,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TablePagination,
  Typography,
} from '@mui/material';

// TODO: will replace with DTO
type resultTypes = {
  name: string;
  isBusinessUse: string;
  amount: string;
  dateCreated: string;
  submittedBy: string;
  partner: string;
  status: string;
};

export const DashboardTable = ({
  page = 0,
  perPage = 10,
  onChangePage,
  onChangePerPage,
  results,
}: {
  page: number;
  perPage: number;
  onChangePage: (value: number) => void;
  onChangePerPage: (value: number) => void;
  results: resultTypes[];
}) => {
  return (
    <TableContainer>
      {results.length > 0 ? (
        <Table data-testid={'dashboard-table'} stickyHeader aria-label="sticky table">
          <TableHead>
            <StyledTableRow>
              <TableCell>Name</TableCell>
              <TableCell width={150}>Business Use</TableCell>
              <TableCell width={150} align={'right'}>
                Amount
              </TableCell>
              <TableCell width={150} align={'right'}>
                Date Created
              </TableCell>
              <TableCell>Submitted By</TableCell>
              <TableCell>Partner</TableCell>
              <TableCell width={200}>Stage</TableCell>
            </StyledTableRow>
          </TableHead>
          <TableBody>
            {results.map((result, index) => {
              return (
                <StyledTableRow hover tabIndex={-1} key={index} sx={{ cursor: 'pointer' }}>
                  <TableCell sx={{ textWrap: 'nowrap' }}>
                    <Typography>{result.name}</Typography>
                  </TableCell>
                  <TableCell sx={{ textWrap: 'nowrap' }}>
                    <Typography>{result.isBusinessUse}</Typography>
                  </TableCell>
                  <TableCell sx={{ textWrap: 'nowrap' }} align={'right'}>
                    <Typography>{result.amount}</Typography>
                  </TableCell>
                  <TableCell sx={{ textWrap: 'nowrap' }} align={'right'}>
                    <Typography>{result.dateCreated}</Typography>
                  </TableCell>
                  <TableCell sx={{ textWrap: 'nowrap' }}>
                    <Typography>{result.submittedBy}</Typography>
                  </TableCell>
                  <TableCell sx={{ textWrap: 'nowrap' }}>
                    <Typography>{result.partner}</Typography>
                  </TableCell>
                  <TableCell>
                    <Chip
                      size="small"
                      sx={(theme) => ({
                        backgroundColor: theme.palette.info.lighter,
                        color: theme.palette.info.main,
                      })}
                      label={result.status}
                    />
                  </TableCell>
                </StyledTableRow>
              );
            })}
          </TableBody>
        </Table>
      ) : (
        <Box sx={{ width: '100%', textAlign: 'center', p: '20px' }}>No Results Found</Box>
      )}
      <TablePagination
        component="div"
        count={results.length}
        rowsPerPage={perPage}
        page={page}
        onPageChange={(_, newPage) => onChangePage(newPage)}
        onRowsPerPageChange={(e) => onChangePerPage(parseInt(e.target.value))}
      />
    </TableContainer>
  );
};
