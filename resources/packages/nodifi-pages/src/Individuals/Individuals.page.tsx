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
import { useQueryStates } from 'nuqs';
import { useMemo, useState } from 'react';

const Individuals = () => {
  const [isFilterSidebarOpen, setIsFilterSidebarOpen] = useState(false);
  const [filters, setFilters] = useQueryStates(individualsQueryState);

  const debouncedFilters = useDebounce(filters, 400);

  const {
    data: individualsData,
    fetchNextPage,
    hasNextPage,
    isPending,
    isFetchingNextPage,
    error,
  } = useIndividualsInfinite({
    filters: individualsFilterSerializer(debouncedFilters),
    rowsPerPage: 20,
  });

  const flattenedIndividuals = useMemo(() => {
    return individualsData?.pages.flatMap((page) => page.data) ?? [];
  }, [individualsData?.pages]);

  const total = individualsData?.pages[0]?.meta?.total ?? 0;

  const filterErrors = useApiValidationErrors<IndividualsFilterErrors>(error);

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
              individuals={flattenedIndividuals}
              total={total}
              isPending={isPending}
              isFetchingNextPage={isFetchingNextPage}
              hasNextPage={hasNextPage ?? false}
              fetchNextPage={fetchNextPage}
              searchTerm={filters.filter ?? ''}
              onSearchChange={(value) => setFilters({ filter: value || null })}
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
