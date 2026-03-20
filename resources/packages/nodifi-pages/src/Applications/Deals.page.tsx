import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import { Box, IconButton, Stack, Tooltip } from '@mui/material';
import { CrmDealsEnumDealListView, TypeOfCrmDealsEnumDealListView } from '@nodifi/types';
import {
  DealsContent,
  dealsFilterSerializer,
  DealsFilterSidebar,
  dealsQueryState,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  parseAsDealListView,
  useApiValidationErrors,
  useApplicationsInfinite,
  useDebounce,
  useSortingState,
  type DealsFilterErrors,
  type ViewOption,
} from '@nodifi/ui';
import { type VisibilityState } from '@tanstack/react-table';
import { useQueryState, useQueryStates } from 'nuqs';
import { useCallback, useState } from 'react';

const dealsViewOptions: ViewOption<TypeOfCrmDealsEnumDealListView>[] = [
  { value: CrmDealsEnumDealListView.RecentlyViewed, label: 'Recently Viewed' },
  { value: CrmDealsEnumDealListView.All, label: 'All' },
  { value: CrmDealsEnumDealListView.MyOpenDeals, label: 'My Open Deals' },
  { value: CrmDealsEnumDealListView.MyNew, label: 'My New' },
  { value: CrmDealsEnumDealListView.MyReview, label: 'My Review' },
  { value: CrmDealsEnumDealListView.MySubmitted, label: 'My Submitted' },
  { value: CrmDealsEnumDealListView.MyApproved, label: 'My Approved' },
  { value: CrmDealsEnumDealListView.MyCommitted, label: 'My Committed' },
  { value: CrmDealsEnumDealListView.MySettlements, label: 'My Settlements' },
];

const dealsColumnVisibility: Record<TypeOfCrmDealsEnumDealListView, VisibilityState> = {
  [CrmDealsEnumDealListView.RecentlyViewed]: {
    owner_name: false,
    product: false,
    stage: false,
    updatedAt: false,
    numberOfAttempts: false,
    enquiryAmount_value: false,
    leadPurpose: false,
    totalCommissionExGst_value: false,
    settlementDate: false,
  },
  [CrmDealsEnumDealListView.All]: {
    product: false,
    stage: false,
    createdAt: false,
    numberOfAttempts: false,
    enquiryAmount_value: false,
    leadPurpose: false,
    totalCommissionExGst_value: false,
    settlementDate: false,
  },
  [CrmDealsEnumDealListView.MyOpenDeals]: {
    owner_name: false,
    product: false,
    stage: false,
    requiredLoanAmount_value: false,
    updatedAt: false,
    numberOfAttempts: false,
    enquiryAmount_value: false,
    leadPurpose: false,
    totalCommissionExGst_value: false,
    settlementDate: false,
  },
  [CrmDealsEnumDealListView.MyNew]: {
    owner_name: false,
    product: false,

    status: false,
    lender: false,
    requiredLoanAmount_value: false,
    totalCommissionExGst_value: false,
    settlementDate: false,
  },
  [CrmDealsEnumDealListView.MyReview]: {
    owner_name: false,
    product: false,

    status: false,
    lender: false,
    numberOfAttempts: false,
    requiredLoanAmount_value: false,
    state: false,
    totalCommissionExGst_value: false,
    settlementDate: false,
  },
  [CrmDealsEnumDealListView.MySubmitted]: {
    owner_name: false,
    product: false,

    status: false,
    state: false,
    createdAt: false,
    numberOfAttempts: false,
    enquiryAmount_value: false,
    leadPurpose: false,
    totalCommissionExGst_value: false,
    settlementDate: false,
  },
  [CrmDealsEnumDealListView.MyApproved]: {
    owner_name: false,
    product: false,

    status: false,
    numberOfAttempts: false,
    enquiryAmount_value: false,
    leadPurpose: false,
    state: false,
    createdAt: false,
    totalCommissionExGst_value: false,
    settlementDate: false,
  },
  [CrmDealsEnumDealListView.MyCommitted]: {
    owner_name: false,
    product: false,

    status: false,
    numberOfAttempts: false,
    enquiryAmount_value: false,
    leadPurpose: false,
    state: false,
    createdAt: false,
    totalCommissionExGst_value: false,
    settlementDate: false,
  },
  [CrmDealsEnumDealListView.MySettlements]: {
    owner_name: false,
    product: false,

    stage: false,
    numberOfAttempts: false,
    enquiryAmount_value: false,
    requiredLoanAmount_value: false,
    updatedAt: false,
    leadPurpose: false,
    state: false,
    createdAt: false,
  },
};

const Deals = () => {
  const [isFilterSidebarOpen, setIsFilterSidebarOpen] = useState(false);
  const [view, setView] = useQueryState(
    'view',
    parseAsDealListView.withDefault(CrmDealsEnumDealListView.RecentlyViewed)
  );
  const [filters, setFilters] = useQueryStates(dealsQueryState);

  const debouncedFilters = useDebounce(filters, 400);

  const { sorting, onSortingChange } = useSortingState(filters.sort, filters.order, setFilters);

  const isMyView =
    view === CrmDealsEnumDealListView.MyOpenDeals ||
    view === CrmDealsEnumDealListView.MyNew ||
    view === CrmDealsEnumDealListView.MyReview ||
    view === CrmDealsEnumDealListView.MySubmitted ||
    view === CrmDealsEnumDealListView.MyApproved ||
    view === CrmDealsEnumDealListView.MyCommitted ||
    view === CrmDealsEnumDealListView.MySettlements;
  const columnVisibility = dealsColumnVisibility[view] ?? {};

  const handleViewChange = useCallback(
    (newView: TypeOfCrmDealsEnumDealListView) => {
      setView(newView);
      if (
        newView === CrmDealsEnumDealListView.MyOpenDeals ||
        newView === CrmDealsEnumDealListView.MyNew ||
        newView === CrmDealsEnumDealListView.MyReview ||
        newView === CrmDealsEnumDealListView.MySubmitted ||
        newView === CrmDealsEnumDealListView.MyApproved ||
        newView === CrmDealsEnumDealListView.MyCommitted ||
        newView === CrmDealsEnumDealListView.MySettlements
      ) {
        setIsFilterSidebarOpen(false);
        setFilters({
          ownerUserFilter: null,
          product: null,
          lenders: null,
          statuses: null,
          dateFrom: null,
          dateTo: null,
        });
      }
    },
    [setView, setFilters]
  );

  const { items, total, fetchNextPage, hasNextPage, isPending, isFetchingNextPage, isFetching, error } =
    useApplicationsInfinite({
      filters: dealsFilterSerializer(debouncedFilters),
      rowsPerPage: 100,
      view,
    });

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
                !isMyView ? (
                  <Stack direction={'row'} spacing={1}>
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
            <DealsContent
              data={items}
              total={total}
              isPending={isPending}
              isFetching={isFetching}
              isFetchingNextPage={isFetchingNextPage}
              hasNextPage={hasNextPage ?? false}
              fetchNextPage={fetchNextPage}
              searchable
              view={view}
              onViewChange={handleViewChange}
              viewOptions={dealsViewOptions}
              columnVisibility={columnVisibility}
              searchTerm={filters.filter ?? ''}
              onSearchChange={(value) => setFilters({ filter: value || null })}
              sorting={sorting}
              onSortingChange={onSortingChange}
            />
          </PageContent>
        </Stack>

        {!isMyView && (
          <DealsFilterSidebar
            isOpen={isFilterSidebarOpen}
            onOpenChange={setIsFilterSidebarOpen}
            errors={filterErrors}
          />
        )}
      </Stack>
    </PageContainer>
  );
};

export default Deals;
