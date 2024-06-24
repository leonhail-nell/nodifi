import {
  AbnLookupBusinessDetailsDrawer,
  AbnLookupDescription,
  AbnLookupTable,
  ActiveFilter,
  PageLoader,
  SearchField,
} from '@/components';
import { DefaultFilter, FilterEnumsAuStateFilter, Modal, filterEnumsAbrEntityStatusFilter } from '@/constants';
import { useAbnNameSearch, useAbnSearch, useModal } from '@/hooks';
import { Filter } from '@/types';
import { ParseNameSearchResultsInterface, parseAbnNameSearchResults } from '@/utils';
import { Button, Stack, Typography } from '@mui/material';
import { isEmpty } from 'lodash';
import { ReactElement, useCallback, useMemo, useState } from 'react';

export const AbnLookup = ({
  onSelect,
}: {
  onSelect?: (data: ParseNameSearchResultsInterface) => ParseNameSearchResultsInterface;
}): ReactElement => {
  const [searchField, setSearchField] = useState('');
  const [searchTerm, setSearchTerm] = useState('');
  const [seleted, setSeletedAbn] = useState<ParseNameSearchResultsInterface>();
  const [filter, setFilter] = useState<Filter>(DefaultFilter);

  const { data: nameResults, isFetching: nameResultsIsFetching } = useAbnNameSearch(searchTerm);
  const { data: businessEntity, isFetching: businessEntityIsFetching } = useAbnSearch(seleted?.abn);
  const [open] = useModal(Modal.ABNLookupBusinessDetails);

  const businessEntityDetails = useMemo(() => businessEntity?.find(Boolean), [businessEntity]);

  const filterByStatus = useCallback(
    (item: ParseNameSearchResultsInterface): boolean => {
      if (filter.status.value === filterEnumsAbrEntityStatusFilter.Active) {
        return item.status.includes(filter.status.value) && !item.type.includes('Business Name (Historical)');
      }
      return true;
    },
    [filter]
  );

  const filterByState = useCallback(
    (item: ParseNameSearchResultsInterface): boolean =>
      filter.state.value === FilterEnumsAuStateFilter.All ? true : item.state.includes(filter.state.value),
    [filter]
  );

  const filterByPostcode = useCallback(
    (item: ParseNameSearchResultsInterface): boolean =>
      isEmpty(filter.postcode.value) ? true : item.postcode.includes(filter.postcode.value.toString()),
    [filter]
  );

  const filteredNameResult = useMemo(
    (): ParseNameSearchResultsInterface[] | undefined =>
      parseAbnNameSearchResults(nameResults)?.filter(
        (item: ParseNameSearchResultsInterface) => filterByStatus(item) && filterByState(item) && filterByPostcode(item)
      ),
    [nameResults, filterByStatus, filterByState, filterByPostcode]
  );

  const handleSelectTableRow = useCallback(
    (value: string) => {
      const selected = filteredNameResult?.find((filtered) => filtered.abn === value);
      setSeletedAbn(selected);
      if (selected) {
        onSelect?.(selected);
      }
      open();
    },
    [setSeletedAbn, open, onSelect, filteredNameResult]
  );

  const handleClear = useCallback(
    () =>
      setFilter((prevFilter) => ({
        ...prevFilter,
        ...DefaultFilter,
      })),
    [setFilter]
  );

  const handleChangeFilter = useCallback(
    (data: Filter) =>
      setFilter((prevFilter) => ({
        ...prevFilter,
        ...data,
      })),
    [setFilter]
  );

  return (
    <Stack direction={'column'}>
      <Stack direction="column" justifyContent={'space-between'} useFlexGap flexWrap="wrap">
        <SearchField
          onSearch={(value) => setSearchField(value)}
          onKeyDown={(e) => {
            if (e.key === 'Enter') {
              setSearchTerm(searchField);
            }
          }}
          endInputAdornment={
            <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
              {filteredNameResult && (
                <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
                  <Typography variant="small" noWrap>
                    {filteredNameResult.length} {filteredNameResult.length === 1 ? 'Result' : 'Results'}
                  </Typography>
                  <ActiveFilter data={filter} onChange={handleChangeFilter} onClear={handleClear} />
                </Stack>
              )}
              <Button data-testid={'search-abn-button'} variant={'light'} onClick={() => setSearchTerm(searchField)}>
                Search
              </Button>
            </Stack>
          }
        />
        {filteredNameResult ? (
          <AbnLookupTable nameResults={filteredNameResult} selected={seleted?.abn} onSelect={handleSelectTableRow} />
        ) : (
          <AbnLookupDescription />
        )}
      </Stack>
      {businessEntityDetails && <AbnLookupBusinessDetailsDrawer businessEntityDetails={businessEntityDetails} />}
      {(nameResultsIsFetching || businessEntityIsFetching) && <PageLoader isLoading={true} />}
    </Stack>
  );
};
