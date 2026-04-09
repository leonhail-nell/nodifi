import { Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { applications as applicationPaths } from '@nodifi/paths/shared/applications.paths';
import { organisations as organisationsPaths } from '@nodifi/paths/shared/organisations.paths';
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
  useGetOrganisationApplicationsInfinite,
  useGetOrganisationIntroducerApplicationsInfinite,
  useRouteMatch,
  useSortingState,
  useValidatedParams,
} from '@nodifi/ui';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useQueryStates } from 'nuqs';
import { useCallback, useEffect, useMemo } from 'react';
import { useInView } from 'react-intersection-observer';
import { useNavigate } from 'react-router-dom';
import { applicationsFilterSerializer, applicationsQueryState } from './ApplicationsFilter.config';

const columnHelper = createColumnHelper<App.Crm.Data.Responses.ApplicationRowData>();

const Applications = () => {
  const { organisation } = useValidatedParams(['organisation']);
  const { routeMatch: introducerApplicationsRoute } = useRouteMatch([
    organisationsPaths.organisations.organisation.introducer.path,
  ]);
  const [filters, setFilters] = useQueryStates(applicationsQueryState);
  const debouncedFilters = useDebounce(filters, 500);
  const navigate = useNavigate();
  const { ref: inViewRef, inView } = useInView();
  const { sorting, onSortingChange } = useSortingState(filters.sort, filters.order, setFilters);

  const organisationApplications = useGetOrganisationApplicationsInfinite({
    organisation,
    filters: applicationsFilterSerializer(debouncedFilters),
    enabled: !introducerApplicationsRoute,
  });

  const introducerApplications = useGetOrganisationIntroducerApplicationsInfinite({
    organisation,
    filters: applicationsFilterSerializer(debouncedFilters),
    enabled: !!introducerApplicationsRoute,
  });

  const {
    items: applications,
    isLoading: isApplicationsLoading,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
  } = introducerApplicationsRoute ? introducerApplications : organisationApplications;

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
        enableSorting: true,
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
                introducerApplicationsRoute
                  ? organisationsPaths.organisations.organisation.introducer.href(organisation)
                  : organisationsPaths.organisations.organisation.home.href(organisation)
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
