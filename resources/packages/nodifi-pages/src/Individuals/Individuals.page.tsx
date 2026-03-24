import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import { Box, IconButton, Stack, Tooltip } from '@mui/material';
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
  parseAsViewOption,
  useApiValidationErrors,
  useDebounce,
  useIndividualsInfinite,
  useSortingState,
  type IndividualsFilterErrors,
} from '@nodifi/ui';
import { type VisibilityState } from '@tanstack/react-table';
import { useQueryState, useQueryStates } from 'nuqs';
import { useCallback, useState } from 'react';

const individualsColumnVisibility: Partial<Record<TypeOfCrmEnumsListViewOption, VisibilityState>> = {
  [CrmEnumsListViewOption.RecentlyViewed]: {
    introducerPhone: false,
    introducerEmail: false,
    organisationName: false,
    hasPortalAccess: false,
  },
  [CrmEnumsListViewOption.All]: {
    introducerPhone: false,
    introducerEmail: false,
    organisationName: false,
    hasPortalAccess: false,
  },
  [CrmEnumsListViewOption.AllIntroducers]: {
    phone: false,
    email: false,
    chips: false,
    isArchived: false,
  },
};

const Individuals = () => {
  const [isFilterSidebarOpen, setIsFilterSidebarOpen] = useState(false);
  const [filters, setFilters] = useQueryStates(individualsQueryState);
  const [view, setView] = useQueryState('view', parseAsViewOption.withDefault(CrmEnumsListViewOption.RecentlyViewed));

  const debouncedFilters = useDebounce(filters, 400);

  const { items, total, fetchNextPage, hasNextPage, isPending, isFetchingNextPage, error } = useIndividualsInfinite({
    filters: individualsFilterSerializer(debouncedFilters),
    rowsPerPage: 50,
    view,
  });

  const filterErrors = useApiValidationErrors<IndividualsFilterErrors>(error);

  const { sorting, onSortingChange } = useSortingState(filters.sort, filters.order, setFilters);

  const isAllIntroducersView = view === CrmEnumsListViewOption.AllIntroducers;
  const columnVisibility = individualsColumnVisibility[view] ?? {};

  const handleViewChange = useCallback(
    (newView: TypeOfCrmEnumsListViewOption) => {
      setView(newView);
      if (newView === CrmEnumsListViewOption.AllIntroducers) {
        setIsFilterSidebarOpen(false);
        setFilters({
          createdFrom: null,
          createdTo: null,
          showArchived: null,
        });
      }
    },
    [setView, setFilters]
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
                !isAllIntroducersView ? (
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
                            ? (theme) => ({
                                backgroundColor: theme.palette.success.lighter,
                                '.MuiSvgIcon-root': {
                                  fill: theme.palette.success.main,
                                },
                              })
                            : undefined
                        }
                      >
                        <FilterListOutlined />
                      </IconButton>
                    </Tooltip>
                  </Stack>
                ) : (
                  <Box sx={{ height: 40 }} />
                )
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
              onViewChange={handleViewChange}
              columnVisibility={columnVisibility}
            />
          </PageContent>
        </Stack>

        {!isAllIntroducersView && (
          <IndividualsFilterSidebar
            isOpen={isFilterSidebarOpen}
            onOpenChange={setIsFilterSidebarOpen}
            errors={filterErrors}
          />
        )}
      </Stack>
    </PageContainer>
  );
};

export default Individuals;
