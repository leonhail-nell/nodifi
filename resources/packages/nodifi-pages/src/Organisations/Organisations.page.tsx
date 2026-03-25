import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import { IconButton, Stack, Tooltip } from '@mui/material';
import { CrmEnumsListViewOption, TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import {
  OrganisationsContent,
  organisationsFilterSerializer,
  OrganisationsFilterSidebar,
  organisationsQueryState,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  parseAsViewOption,
  useApiValidationErrors,
  useDebounce,
  useOrganisationsInfinite,
  useSortingState,
  type OrganisationsFilterErrors,
} from '@nodifi/ui';
import { type VisibilityState } from '@tanstack/react-table';
import { useQueryState, useQueryStates } from 'nuqs';
import { useCallback, useState } from 'react';

const organisationsColumnVisibility: Partial<Record<TypeOfCrmEnumsListViewOption, VisibilityState>> = {
  [CrmEnumsListViewOption.RecentlyViewed]: {
    ownerName: false,
    introducerCategory: false,
    state: false,
    type: false,
    createdAt: false,
    updatedAt: false,
  },
  [CrmEnumsListViewOption.All]: {
    introducerCategory: false,
    state: false,
    type: false,
    createdAt: false,
    updatedAt: false,
  },
  [CrmEnumsListViewOption.AllIntroducers]: {
    primaryContacts: false,
    type: false,
    createdAt: false,
    updatedAt: false,
  },
};

const Organisations = () => {
  const [isFilterSidebarOpen, setIsFilterSidebarOpen] = useState(false);
  const [filters, setFilters] = useQueryStates(organisationsQueryState);
  const [view, setView] = useQueryState('view', parseAsViewOption.withDefault(CrmEnumsListViewOption.RecentlyViewed));

  const debouncedFilters = useDebounce(filters, 400);

  const { items, total, fetchNextPage, hasNextPage, isPending, isFetchingNextPage, isFetching, error } =
    useOrganisationsInfinite({
      filters: organisationsFilterSerializer(debouncedFilters),
      rowsPerPage: 50,
      view,
    });

  const filterErrors = useApiValidationErrors<OrganisationsFilterErrors>(error);

  const { sorting, onSortingChange } = useSortingState(filters.sort, filters.order, setFilters);

  const handleViewChange = useCallback(
    (newView: TypeOfCrmEnumsListViewOption) => {
      setView(newView);

      if (newView === CrmEnumsListViewOption.All) {
        setFilters({ sort: 'name', order: 'asc' });
      }

      if (newView === CrmEnumsListViewOption.AllIntroducers) {
        setIsFilterSidebarOpen(false);
        setFilters({ createdFrom: null, createdTo: null, showArchived: null, sort: 'name', order: 'asc' });
      }
    },
    [setView, setIsFilterSidebarOpen, setFilters]
  );

  return (
    <PageContainer size={false}>
      <Stack direction={'row'} sx={{ height: '100%', width: '100%' }}>
        <Stack flex={1} minWidth={0} minHeight={0}>
          <PageHeader paddingX={{ xs: 1, sm: 2 }}>
            <PageTitle
              title={'Organisations'}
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
              }
            />
          </PageHeader>

          <PageContent minHeight={0} overflow={'hidden'} paddingBottom={0}>
            <OrganisationsContent
              data={items}
              total={total}
              isPending={isPending}
              isFetching={isFetching}
              isFetchingNextPage={isFetchingNextPage}
              hasNextPage={hasNextPage ?? false}
              fetchNextPage={fetchNextPage}
              searchable
              searchTerm={filters.filter ?? ''}
              onSearchChange={(value) => setFilters({ filter: value || null })}
              sorting={sorting}
              onSortingChange={onSortingChange}
              view={view}
              onViewChange={handleViewChange}
              columnVisibility={organisationsColumnVisibility[view]}
            />
          </PageContent>
        </Stack>

        <OrganisationsFilterSidebar
          isOpen={isFilterSidebarOpen}
          onOpenChange={setIsFilterSidebarOpen}
          errors={filterErrors}
        />
      </Stack>
    </PageContainer>
  );
};

export default Organisations;
