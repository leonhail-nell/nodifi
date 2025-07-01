import { Button, Stack, Typography } from '@mui/material';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { DefaultAbnLookupFilter, Modal, PageRowDefault } from '../../constants';
import { useAbnNameSearch, useAbnSearch, useModal } from '../../hooks';
import { abnEntityDetails, isValidABN, parseAbrResults } from '../../utils';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { SearchField } from '../Forms/SearchField.component';
import { AbnLookupDrawerTable } from './AbnLookupDrawerTable.component';
import { AbnLookupFilters, FilterType } from './AbnLookupFilters.component';

export type AbnLookupDrawerProps = {
  value?: string;
  onSelected: (selected: ReturnType<typeof abnEntityDetails>) => void;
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

export const AbnLookupDrawer = ({ value, onSelected }: AbnLookupDrawerProps) => {
  const [searchState, setSearchState] = useState<SearchState>({
    field: '',
    term: '',
    abnTerm: undefined,
    isSearching: false,
  });

  const [pagination, setPagination] = useState<PaginationState>({
    page: 0,
    rowsPerPage: PageRowDefault,
  });

  const [filters, setFilters] = useState<FilterType>(DefaultAbnLookupFilter);

  const [, close, isOpen] = useModal(Modal.SearchAbnDrawer);

  const { data: paginatedResponse, isFetching: nameResultsIsFetching } = useAbnNameSearch(
    pagination.page,
    pagination.rowsPerPage,
    searchState.term,
    filters
  );

  const { data: businessEntity, isFetching: businessEntityFetching } = useAbnSearch(searchState.abnTerm);

  const abnSearchResponse = useMemo(
    () => (isValidABN(searchState.field) ? businessEntity : paginatedResponse?.data),
    [searchState.field, businessEntity, paginatedResponse]
  );

  const parsedResults = useMemo(() => parseAbrResults(abnSearchResponse), [abnSearchResponse]);

  const totalResults = useMemo(
    () => (isValidABN(searchState.field) ? (businessEntity?.length ?? 0) : (paginatedResponse?.meta?.total ?? 0)),
    [searchState.field, businessEntity, paginatedResponse]
  );

  const handleClose = useCallback(() => {
    close();
  }, [close]);

  const handleSearch = useCallback(() => {
    const isAbnNumber = isValidABN(searchState.field);
    setSearchState((prev) => ({
      ...prev,
      term: isAbnNumber ? '' : searchState.field,
      abnTerm: isAbnNumber ? searchState.field : undefined,
      isSearching: true,
    }));

    setPagination((prev) => ({ ...prev, page: 0 }));
  }, [searchState.field]);

  const handleSearchFieldChange = useCallback((value: string) => {
    setSearchState((prev) => ({ ...prev, field: value }));
  }, []);

  const handlePagination = useCallback((page: number) => {
    setPagination((prev) => ({ ...prev, page }));
  }, []);

  const handleRowsPerPage = useCallback((rowsPerPage: number) => {
    setPagination((prev) => ({ ...prev, rowsPerPage }));
  }, []);

  const handleFiltersChange = useCallback((newFilters: FilterType) => {
    setFilters(newFilters);
  }, []);

  const handleAbnSelect = useCallback((value: string) => {
    setSearchState((prev) => ({ ...prev, abnTerm: value }));
  }, []);

  useEffect(() => {
    if (value && isValidABN(value)) {
      setSearchState((prev) => ({
        ...prev,
        abnTerm: value,
        field: value,
        isSearching: true,
      }));
    }
  }, [value]);

  const renderSearchAdornment = () => (
    <Stack direction="row" spacing={1} alignItems="center" justifyContent="space-between">
      {parsedResults && (
        <Stack direction="row" spacing={1} alignItems="center">
          <Typography variant="small" noWrap>
            {totalResults} {totalResults === 1 ? 'Result' : 'Results'}
          </Typography>
          <AbnLookupFilters filters={filters} onChange={handleFiltersChange} />
        </Stack>
      )}
      <Button variant="light" onClick={handleSearch} loading={nameResultsIsFetching}>
        Search
      </Button>
    </Stack>
  );

  return (
    <BaseDrawer
      open={isOpen}
      title={'Select ABN'}
      onClose={handleClose}
      disableContentPadding
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
        buttonProps: {
          variant: 'light',
        },
      }}
      primaryAction={{
        text: 'Use Selected',
        buttonProps: {
          loading: businessEntityFetching || nameResultsIsFetching,
        },
        onClick: () => businessEntity?.[0] && onSelected(abnEntityDetails(businessEntity[0])),
      }}
    >
      <Stack>
        <SearchField
          defaultValue={searchState.field}
          onSearch={handleSearchFieldChange}
          onKeyDown={(e) => e.key === 'Enter' && handleSearch()}
          endInputAdornment={renderSearchAdornment()}
        />
        <AbnLookupDrawerTable
          isLoading={nameResultsIsFetching || businessEntityFetching}
          nameResults={parsedResults ?? []}
          onSelect={handleAbnSelect}
          selected={searchState.abnTerm}
          page={pagination.page}
          total={totalResults}
          rowsPerPage={pagination.rowsPerPage}
          onPageChange={handlePagination}
          onRowsPerPageChange={handleRowsPerPage}
        />
      </Stack>
    </BaseDrawer>
  );
};
