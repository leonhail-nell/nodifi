import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import { IconButton, Stack, Tooltip } from '@mui/material';
import { CrmEnumsListViewOption, TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import {
  DealsContent,
  dealsFilterSerializer,
  DealsFilterSidebar,
  dealsQueryState,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApiValidationErrors,
  useApplicationsInfinite,
  useDebounce,
  useSortingState,
  type DealsFilterErrors,
} from '@nodifi/ui';
import { useQueryStates } from 'nuqs';
import { useState } from 'react';

const Deals = () => {
  const [isFilterSidebarOpen, setIsFilterSidebarOpen] = useState(false);
  const [view, setView] = useState<TypeOfCrmEnumsListViewOption>(CrmEnumsListViewOption.RecentlyViewed);
  const [filters, setFilters] = useQueryStates(dealsQueryState);

  const debouncedFilters = useDebounce(filters, 400);

  const { sorting, onSortingChange } = useSortingState(filters.sort, filters.order, setFilters);

  const { items, total, fetchNextPage, hasNextPage, isPending, isFetchingNextPage, isFetching, error } =
    useApplicationsInfinite({
      filters: dealsFilterSerializer(debouncedFilters),
      rowsPerPage: 100,
      view,
    });

  const filterErrors = useApiValidationErrors<DealsFilterErrors>(error);

  return (
    <PageContainer size={false}>
      <Stack direction={'row'} sx={{ height: '100%', width: '100%' }}>
        <Stack flex={1} minWidth={0} minHeight={0}>
          <PageHeader paddingX={{ xs: 1, sm: 2 }}>
            <PageTitle
              title={'Deals'}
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
                  <Tooltip title={isFilterSidebarOpen ? 'Hide Filters' : 'Show Filters'} placement={'top'}>
                    <IconButton
                      color={'success'}
                      onClick={() => setIsFilterSidebarOpen(!isFilterSidebarOpen)}
                      sx={
                        isFilterSidebarOpen
                          ? {
                              backgroundColor: 'success.main',
                              color: 'success.contrastText',
                              '&:hover': {
                                backgroundColor: 'success.dark',
                              },
                            }
                          : undefined
                      }
                    >
                      <FilterListOutlined />
                    </IconButton>
                  </Tooltip>
                </Stack>
              }
            />
          </PageHeader>

          <PageContent minHeight={0} overflow={'hidden'} paddingBottom={0}>
            <DealsContent
              data={items}
              total={total}
              isPending={isPending}
              isFetching={isFetching}
              isFetchingNextPage={isFetchingNextPage}
              hasNextPage={hasNextPage ?? false}
              fetchNextPage={fetchNextPage}
              searchable
              view={view}
              onViewChange={setView}
              searchTerm={filters.filter ?? ''}
              onSearchChange={(value) => setFilters({ filter: value || null })}
              sorting={sorting}
              onSortingChange={onSortingChange}
            />
          </PageContent>
        </Stack>

        <DealsFilterSidebar isOpen={isFilterSidebarOpen} onOpenChange={setIsFilterSidebarOpen} errors={filterErrors} />
      </Stack>
    </PageContainer>
  );
};

export default Deals;
