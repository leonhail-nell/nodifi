import { Button, Stack, Typography, useMediaQuery } from '@mui/material';
import { abnEntityDetails } from '@nodifi/utils';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { DefaultAbnLookupFilter, Modal, PageRowDefault } from '../../constants';
import { useAbnNameSearch, useAbnSearch, useModal } from '../../hooks';
import { isValidABN, parseAbrResults } from '../../utils';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { SearchField } from '../Forms/SearchField.component';
import { AbnLookupDrawerMobileList } from './AbnLookupDrawerMobileList.component';
import { AbnLookupDrawerTable } from './AbnLookupDrawerTable.component';
import { AbnLookupFilters, FilterType } from './AbnLookupFilters.component';

export type AbnLookupDrawerProps = {
  value?: string;
  onSelected: (selected: ReturnType<typeof abnEntityDetails>) => void;
};

interface SearchState {
  field: string;
  term: string;
  id?: string;
  abnTerm?: string;
  isSearching: boolean;
}
interface PaginationState {
  page: number;
  rowsPerPage: number;
}

export const AbnLookupDrawer = ({ value, onSelected }: AbnLookupDrawerProps) => {
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('sm'));

  const [searchState, setSearchState] = useState<SearchState>({
    field: '',
    term: '',
    id: undefined,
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

  const handleAbnSelect = useCallback((id: string, value: string) => {
    setSearchState((prev) => ({ ...prev, id, abnTerm: value }));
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

  const resultsFilterSummary = useMemo(
    () => (
      <Stack
        direction={'row'}
        spacing={1}
        alignItems={'center'}
        justifyContent={'space-between'}
        paddingLeft={{ xs: 1, sm: 0 }}
      >
        <Typography variant={'small'} noWrap>
          {totalResults} {totalResults === 1 ? 'Result' : 'Results'}
        </Typography>
        <AbnLookupFilters filters={filters} onChange={handleFiltersChange} />
      </Stack>
    ),
    [filters, handleFiltersChange, totalResults]
  );

  const renderSearchAdornment = useMemo(
    () => (
      <Stack direction={'row'} spacing={1} alignItems={'center'} justifyContent={'space-between'}>
        {parsedResults && !isMobile && resultsFilterSummary}
        <Button variant={'light'} onClick={handleSearch} loading={nameResultsIsFetching}>
          Search
        </Button>
      </Stack>
    ),
    [handleSearch, isMobile, nameResultsIsFetching, parsedResults, resultsFilterSummary]
  );

  return (
    <BaseDrawer
      open={isOpen}
      title={'ABN Search'}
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
          endInputAdornment={renderSearchAdornment}
        />
        {isMobile ? (
          <AbnLookupDrawerMobileList
            abnResults={parsedResults ?? []}
            isLoading={nameResultsIsFetching}
            selected={searchState.id}
            handleAbnSelect={handleAbnSelect}
            filterComponent={resultsFilterSummary}
          />
        ) : (
          <AbnLookupDrawerTable
            isLoading={nameResultsIsFetching}
            nameResults={parsedResults ?? []}
            onSelect={handleAbnSelect}
            selected={searchState.id}
            page={pagination.page}
            total={totalResults}
            rowsPerPage={pagination.rowsPerPage}
            onPageChange={handlePagination}
            onRowsPerPageChange={handleRowsPerPage}
          />
        )}
      </Stack>
    </BaseDrawer>
  );
};
