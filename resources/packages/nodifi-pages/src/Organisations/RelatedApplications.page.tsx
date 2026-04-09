import { Chip, Stack, Typography } from '@mui/material';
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
  useGetOrganisationRelatedApplicationsInfinite,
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

const columnHelper = createColumnHelper<App.Crm.Data.Responses.RelatedApplicationRowData>();

const RelatedApplications = () => {
  const { organisation } = useValidatedParams(['organisation']);
  const [filters, setFilters] = useQueryStates(applicationsQueryState);
  const debouncedFilters = useDebounce(filters, 500);
  const navigate = useNavigate();
  const { ref: inViewRef, inView } = useInView();
  const { sorting, onSortingChange } = useSortingState(filters.sort, filters.order, setFilters);

  const {
    items: applications,
    isLoading: isApplicationsLoading,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
  } = useGetOrganisationRelatedApplicationsInfinite({
    organisation,
    filters: applicationsFilterSerializer(debouncedFilters),
  });

  const handleSearch = useCallback((term?: string) => setFilters({ filter: term }), [setFilters]);

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Data.Responses.RelatedApplicationRowData, any>[]>(
    () => [
      columnHelper.accessor('roles', {
        header: 'Role Type',
        minSize: 180,
        cell: (context) => (
          <Stack direction={'row'} alignItems={'center'} spacing={1} useFlexGap flexWrap={'wrap'}>
            {context.getValue().map((value: string) => (
              <Chip key={value} label={value} variant="info" size="small" />
            ))}
          </Stack>
        ),
      }),
      columnHelper.accessor('enquiryReference', {
        header: 'Enquiry #',
        minSize: 120,
      }),
      columnHelper.accessor('applicant', {
        header: 'Applicant',
        minSize: 180,
        enableSorting: true,
      }),
      columnHelper.accessor('description', {
        header: 'Description',
        size: 200,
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
        size: 160,
        enableSorting: true,
        cell: (context) => (
          <Typography variant="small" noWrap>
            {context.row.original.lastUpdated
              ? format(new Date(context.row.original.lastUpdated), DateFormat.DAY_MONTH_YEAR_TIME)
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
            <NavigationBack title={'Back'} to={organisationsPaths.organisations.organisation.home.href(organisation)} />
          }
          title={'Related Applications'}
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
            onClickRow: (row) => navigate(applicationPaths.applications.application.summary.href(row.applicationGuid)),
          }}
        />
      </PageContent>
    </PageContainer>
  );
};

export default RelatedApplications;
