import ExpandMoreOutlined from '@mui/icons-material/ExpandMoreOutlined';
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
import { Fragment, ReactElement, useState } from 'react';
import { PageOptionsDefault } from '../../constants';
import { useAbnSearch } from '../../hooks';
import { abnEntityDetails, formatAbn, formatAcn } from '../../utils';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { Motion } from '../common/Motion';
import { StyledTableRow } from '../Tables/StyledTableRow.component';
import { TableRowCollapse } from '../Tables/TableRowCollapse.component';
import { ParseNameSearchResultsInterface } from './AbnLookup.component';

export interface SearchABNTableProps {
  nameResults: ParseNameSearchResultsInterface[];
  isLoading?: boolean;
  selected?: string;
  onSelect: (value: string) => void;
  page: number;
  rowsPerPage: number;
  total: number;
  onPageChange: (value: number) => void;
  onRowsPerPageChange: (value: number) => void;
}

export const AbnLookupDrawerTable = ({
  nameResults,
  isLoading,
  onPageChange,
  onRowsPerPageChange,
  rowsPerPage,
  page,
  total,
  selected,
  onSelect,
}: SearchABNTableProps): ReactElement => {
  const [expandedRow, setExpandedRow] = useState<ParseNameSearchResultsInterface>();
  const { data: abnSearchDetails, isFetching } = useAbnSearch(expandedRow?.abn);

  return (
    <Box sx={{ width: '100%' }}>
      <TableContainer>
        <Table data-testid={'abn-search-table'} stickyHeader aria-label="sticky table">
          <TableHead>
            <TableRow>
              <TableCell width={40} align={'center'}></TableCell>
              <TableCell sx={{ paddingLeft: 0 }}>ABN</TableCell>
              <TableCell />
              <TableCell width={500}>Name</TableCell>
              <TableCell width={200}>Type</TableCell>
              <TableCell width={200}>Location</TableCell>
              <TableCell width={60}></TableCell>
            </TableRow>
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
              (nameResults.length > 0 ? (
                nameResults.map((result, index) => (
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
