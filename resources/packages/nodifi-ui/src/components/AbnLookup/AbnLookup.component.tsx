import {
  AbnLookupBusinessDetailsDrawer,
  AbnLookupDescription,
  AbnLookupFilters,
  AbnLookupTable,
  FilterType,
  SearchField,
} from '@/components';
import { AbnDefaultRowPage, DefaultAbnLookupFilter, Modal } from '@/constants';
import { useAbnNameSearch, useAbnSearch, useDebounce, useModal } from '@/hooks';
import { ParseNameSearchResultsInterface, parseAbnNameSearchResults } from '@/utils';
import { LoadingButton } from '@mui/lab';
import { Stack, Typography } from '@mui/material';
import { ReactElement, useCallback, useMemo, useState } from 'react';

export const AbnLookup = ({
  onSelect,
}: {
  onSelect?: (data: ParseNameSearchResultsInterface) => ParseNameSearchResultsInterface;
}): ReactElement => {
  const [searchField, setSearchField] = useState('');
  const [searchTerm, setSearchTerm] = useState('');
  const [selected, setSelectedAbn] = useState<ParseNameSearchResultsInterface>();
  const [page, setPage] = useState(0);
  const [rowsPerPage, setRowsPerPage] = useState(AbnDefaultRowPage);
  const [filters, setFilters] = useState<FilterType>(DefaultAbnLookupFilter);
  const debouncedFilters = useDebounce(filters, 600);
  const { data: paginatedResponse, isFetching: nameResultsIsFetching } = useAbnNameSearch(
    page,
    rowsPerPage,
    searchTerm,
    debouncedFilters
  );
  const { data: businessEntity } = useAbnSearch(selected?.abn);
  const [open] = useModal(Modal.ABNLookupBusinessDetails);

  const businessEntityDetails = useMemo(() => businessEntity?.find(Boolean), [businessEntity]);

  const parsedNameResults = useMemo(
    (): ParseNameSearchResultsInterface[] | undefined => parseAbnNameSearchResults(paginatedResponse?.data),
    [paginatedResponse?.data]
  );

  const handleSelectTableRow = useCallback(
    (value: string) => {
      const selected = parsedNameResults?.find((result) => result.abn === value);
      setSelectedAbn(selected);

      if (selected) {
        onSelect?.(selected);
      }
      open();
    },
    [parsedNameResults, open, onSelect]
  );

  return (
    <Stack direction={'column'}>
      <Stack direction="column" justifyContent={'space-between'} useFlexGap flexWrap="wrap">
        <SearchField
          onSearch={(value) => setSearchField(value)}
          onKeyDown={(e) => {
            if (e.key === 'Enter') {
              setSearchTerm(searchField);
              setPage(0);
            }
          }}
          endInputAdornment={
            <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
              <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
                <Typography variant="small" noWrap>
                  {paginatedResponse?.meta?.total ?? 0} {paginatedResponse?.meta?.total === 1 ? 'Result' : 'Results'}
                </Typography>
                <AbnLookupFilters
                  filters={filters}
                  onChange={(data) => {
                    setFilters(data);
                  }}
                />
              </Stack>
              <LoadingButton
                data-testid={'search-abn-button'}
                variant={'light'}
                onClick={() => {
                  setSearchTerm(searchField);
                  setPage(0);
                }}
                loading={nameResultsIsFetching}
              >
                Search
              </LoadingButton>
            </Stack>
          }
        />
        {searchTerm ? (
          <AbnLookupTable
            page={page}
            total={paginatedResponse?.meta?.total ?? 0}
            rowsPerPage={rowsPerPage}
            onPageChange={(page) => setPage(page)}
            onRowsPerPageChange={(rowsPerPage) => setRowsPerPage(rowsPerPage)}
            nameResults={parsedNameResults ?? []}
            selected={selected?.id}
            onSelect={handleSelectTableRow}
            isLoading={nameResultsIsFetching}
          />
        ) : (
          <AbnLookupDescription />
        )}
      </Stack>
      {businessEntityDetails && <AbnLookupBusinessDetailsDrawer businessEntityDetails={businessEntityDetails} />}
    </Stack>
  );
};
