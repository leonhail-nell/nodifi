import { Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { applications as applicationPaths } from '@nodifi/paths/shared/applications.paths';
import { individuals as individualsPaths } from '@nodifi/paths/shared/individuals.paths';
import {
  DateFormat,
  LenderLogo,
  NavigationBack,
  NodifiTable,
  NodifiTableSearch,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  useDebounce,
  useGetIndividualApplicationsInfinite,
  useGetIntroducerApplicationsInfinite,
  useSortingState,
  useValidatedParams,
} from '@nodifi/ui';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useQueryStates } from 'nuqs';
import { useCallback, useEffect, useMemo } from 'react';
import { useInView } from 'react-intersection-observer';
import { useNavigate, useParams } from 'react-router-dom';
import { applicationsFilterSerializer, applicationsQueryState } from './ApplicationsFilter.config';

const columnHelper = createColumnHelper<App.Crm.Data.Responses.ApplicationRowData>();

const Applications = () => {
  const { individual } = useValidatedParams(['individual']);
  const { introducer } = useParams();
  const [filters, setFilters] = useQueryStates(applicationsQueryState);
  const debouncedFilters = useDebounce(filters, 500);
  const navigate = useNavigate();
  const { ref: inViewRef, inView } = useInView();
  const { sorting, onSortingChange } = useSortingState(filters.sort, filters.order, setFilters);

  const individualApplications = useGetIndividualApplicationsInfinite({
    individual,
    filters: applicationsFilterSerializer(debouncedFilters),
    enabled: !introducer,
  });

  const introducerApplications = useGetIntroducerApplicationsInfinite({
    individual,
    introducer: introducer!,
    filters: applicationsFilterSerializer(debouncedFilters),
    enabled: !!introducer,
  });

  const {
    items: applications,
    isLoading: isApplicationsLoading,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
  } = introducer ? introducerApplications : individualApplications;

  const handleSearch = useCallback((term?: string) => setFilters({ filter: term }), [setFilters]);

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Data.Responses.ApplicationRowData, any>[]>(
    () => [
      columnHelper.accessor('enquiryReference', {
        header: 'Enquiry #',
        minSize: 100,
      }),
      columnHelper.accessor('description', {
        header: 'Description',
        minSize: 280,
        enableSorting: true,
      }),
      columnHelper.accessor('assignedTo', {
        header: 'Assigned To',
        minSize: 180,
      }),
      columnHelper.accessor('productType', {
        header: 'Product',
        size: 200,
        cell: ({ cell }) => t(cell.getValue(), { ns: 'applicationProductTypes' }),
      }),
      columnHelper.accessor('status', {
        header: 'Status',
        size: 100,
        enableSorting: true,
      }),
      columnHelper.accessor('lender', {
        header: 'Lender',
        size: 90,
        cell: (context) => (
          <Stack direction={'row'} alignItems={'center'}>
            <LenderLogo
              slug={context.getValue()?.toLowerCase()}
              name={context.getValue()}
              maxWidth={80}
              maxHeight={20}
              fallbackToOther={false}
            />
          </Stack>
        ),
        enableSorting: true,
      }),
      columnHelper.accessor('lastUpdated', {
        header: 'Last Updated',
        size: 150,
        enableSorting: true,
        cell: (context) => (
          <Typography variant="small" noWrap>
            {context.row.original.lastUpdated
              ? format(context.row.original.lastUpdated, DateFormat.DAY_MONTH_YEAR_TIME)
              : '-'}
          </Typography>
        ),
      }),
    ],
    []
  );

  useEffect(() => {
    if (inView && hasNextPage && !isFetchingNextPage) {
      fetchNextPage();
    }
  }, [inView, hasNextPage, isFetchingNextPage, fetchNextPage]);

  if (isApplicationsLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={false}>
      <PageHeader paddingX={{ xs: 1, sm: 2 }}>
        <PageTitle
          variant={'flexible'}
          startAdornment={
            <NavigationBack
              title={'Back'}
              to={
                introducer
                  ? individualsPaths.individuals.individual.introducer.introducer.href(individual, introducer)
                  : individualsPaths.individuals.individual.home.href(individual)
              }
            />
          }
          title={'Applications'}
        />
      </PageHeader>
      <PageContent>
        <NodifiTableSearch
          searchTerm={filters.filter ?? ''}
          onChange={(value) => setFilters({ filter: value })}
          onSearch={handleSearch}
          enableViews={false}
        />
        <NodifiTable
          slotProps={{
            tableProps: {
              'data-testid': 'applications-table',
            },
          }}
          data={applications}
          columns={columns}
          sortingConfig={{
            sorting,
            onSortingChange,
          }}
          isLoading={isApplicationsLoading}
          isFetchingNextPage={isFetchingNextPage}
          onScrollEnd={hasNextPage ? inViewRef : undefined}
          rowConfig={{
            onClickRow: (row) => navigate(applicationPaths.applications.application.summary.href(row.guid)),
          }}
        />
      </PageContent>
    </PageContainer>
  );
};

export default Applications;
