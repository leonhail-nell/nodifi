import { AbnDefaultRowPage, AbnPageOptions } from '@/constants';
import {
  Box,
  Chip,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TablePagination,
  TableRow,
  Typography,
} from '@mui/material';
import { chunk } from 'lodash';
import { ChangeEvent, ReactElement, useCallback, useMemo, useState } from 'react';
import { AbnLookupTableProps } from './AbnLookupTable.types';

export const AbnLookupTable = ({ nameResults, selected, onSelect }: AbnLookupTableProps): ReactElement => {
  const [page, setPage] = useState(0);
  const [rowsPerPage, setRowsPerPage] = useState(AbnDefaultRowPage);

  const handleChangeRowsPerPage = useCallback(
    (event: ChangeEvent<HTMLInputElement>) => {
      setRowsPerPage(parseInt(event.target.value));
      setPage(0);
    },
    [setPage, setRowsPerPage]
  );

  const chunkedResults = useMemo(() => chunk(nameResults, rowsPerPage), [nameResults, rowsPerPage]);

  const visibleRows = useMemo(() => chunkedResults[page] || [], [chunkedResults, page]);

  return (
    <Box sx={{ width: '100%' }}>
      <TableContainer>
        {visibleRows.length > 0 ? (
          <Table data-testid={'abn-search-table'} stickyHeader aria-label="sticky table">
            <TableHead>
              <TableRow>
                <TableCell>ABN</TableCell>
                <TableCell />
                <TableCell>Name</TableCell>
                <TableCell width={240}>Type</TableCell>
                <TableCell width={200}>Location</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {visibleRows.map((result, index) => {
                return (
                  <TableRow
                    hover
                    tabIndex={-1}
                    key={index}
                    selected={selected === result.abn}
                    sx={{ cursor: 'pointer' }}
                    onClick={() => onSelect(result.abn)}
                  >
                    <TableCell width={120} sx={{ textWrap: 'nowrap' }}>
                      <Typography>{result.abn}</Typography>
                    </TableCell>
                    <TableCell sx={{ paddingLeft: 0 }}>
                      <Chip
                        size="small"
                        sx={(theme) => ({
                          backgroundColor:
                            result.status === 'Cancelled' ? theme.palette.error.lighter : theme.palette.primary.lighter,
                          color: result.status === 'Cancelled' ? theme.palette.error.main : theme.palette.primary.main,
                        })}
                        label={result.status}
                      />
                    </TableCell>
                    <TableCell>{result.name}</TableCell>
                    <TableCell>{result.type}</TableCell>
                    <TableCell sx={{ textWrap: 'nowrap' }}>
                      {result.state} {result.postcode}
                    </TableCell>
                  </TableRow>
                );
              })}
            </TableBody>
          </Table>
        ) : (
          <Box sx={{ width: '100%', textAlign: 'center', p: '20px' }}>No Results Found</Box>
        )}
      </TableContainer>
      <TablePagination
        rowsPerPageOptions={AbnPageOptions}
        component="div"
        count={nameResults.length}
        rowsPerPage={rowsPerPage}
        page={page}
        onPageChange={(_, newPage) => setPage(newPage)}
        onRowsPerPageChange={handleChangeRowsPerPage}
      />
    </Box>
  );
};
