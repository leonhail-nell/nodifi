import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import { IconButton, Stack, Tooltip } from '@mui/material';
import {
  individualsFilterSerializer,
  IndividualsFilterSidebar,
  IndividualsList,
  individualsQueryState,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApiValidationErrors,
  useDebounce,
  useIndividualsInfinite,
  type IndividualsFilterErrors,
} from '@nodifi/ui';
import { type SortingState } from '@tanstack/react-table';
import { useQueryStates } from 'nuqs';
import { useCallback, useMemo, useState } from 'react';

const Individuals = () => {
  const [isFilterSidebarOpen, setIsFilterSidebarOpen] = useState(false);
  const [filters, setFilters] = useQueryStates(individualsQueryState);

  const debouncedFilters = useDebounce(filters, 400);

  const { items, total, fetchNextPage, hasNextPage, isPending, isFetchingNextPage, error } = useIndividualsInfinite({
    filters: individualsFilterSerializer(debouncedFilters),
    rowsPerPage: 50,
  });

  const filterErrors = useApiValidationErrors<IndividualsFilterErrors>(error);

  const sorting: SortingState = useMemo(() => {
    if (!filters.sort || !filters.order) {
      return [];
    }

    return [{ id: filters.sort, desc: filters.order === 'desc' }];
  }, [filters.sort, filters.order]);

  // Convert TanStack SortingState back to nuqs sort state
  const handleSortingChange = useCallback(
    (updaterOrValue: SortingState | ((prev: SortingState) => SortingState)) => {
      const newSorting = typeof updaterOrValue === 'function' ? updaterOrValue(sorting) : updaterOrValue;

      if (newSorting.length === 0) {
        setFilters({ sort: null, order: null });
      } else {
        setFilters({
          sort: newSorting[0].id,
          order: newSorting[0].desc ? 'desc' : 'asc',
        });
      }
    },
    [sorting, setFilters]
  );

  return (
    <PageContainer size={false}>
      <Stack direction={'row'} sx={{ height: '100%', width: '100%' }}>
        <Stack flex={1} minWidth={0} minHeight={0}>
          <PageHeader paddingX={{ xs: 1, sm: 2 }}>
            <PageTitle
              title={'Individuals'}
              variant={'flexible'}
              endAdornment={
                <Stack direction={'row'} spacing={1}>
                  {/* TODO: Implement export feature */}
                  {/* <Tooltip title={'Export'} placement={'top'}>
                    <IconButton color={'success'}>
                      <IosShareOutlined />
                    </IconButton>
                  </Tooltip> */}
                  {/* TODO: Implements column filtering */}
                  {/* <Tooltip title={'Columns'} placement={'top'}>
                    <IconButton color={'success'}>
                      <ViewColumnOutlined />
                    </IconButton>
                  </Tooltip> */}
                  <Tooltip title={'Show Filters'} placement={'top'}>
                    <IconButton color={'success'} onClick={() => setIsFilterSidebarOpen(!isFilterSidebarOpen)}>
                      <FilterListOutlined />
                    </IconButton>
                  </Tooltip>
                </Stack>
              }
            />
          </PageHeader>

          <PageContent minHeight={0} overflow={'hidden'} paddingBottom={0}>
            <IndividualsList
              individuals={items}
              total={total}
              isPending={isPending}
              isFetchingNextPage={isFetchingNextPage}
              hasNextPage={hasNextPage ?? false}
              fetchNextPage={fetchNextPage}
              searchTerm={filters.filter ?? ''}
              onSearchChange={(value) => setFilters({ filter: value || null })}
              sorting={sorting}
              onSortingChange={handleSortingChange}
            />
          </PageContent>
        </Stack>

        <IndividualsFilterSidebar
          isOpen={isFilterSidebarOpen}
          onOpenChange={setIsFilterSidebarOpen}
          errors={filterErrors}
        />
      </Stack>
    </PageContainer>
  );
};

export default Individuals;
