import { KeyValue, LayoutGrid, Motion, StyledTableRow, TableRowCollapse } from '@/components';
import { AbnPageOptions } from '@/constants';
import { useAbnSearch } from '@/hooks';
import { ParseNameSearchResultsInterface, abnEntityDetails, formatAbn, formatAcn } from '@/utils';
import { ExpandMoreOutlined } from '@mui/icons-material';
import {
  Box,
  Chip,
  CircularProgress,
  IconButton,
  Radio,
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
import { chunk } from 'lodash';
import { ChangeEvent, Fragment, ReactElement, useCallback, useMemo, useState } from 'react';

export interface SearchABNTableProps {
  nameResults: ParseNameSearchResultsInterface[];
  isLoading?: boolean;
  onSelect: (value: string) => void;
  selected?: string;
}

export const AbnLookupDrawerTable = ({
  nameResults,
  isLoading,
  selected,
  onSelect,
}: SearchABNTableProps): ReactElement => {
  const [page, setPage] = useState(0);
  const [rowsPerPage, setRowsPerPage] = useState(25);
  const [expandedRow, setExpandedRow] = useState<ParseNameSearchResultsInterface>();
  const { data: abnSearchDetails, isFetching } = useAbnSearch(expandedRow?.abn);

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
        <Table data-testid={'abn-search-table'} stickyHeader aria-label="sticky table">
          <TableHead>
            <StyledTableRow noHover noCursor>
              <TableCell width={40} align={'center'}></TableCell>
              <TableCell sx={{ paddingLeft: 0 }}>ABN</TableCell>
              <TableCell />
              <TableCell>Name</TableCell>
              <TableCell width={200}>Type</TableCell>
              <TableCell width={200}>Location</TableCell>
              <TableCell width={60}></TableCell>
            </StyledTableRow>
          </TableHead>
          <TableBody>
            {isLoading && (
              <StyledTableRow noCursor noHover>
                <TableCell colSpan={7}>
                  <Stack flexDirection={'row'} justifyContent={'center'}>
                    <CircularProgress />
                  </Stack>
                </TableCell>
              </StyledTableRow>
            )}
            {!isLoading &&
              (visibleRows.length > 0 ? (
                visibleRows.map((result, index) => (
                  <Fragment key={index}>
                    <TableRow
                      hover
                      tabIndex={-1}
                      sx={{ cursor: 'pointer' }}
                      onClick={() => {
                        onSelect(result.abn);
                      }}
                    >
                      <TableCell width={40} align={'center'}>
                        <Radio checked={selected === result.abn} />
                      </TableCell>
                      <TableCell width={120} sx={{ textWrap: 'nowrap', paddingLeft: 0 }}>
                        <Typography>{result.abn}</Typography>
                      </TableCell>
                      <TableCell sx={{ paddingLeft: 0 }}>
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
                      </TableCell>
                      <TableCell>{result.name}</TableCell>
                      <TableCell>{result.type}</TableCell>
                      <TableCell sx={{ textWrap: 'nowrap' }}>
                        {result.state} {result.postcode}
                      </TableCell>
                      <TableCell size={'small'}>
                        <IconButton
                          size={'small'}
                          onClick={(e) => {
                            e.stopPropagation();
                            setExpandedRow(expandedRow?.id === result.id ? undefined : result);
                          }}
                        >
                          <Motion key={result.id} type="rotate" animate={result.id === expandedRow?.id}>
                            <ExpandMoreOutlined fontSize={'small'} />
                          </Motion>
                        </IconButton>
                      </TableCell>
                    </TableRow>
                    <TableRowCollapse
                      open={expandedRow?.id === result.id}
                      tableRowProps={{ sx: (theme) => ({ backgroundColor: theme.palette.grey[100] }) }}
                      tableCellProps={{ colSpan: 7 }}
                    >
                      <LayoutGrid columnSpacing={3} rowSpacing={2} breakPoints={{ xs: 3 }} padding={2}>
                        <KeyValue
                          keyText={'ABN'}
                          valueText={formatAbn(abnEntityDetails(abnSearchDetails?.[0]).abn || '')}
                          showSkeleton
                          isLoading={isFetching}
                        />
                        <KeyValue
                          keyText={'ACN'}
                          valueText={formatAcn(abnEntityDetails(abnSearchDetails?.[0]).acn || '')}
                          showSkeleton
                          isLoading={isFetching}
                        />
                        <KeyValue
                          keyText={'Entity Name'}
                          valueText={abnEntityDetails(abnSearchDetails?.[0]).legalEntityName}
                          showSkeleton
                          isLoading={isFetching}
                        />
                        <Box />

                        <KeyValue
                          keyText={'Entity Type'}
                          valueText={abnEntityDetails(abnSearchDetails?.[0]).entityType}
                          showSkeleton
                          isLoading={isFetching}
                        />
                        <KeyValue
                          keyText={'ABN Status'}
                          valueText={abnEntityDetails(abnSearchDetails?.[0]).abnRegistered}
                          showSkeleton
                          isLoading={isFetching}
                        />
                        <KeyValue
                          keyText={'Goods and Services Tax'}
                          valueText={abnEntityDetails(abnSearchDetails?.[0]).gstRegistered}
                          showSkeleton
                          isLoading={isFetching}
                        />
                        <KeyValue
                          keyText={'Main Business Location'}
                          valueText={abnEntityDetails(abnSearchDetails?.[0]).mainBusinessLocation}
                          showSkeleton
                          isLoading={isFetching}
                        />
                      </LayoutGrid>
                    </TableRowCollapse>
                  </Fragment>
                ))
              ) : (
                <StyledTableRow noHover noCursor>
                  <TableCell colSpan={7} sx={{ textAlign: 'center', p: '20px' }}>
                    No Results Found
                  </TableCell>
                </StyledTableRow>
              ))}
          </TableBody>
        </Table>
      </TableContainer>
      {visibleRows.length > 0 && (
        <TablePagination
          rowsPerPageOptions={AbnPageOptions}
          component="div"
          count={nameResults.length}
          rowsPerPage={rowsPerPage}
          page={page}
          onPageChange={(_, newPage) => setPage(newPage)}
          onRowsPerPageChange={handleChangeRowsPerPage}
        />
      )}
    </Box>
  );
};
