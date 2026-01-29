import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import { IconButton, Stack, Tooltip } from '@mui/material';
import {
  DealsContent,
  dealsFilterConfig,
  FilterSidebar,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useAccessibleUsers,
  useApiValidationErrors,
  useApplicationsInfinite,
  useFilterParams,
  useLenders,
  ViewOption,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { useSearchParams } from 'react-router';

const Deals = () => {
  const [isFilterSidebarOpen, setIsFilterSidebarOpen] = useState(false);
  const [view, setView] = useState<ViewOption>('recently_viewed');
  const { filters } = useFilterParams(dealsFilterConfig);
  const [searchParams, setSearchParams] = useSearchParams();

  const { data: usersData, isLoading: usersLoading } = useAccessibleUsers({
    canOwnApplications: true,
  });

  const { data: lendersData, isLoading: lendersLoading } = useLenders();

  const search = searchParams.get('search') || '';

  const updateSearch = useCallback(
    (newSearch: string) => {
      setSearchParams((prev) => {
        const next = new URLSearchParams(prev);
        if (newSearch) {
          next.set('search', newSearch);
        } else {
          next.delete('search');
        }
        return next;
      });
    },
    [setSearchParams]
  );

  const {
    data: applicationsData,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
    isFetching,
    error,
  } = useApplicationsInfinite({
    filters,
    search,
    rowsPerPage: 20,
    view,
  });

  const flattenedApplications = useMemo(() => {
    return applicationsData?.pages.flatMap((page) => page.data) ?? [];
  }, [applicationsData?.pages]);

  const total = applicationsData?.pages[0]?.meta?.total ?? 0;

  const filterErrors = useApiValidationErrors(error);

  const userOptions = useMemo(() => {
    if (!usersData?.data) return [];
    return usersData.data.map((user) => ({
      id: String(user.id),
      label: user.name || user.email,
    }));
  }, [usersData]);

  const lenderOptions = useMemo(() => {
    if (!lendersData) return [];
    return lendersData.map((lender) => ({
      id: lender.slug,
      label: lender.name,
    }));
  }, [lendersData]);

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
              isLoading={isFetching}
              isFetchingNextPage={isFetchingNextPage}
              hasNextPage={hasNextPage ?? false}
              fetchNextPage={fetchNextPage}
              searchTerm={search}
              onSearchChange={updateSearch}
              searchable
              view={view}
              onViewChange={setView}
            />
          </PageContent>
        </Stack>

        <FilterSidebar
          config={dealsFilterConfig}
          dynamicOptions={{
            assignedTo: userOptions,
            lender: lenderOptions,
          }}
          isLoading={{
            assignedTo: usersLoading,
            lender: lendersLoading,
          }}
          isOpen={isFilterSidebarOpen}
          onOpenChange={setIsFilterSidebarOpen}
          errors={filterErrors}
        />
      </Stack>
    </PageContainer>
  );
};

export default Deals;
