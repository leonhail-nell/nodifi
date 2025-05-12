import {
  Box,
  Chip,
  CircularProgress,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TablePagination,
  TableRow,
  Typography,
} from '@mui/material';
import { ReactElement } from 'react';
import { PageOptionsDefault } from '../../constants';
import { StyledTableRow } from '../Tables/StyledTableRow.component';
import { ParseNameSearchResultsInterface } from './AbnLookup.component';

export interface AbnLookupTableProps {
  page: number;
  rowsPerPage: number;
  total: number;
  nameResults: ParseNameSearchResultsInterface[];
  onSelect: (value: string) => void;
  onPageChange: (value: number) => void;
  onRowsPerPageChange: (value: number) => void;
  isLoading?: boolean;
  selected?: string;
}

export const AbnLookupTable = ({
  page,
  total,
  rowsPerPage,
  onPageChange,
  onRowsPerPageChange,
  nameResults,
  selected,
  onSelect,
  isLoading,
}: AbnLookupTableProps): ReactElement => {
  return (
    <Box sx={{ width: '100%' }}>
      <TableContainer>
        <Table data-testid={'abn-search-table'}>
          <TableHead>
            <TableRow>
              <TableCell>ABN</TableCell>
              <TableCell />
              <TableCell width={500}>Name</TableCell>
              <TableCell width={240}>Type</TableCell>
              <TableCell width={200}>Location</TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {isLoading && (
              <StyledTableRow noCursor noHover noBorderBottom>
                <TableCell colSpan={5}>
                  <Stack flexDirection={'row'} justifyContent={'center'}>
                    <CircularProgress />
                  </Stack>
                </TableCell>
              </StyledTableRow>
            )}
            {!isLoading &&
              (nameResults.length > 0 ? (
                nameResults.map((result, index) => (
                  <TableRow
                    hover
                    tabIndex={-1}
                    key={index}
                    selected={selected === result.id}
                    sx={{ cursor: 'pointer' }}
                    onClick={() => onSelect(result.abn)}
                  >
                    <TableCell width={120} sx={{ textWrap: 'nowrap' }}>
                      <Typography>{result.abn}</Typography>
                    </TableCell>
                    <TableCell sx={{ paddingLeft: 0 }}>
                      {result.status && (
                        <Chip
                          size="small"
                          sx={(theme) => ({
                            backgroundColor:
                              result.status === 'Cancelled'
                                ? theme.palette.error.lighter
                                : theme.palette.primary.lighter,
                            color:
                              result.status === 'Cancelled' ? theme.palette.error.main : theme.palette.primary.main,
                          })}
                          label={result.status}
                        />
                      )}
                    </TableCell>
                    <TableCell>{result.name}</TableCell>
                    <TableCell>{result.type}</TableCell>
                    <TableCell sx={{ textWrap: 'nowrap' }}>
                      {result.state} {result.postcode}
                    </TableCell>
                  </TableRow>
                ))
              ) : (
                <StyledTableRow noHover noCursor>
                  <TableCell colSpan={5} sx={{ textAlign: 'center', p: '20px' }}>
                    No Results Found
                  </TableCell>
                </StyledTableRow>
              ))}
          </TableBody>
        </Table>
      </TableContainer>
      {!isLoading && (
        <TablePagination
          rowsPerPageOptions={PageOptionsDefault}
          component="div"
          count={total}
          rowsPerPage={rowsPerPage}
          page={page}
          onPageChange={(_, newPage) => onPageChange(newPage)}
          onRowsPerPageChange={(e) => onRowsPerPageChange(Number(e.target.value))}
        />
      )}
    </Box>
  );
};
