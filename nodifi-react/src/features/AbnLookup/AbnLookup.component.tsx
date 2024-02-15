import {
  AbnLookupDescription,
  AbnLookupTab,
  AbnLookupTable,
  ActiveFilter,
  PageContainer,
  PageHeader,
  PageLoader,
  PageTitle,
  SearchField,
} from '@/components';
import { defaultFilter, filterEnumsAbrEntityStatusFilter, filterEnumsAuStateFilter } from '@/constants';
import { useAbnNameSearch, useAbnSearch, useDebounce } from '@/hooks';
import { Filter } from '@/types';
import { parseNameSearchResults } from '@/utils';
import { Stack, Typography } from '@mui/material';
import { isEmpty } from 'lodash';
import { ReactElement, useCallback, useMemo, useState } from 'react';

export const AbnLookup = (): ReactElement => {
  const [searchTerm, setSearchTerm] = useState<string>('');
  const [seletedAbn, setSeletedAbn] = useState<string>('');
  const [filter, setFilter] = useState<Filter>(defaultFilter);

  const debouncedSearchTerm = useDebounce(searchTerm, 2000);

  const { data: nameResults, isFetching: nameResultsIsFetching } = useAbnNameSearch(debouncedSearchTerm);
  const { data: businessEntity, isFetching: businessEntityIsFetching } = useAbnSearch(seletedAbn);

  const handleSearch = useMemo(() => (search: string) => setSearchTerm(search), []);

  const filteredNameResult = useMemo(
    () =>
      parseNameSearchResults(nameResults)
        ?.filter((item) => {
          const statusFilter =
            filter.status.value !== filterEnumsAbrEntityStatusFilter.All
              ? item.status.includes(filter.status.value)
              : true;
          const stateFilter =
            filter.state.value !== filterEnumsAuStateFilter.All ? item.state.includes(filter.state.value) : true;
          const postcodeFilter = !isEmpty(filter.postcode)
            ? item.postcode.includes(filter.postcode.value as string)
            : true;

          return statusFilter && stateFilter && postcodeFilter;
        })
        .sort((a, b) => a.name.localeCompare(b.name)),
    [nameResults, filter]
  );

  const searchBusinessEntityData = useMemo(
    () => (seletedAbn ? businessEntity : undefined),
    [seletedAbn, businessEntity]
  );

  const handleClear = useCallback(() => {
    setFilter((prevFilter) => {
      return {
        ...prevFilter,
        ...defaultFilter,
      };
    });
  }, []);

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="ABN Lookup" />
      </PageHeader>

      <Stack direction="row" spacing={2} justifyContent={'space-between'} useFlexGap flexWrap="wrap">
        <Stack spacing={1} sx={{ flex: 2, maxWidth: { sm: 'none', md: '60%' } }}>
          <SearchField
            onSearch={(value) => handleSearch(value)}
            endInputAdornment={
              filteredNameResult && (
                <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
                  <Typography variant="small" noWrap>
                    {filteredNameResult.length} {filteredNameResult.length === 1 ? 'Result' : 'Results'}
                  </Typography>

                  <ActiveFilter
                    data={filter}
                    onChange={(data) =>
                      setFilter((prevFilter) => {
                        return {
                          ...prevFilter,
                          ...data,
                        };
                      })
                    }
                    onClear={handleClear}
                  />
                </Stack>
              )
            }
          />
          {!filteredNameResult && nameResultsIsFetching && <PageLoader isLoading={true} />}

          {!filteredNameResult && !nameResultsIsFetching && <AbnLookupDescription />}

          {!nameResultsIsFetching && filteredNameResult && (
            <AbnLookupTable
              nameResults={filteredNameResult ?? []}
              selected={seletedAbn}
              onSelect={(value) => setSeletedAbn(value)}
            />
          )}
        </Stack>

        {searchBusinessEntityData && (
          <Stack spacing={2} sx={(theme) => ({ flex: 1, mt: { sx: 0, md: theme.spacing(-4.2) } })}>
            <Typography variant="h4" color={'text.primary'}>
              Business Details
            </Typography>

            {businessEntityIsFetching && <PageLoader isLoading={true} />}

            {!businessEntityIsFetching && !searchBusinessEntityData && (
              <Typography variant="h6" color={'text.secondary'}>
                No ABN Selected.
              </Typography>
            )}

            {!businessEntityIsFetching && searchBusinessEntityData && (
              <AbnLookupTab businessEntity={searchBusinessEntityData} />
            )}
          </Stack>
        )}
      </Stack>
    </PageContainer>
  );
};
