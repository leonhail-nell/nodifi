import {
  AbnLookupDescription,
  AbnLookupSort,
  AbnLookupTab,
  AbnLookupTable,
  ActiveFilter,
  SearchField,
} from '@/components';
import {
  abnTableData,
  defaultFilter,
  filterEnumsAbrEntityStatusFilter,
  filterEnumsAuStateFilter,
  sortOption,
} from '@/constants';
import { useAbnNameSearch, useAbnSearch, useDebounce } from '@/hooks';
import { Filter, TypeofAbnTableData } from '@/types';
import { ParseNameSearchResultsInterface, parseNameSearchResults } from '@/utils';
import { Sort, Straight } from '@mui/icons-material';
import { Box, CircularProgress, Grid, IconButton, Stack, Typography } from '@mui/material';
import { isEmpty } from 'lodash';
import { ReactElement, useCallback, useMemo, useState } from 'react';

export const AbnLookup = (): ReactElement => {
  const [sort, setSort] = useState<TypeofAbnTableData>(abnTableData.name);
  const [searchTerm, setSearchTerm] = useState<string>('');
  const [seletedAbn, setSeletedAbn] = useState<string>('');
  const [ascOrder, setAscOrder] = useState(true);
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
        .sort((a, b) => {
          return ascOrder
            ? a[sort as keyof ParseNameSearchResultsInterface].localeCompare(
                b[sort as keyof ParseNameSearchResultsInterface]
              )
            : b[sort as keyof ParseNameSearchResultsInterface].localeCompare(
                a[sort as keyof ParseNameSearchResultsInterface]
              );
        }),
    [nameResults, filter, ascOrder, sort]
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
    <Box sx={{ flexGrow: 1 }}>
      <Grid container rowSpacing={2} columnSpacing={{ xs: 2, sm: 2, md: 3 }}>
        <Grid item sm={12} md={8}>
          <SearchField
            onSearch={(value) => handleSearch(value)}
            endInputAdornment={
              filteredNameResult ? (
                <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
                  <Box>
                    <Typography fontSize={12} sx={(theme) => ({ color: theme.palette.grey[500] })} noWrap>
                      {filteredNameResult.length} {filteredNameResult.length === 1 ? 'Result' : 'Results'}
                    </Typography>
                  </Box>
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
                  <IconButton
                    aria-label="sort"
                    size="small"
                    sx={{ borderRadius: '5px', height: '38px' }}
                    onClick={() => setAscOrder(!ascOrder)}
                  >
                    {ascOrder ? (
                      <div>
                        <Straight sx={{ width: '16px', rotate: '180deg', mr: '-5px' }} />
                        <Sort sx={{ width: '18px' }} />
                      </div>
                    ) : (
                      <div>
                        <Straight sx={{ width: '16px', mr: '-5px' }} />
                        <Sort sx={{ width: '18px' }} />
                      </div>
                    )}
                  </IconButton>
                  <AbnLookupSort
                    value={sort}
                    onChange={(value) => setSort(value as TypeofAbnTableData)}
                    items={sortOption}
                  />
                </Stack>
              ) : undefined
            }
          />
          {filteredNameResult ? (
            <AbnLookupTable
              nameResults={filteredNameResult ?? []}
              selected={seletedAbn}
              onSelect={(value) => setSeletedAbn(value)}
            />
          ) : nameResultsIsFetching ? (
            <Box sx={{ width: '100%', display: 'flex', justifyContent: 'center', alignItems: 'center', p: '20px' }}>
              <CircularProgress size={20} />
            </Box>
          ) : (
            <AbnLookupDescription />
          )}
        </Grid>
        {debouncedSearchTerm !== '' && (
          <Grid item sm={12} md={4}>
            <Box sx={{ mb: 1, mt: '8px' }}>
              <Typography variant="h4" sx={{ fontWeight: 600 }}>
                Business Details
              </Typography>
            </Box>
            {searchBusinessEntityData ? (
              <AbnLookupTab businessEntity={searchBusinessEntityData ?? []} />
            ) : businessEntityIsFetching ? (
              <Box sx={{ width: '100%', py: '20px' }}>
                <CircularProgress size={20} />
              </Box>
            ) : (
              <Box sx={{ my: 3 }}>
                <Typography variant="h6">No ABN Selected.</Typography>
              </Box>
            )}
          </Grid>
        )}
      </Grid>
    </Box>
  );
};
