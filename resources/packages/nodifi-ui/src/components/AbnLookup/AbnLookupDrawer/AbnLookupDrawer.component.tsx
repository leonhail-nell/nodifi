import { ActiveFilter, BaseDrawer, SearchField } from '@/components';
import { DefaultFilter, FilterEnumsAuStateFilter, Modal, filterEnumsAbrEntityStatusFilter } from '@/constants';
import { useAbnNameSearch, useAbnSearch, useModal } from '@/hooks';
import { Filter } from '@/types';
import { ParseNameSearchResultsInterface, abnEntityDetails, parseAbnNameSearchResults } from '@/utils';
import { LoadingButton } from '@mui/lab';
import { Stack, Typography } from '@mui/material';
import { isEmpty } from 'lodash';
import { useCallback, useMemo, useState } from 'react';
import { AbnLookupDrawerTable } from './AbnLookupDrawerTable.component';

export type AbnLookupDrawerProps = {
  onSelected: (selected: ReturnType<typeof abnEntityDetails>) => void;
};

export const AbnLookupDrawer = ({ onSelected }: AbnLookupDrawerProps) => {
  const [, close, isOpen] = useModal(Modal.SearchAbnDrawer);
  const [search, setSearch] = useState('');
  const [querySearchTerm, setQuerySearchTerm] = useState('');
  const [filter, setFilter] = useState<Filter>(DefaultFilter);
  const [ABNNumber, setAbnNumber] = useState<string>();
  const { data: abnSearchDetails, isFetching: abnSearchDetailsIsFetching } = useAbnSearch(ABNNumber);
  const { data: abnNameSearchDetails, isFetching: abnNameSearchDetailsIsFetching } = useAbnNameSearch(querySearchTerm);

  const handleClose = useCallback(() => {
    close();
  }, [close]);

  const handleClear = useCallback(() => {
    setAbnNumber(undefined);
    setFilter((prevFilter) => ({
      ...prevFilter,
      ...DefaultFilter,
    }));
  }, [setFilter]);

  const handleChangeFilter = useCallback(
    (data: Filter) => {
      setAbnNumber(undefined);
      setFilter((prevFilter) => ({
        ...prevFilter,
        ...data,
      }));
    },
    [setFilter]
  );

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
      parseAbnNameSearchResults(abnNameSearchDetails)?.filter(
        (item: ParseNameSearchResultsInterface) => filterByStatus(item) && filterByState(item) && filterByPostcode(item)
      ),
    [abnNameSearchDetails, filterByStatus, filterByState, filterByPostcode]
  );

  return (
    <BaseDrawer
      open={isOpen}
      title={'Select ABN'}
      onClose={() => handleClose()}
      disableContentPadding
      secondaryAction={{
        text: 'Cancel',
        onClick: () => handleClose(),
        buttonProps: {
          variant: 'light',
        },
      }}
      primaryAction={{
        text: 'Use Selected',
        buttonProps: {
          loading: abnSearchDetailsIsFetching || abnNameSearchDetailsIsFetching,
        },
        onClick: () => onSelected(abnEntityDetails(abnSearchDetails?.[0])),
      }}
    >
      <Stack>
        <SearchField
          onSearch={(value) => setSearch(value)}
          onKeyDown={(e) => {
            if (e.key === 'Enter') {
              setQuerySearchTerm(search);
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
              <LoadingButton
                variant={'light'}
                onClick={() => setQuerySearchTerm(search)}
                loading={abnNameSearchDetailsIsFetching}
              >
                Search
              </LoadingButton>
            </Stack>
          }
        />
        <AbnLookupDrawerTable
          isLoading={abnNameSearchDetailsIsFetching}
          nameResults={filteredNameResult ?? []}
          onSelect={(value) => setAbnNumber(value)}
          selected={ABNNumber}
        />
      </Stack>
    </BaseDrawer>
  );
};
