import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import { IconButton, Stack, Tooltip } from '@mui/material';
import {
  GroupsContent,
  groupsFilterSerializer,
  GroupsFilterSidebar,
  groupsQueryState,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApiValidationErrors,
  useDebounce,
  useGroupsInfinite,
  type GroupsFilterErrors,
} from '@nodifi/ui';
import { useQueryStates } from 'nuqs';
import { useMemo, useState } from 'react';

const Groups = () => {
  const [isFilterSidebarOpen, setIsFilterSidebarOpen] = useState(false);
  const [filters, setFilters] = useQueryStates(groupsQueryState);

  const debouncedFilters = useDebounce(filters, 400);

  const {
    data: groupsData,
    fetchNextPage,
    hasNextPage,
    isPending,
    isFetchingNextPage,
    isFetching,
    error,
  } = useGroupsInfinite({
    filters: groupsFilterSerializer(debouncedFilters),
    rowsPerPage: 20,
  });

  const flattenedGroups = useMemo(() => {
    return groupsData?.pages.flatMap((page) => page.data) ?? [];
  }, [groupsData?.pages]);

  const total = groupsData?.pages[0]?.meta?.total ?? 0;

  const filterErrors = useApiValidationErrors<GroupsFilterErrors>(error);

  return (
    <PageContainer size={false}>
      <Stack direction={'row'} sx={{ height: '100%', width: '100%' }}>
        <Stack flex={1} minWidth={0} minHeight={0}>
          <PageHeader paddingX={{ xs: 1, sm: 2 }}>
            <PageTitle
              title={'Groups'}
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
            <GroupsContent
              data={flattenedGroups}
              total={total}
              isPending={isPending}
              isFetching={isFetching}
              isFetchingNextPage={isFetchingNextPage}
              hasNextPage={hasNextPage ?? false}
              fetchNextPage={fetchNextPage}
              searchable
              searchTerm={filters.filter ?? ''}
              onSearchChange={(value) => setFilters({ filter: value || null })}
            />
          </PageContent>
        </Stack>

        <GroupsFilterSidebar isOpen={isFilterSidebarOpen} onOpenChange={setIsFilterSidebarOpen} errors={filterErrors} />
      </Stack>
    </PageContainer>
  );
};

export default Groups;
