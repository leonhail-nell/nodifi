import { Button, Stack, Typography } from '@mui/material';
import { ReactElement, useCallback, useMemo, useState } from 'react';
import { AbnDefaultRowPage, DefaultAbnLookupFilter, Modal } from '../../constants';
import { useAbnNameSearch, useAbnSearch, useDebounce, useModal } from '../../hooks';
import { isValidABN, parseAbrResults } from '../../utils';
import { SearchField } from '../Forms/SearchField.component';
import { AbnLookupBusinessDetailsDrawer } from './AbnLookupBusinessDetailsDrawer.component';
import { AbnLookupDescription } from './AbnLookupDescription.component';
import { AbnLookupFilters, FilterType } from './AbnLookupFilters.component';
import { AbnLookupTable } from './AbnLookupTable.component';

type AbnLookupProps = {
  onSelect?: (data: ParseNameSearchResultsInterface) => ParseNameSearchResultsInterface;
};

interface SearchState {
  field: string;
  term: string;
  abnTerm?: string;
  isSearching: boolean;
}

interface PaginationState {
  page: number;
  rowsPerPage: number;
}

export interface ParseNameSearchResultsInterface {
  id: string;
  name: string;
  abn: string;
  type: string;
  status: string;
  state: string;
  postcode: string;
}

export const AbnLookup = ({ onSelect }: AbnLookupProps): ReactElement => {
  const [searchState, setSearchState] = useState<SearchState>({
    field: '',
    term: '',
    abnTerm: undefined,
    isSearching: false,
  });

  const [pagination, setPagination] = useState<PaginationState>({
    page: 0,
    rowsPerPage: AbnDefaultRowPage,
  });

  const [filters, setFilters] = useState<FilterType>(DefaultAbnLookupFilter);
  const [selected, setSelected] = useState<ParseNameSearchResultsInterface>();

  const debouncedFilters = useDebounce(filters, 600);
  const [openBusinessDetails] = useModal(Modal.ABNLookupBusinessDetails);

  const { data: paginatedResponse, isFetching: nameResultsIsFetching } = useAbnNameSearch(
    pagination.page,
    pagination.rowsPerPage,
    searchState.term,
    debouncedFilters
  );

  const { data: businessEntity, isFetching: businessEntityFetching } = useAbnSearch(searchState.abnTerm);

  const businessEntityDetails = useMemo(() => businessEntity?.find(Boolean), [businessEntity]);

  const abnSearchResponse = useMemo(
    () => (isValidABN(searchState.field) ? businessEntity : paginatedResponse?.data),
    [searchState.field, businessEntity, paginatedResponse]
  );

  const parsedResults = useMemo(() => parseAbrResults(abnSearchResponse), [abnSearchResponse]);

  const totalResults = useMemo(
    () => (isValidABN(searchState.field) ? (businessEntity?.length ?? 0) : (paginatedResponse?.meta?.total ?? 0)),
    [searchState.field, businessEntity, paginatedResponse]
  );

  const handleSelectTableRow = useCallback(
    (value: string) => {
      const selectedResult = parsedResults?.find((result) => result.abn === value);

      if (!selectedResult) return;

      setSelected(selectedResult);
      setSearchState((prev) => ({ ...prev, abnTerm: selectedResult.abn }));
      onSelect?.(selectedResult);
      openBusinessDetails();
    },
    [parsedResults, openBusinessDetails, onSelect]
  );

  const handleSearch = useCallback(() => {
    const isAbnNumber = isValidABN(searchState.field);

    setSearchState((prev) => ({
      ...prev,
      term: isAbnNumber ? '' : prev.field,
      abnTerm: isAbnNumber ? prev.field : undefined,
      isSearching: true,
    }));

    setPagination((prev) => ({ ...prev, page: 0 }));
  }, [searchState.field]);

  const handlePagination = useCallback((page: number) => {
    setPagination((prev) => ({ ...prev, page }));
  }, []);

  const handleRowsPerPage = useCallback((rowsPerPage: number) => {
    setPagination((prev) => ({ ...prev, rowsPerPage }));
  }, []);

  const handleFiltersChange = useCallback((newFilters: FilterType) => {
    setFilters(newFilters);
  }, []);

  const handleSearchFieldChange = useCallback((value: string) => {
    setSearchState((prev) => ({ ...prev, field: value }));
  }, []);

  const renderSearchAdornment = () => (
    <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
      <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
        <Typography variant="small" noWrap>
          {totalResults} {totalResults === 1 ? 'Result' : 'Results'}
        </Typography>
        <AbnLookupFilters filters={filters} onChange={handleFiltersChange} />
      </Stack>
      <Button
        data-testid={'search-abn-button'}
        variant={'light'}
        onClick={handleSearch}
        loading={nameResultsIsFetching || businessEntityFetching}
      >
        Search
      </Button>
    </Stack>
  );

  return (
    <Stack direction={'column'}>
      <Stack direction="column" justifyContent={'space-between'} useFlexGap flexWrap="wrap">
        <SearchField
          onSearch={handleSearchFieldChange}
          onKeyDown={(e) => e.key === 'Enter' && handleSearch()}
          endInputAdornment={renderSearchAdornment()}
        />
        {searchState.isSearching ? (
          <AbnLookupTable
            page={pagination.page}
            total={totalResults}
            rowsPerPage={pagination.rowsPerPage}
            onPageChange={handlePagination}
            onRowsPerPageChange={handleRowsPerPage}
            nameResults={parsedResults ?? []}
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
