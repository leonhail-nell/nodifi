import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import { IconButton, Stack, Tooltip } from '@mui/material';
import { CrmEnumsListViewOption, TypeOfCrmEnumsListViewOption } from '@nodifi/types';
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
  useSortingState,
  type IndividualsFilterErrors,
} from '@nodifi/ui';
import { useQueryStates } from 'nuqs';
import { useState } from 'react';

const Individuals = () => {
  const [isFilterSidebarOpen, setIsFilterSidebarOpen] = useState(false);
  const [filters, setFilters] = useQueryStates(individualsQueryState);
  const [view, setView] = useState<TypeOfCrmEnumsListViewOption>(CrmEnumsListViewOption.RecentlyViewed);

  const debouncedFilters = useDebounce(filters, 400);

  const { items, total, fetchNextPage, hasNextPage, isPending, isFetchingNextPage, error } = useIndividualsInfinite({
    filters: individualsFilterSerializer(debouncedFilters),
    rowsPerPage: 50,
    view,
  });

  const filterErrors = useApiValidationErrors<IndividualsFilterErrors>(error);

  const { sorting, onSortingChange } = useSortingState(filters.sort, filters.order, setFilters);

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
              onSortingChange={onSortingChange}
              view={view}
              onViewChange={setView}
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
