import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import { IconButton, Stack, Tooltip } from '@mui/material';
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
  ViewOption,
  type DealsFilterErrors,
} from '@nodifi/ui';
import { useQueryStates } from 'nuqs';
import { useMemo, useState } from 'react';

const Deals = () => {
  const [isFilterSidebarOpen, setIsFilterSidebarOpen] = useState(false);
  const [view, setView] = useState<ViewOption>('recently_viewed');
  const [filters, setFilters] = useQueryStates(dealsQueryState);

  const debouncedFilters = useDebounce(filters, 400);

  const {
    data: applicationsData,
    fetchNextPage,
    hasNextPage,
    isPending,
    isFetchingNextPage,
    isFetching,
    error,
  } = useApplicationsInfinite({
    filters: dealsFilterSerializer(debouncedFilters),
    rowsPerPage: 20,
    view,
  });

  const flattenedApplications = useMemo(() => {
    return applicationsData?.pages.flatMap((page) => page.data) ?? [];
  }, [applicationsData?.pages]);

  const total = applicationsData?.pages[0]?.meta?.total ?? 0;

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
            <DealsContent
              data={flattenedApplications}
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
            />
          </PageContent>
        </Stack>

        <DealsFilterSidebar isOpen={isFilterSidebarOpen} onOpenChange={setIsFilterSidebarOpen} errors={filterErrors} />
      </Stack>
    </PageContainer>
  );
};

export default Deals;
