import { Divider, Stack } from '@mui/material';
import TextField from '@mui/material/TextField';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  ConversionRatesSection,
  DateFormat,
  DealOverviewSection,
  FinancialYearSection,
  LayoutGrid,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PipelineSection,
  StatCard,
  useCurrentUser,
  useGetCrmDashboardActiveDeals,
  useGetCrmDashboardConversionRates,
  useGetCrmDashboardDealOverview,
  useGetCrmDashboardFinancialYear,
  useGetPipelineNotSettledAggregates,
  useGetPipelineSettlementAggregates,
} from '@nodifi/ui';
import { MultipleAccessibleUsersField } from '@nodifi/ui/src/components/Forms/MultipleAccessibleUsersField.component';
import { endOfDay, format, startOfMonth } from 'date-fns';
import { useQueryStates } from 'nuqs';
import { useMemo, useState } from 'react';
import { useNavigate } from 'react-router';
import {
  businessDashboardConfig,
  businessDashboardSerializer,
  filterOptionToUser,
  userToFilterOption,
} from './businessDashboard.config';

const BusinessDashboard = () => {
  const navigate = useNavigate();
  const [filters, setFilters] = useQueryStates(businessDashboardConfig);
  const { data: currentUser, isFetching: isFetchingUser } = useCurrentUser();

  const selectedBrokers = (filters.brokers ?? []).map(filterOptionToUser);
  const [startDate, setStartDate] = useState<Date | null>(startOfMonth(new Date()));
  const [endDate, setEndDate] = useState<Date | null>(endOfDay(new Date()));

  const userIds = useMemo(() => selectedBrokers.map((o) => o.id), [selectedBrokers]);

  const { data: activeDeals, isFetching } = useGetCrmDashboardActiveDeals({ userIds });

  const { data: conversionRates, isFetching: isFetchingConversionRates } = useGetCrmDashboardConversionRates({
    userIds,
  });

  const { data: dealOverview, isFetching: isFetchingDealOverview } = useGetCrmDashboardDealOverview({
    userIds,
    from: startDate && !isNaN(startDate.getTime()) ? format(startDate, DateFormat.YEAR_MONTH_DAY) : null,
    to: endDate && !isNaN(endDate.getTime()) ? format(endDate, DateFormat.YEAR_MONTH_DAY) : null,
  });

  const { data: pipelineSettlementAggregates, isFetching: isFetchingPipelineSettlementAggregates } =
    useGetPipelineSettlementAggregates({
      brokers: selectedBrokers,
      lastMonth: filters.lastMonth ?? false,
    });

  const { data: pipelineNotSettledAggregates, isFetching: isFetchingPipelineNotSettledAggregates } =
    useGetPipelineNotSettledAggregates({
      brokers: selectedBrokers,
      lastMonth: filters.lastMonth ?? false,
    });

  const { data: financialYear, isFetching: isFetchingFinancialYear } = useGetCrmDashboardFinancialYear({ userIds });

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
        <PageTitle title="Business Dashboard" />
      </PageHeader>

      <PageContent gap={4} isLoading={isFetchingUser}>
        <Stack spacing={3}>
          <MultipleAccessibleUsersField
            groupId={currentUser?.user.defaultGroup?.id}
            defaultSelectedUsers={selectedBrokers}
            onChange={(_, users) => setFilters({ brokers: users.map(userToFilterOption) })}
            canOwnApplications
            renderInput={(params) => <TextField placeholder="Filter by broker..." {...params} />}
          />

          <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
            <StatCard
              title="Active Deals"
              format="number"
              isLoading={isFetching}
              data={activeDeals}
              value={activeDeals?.series[0]?.total}
            />
          </LayoutGrid>

          <ConversionRatesSection isLoading={isFetchingConversionRates} data={conversionRates} />

          <Divider sx={{ mx: 1, my: 2 }} />

          <DealOverviewSection
            isLoading={isFetchingDealOverview}
            data={dealOverview}
            startDate={startDate}
            endDate={endDate}
            onStartDateChange={setStartDate}
            onEndDateChange={setEndDate}
          />

          <PipelineSection
            settlements={pipelineSettlementAggregates}
            isSettlementsLoading={isFetchingPipelineSettlementAggregates}
            onViewMoreSettlements={() =>
              navigate({
                pathname: paths.dashboard.business.pipelineSettlements.href(),
                search: businessDashboardSerializer(filters),
              })
            }
            projected={pipelineNotSettledAggregates}
            isNotSettledLoading={isFetchingPipelineNotSettledAggregates}
            onViewMoreNotSettled={() =>
              navigate({
                pathname: paths.dashboard.business.pipelineNotSettled.href(),
                search: businessDashboardSerializer(filters),
              })
            }
            lastMonth={filters.lastMonth ?? false}
            onLastMonthChange={(value) => setFilters({ lastMonth: value || null })}
          />

          <FinancialYearSection isLoading={isFetchingFinancialYear} data={financialYear} />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default BusinessDashboard;
