import { Divider, Stack, Typography } from '@mui/material';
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
import { endOfDay, format, startOfMonth } from 'date-fns';
import { useQueryStates } from 'nuqs';
import { useMemo, useState } from 'react';
import { useNavigate } from 'react-router';
import { dashboardConfig, dashboardSerializer } from './dashboardConfig';

const BrokerDashboard = () => {
  const [startDate, setStartDate] = useState<Date | null>(startOfMonth(new Date()));
  const [endDate, setEndDate] = useState<Date | null>(endOfDay(new Date()));

  const navigate = useNavigate();
  const [filters, setFilters] = useQueryStates(dashboardConfig);

  const { data: currentUser } = useCurrentUser();

  const userIds = useMemo(() => (currentUser ? [currentUser.user.id] : []), [currentUser]);
  const enabled = useMemo(() => userIds.length > 0, [userIds]);

  const { data: activeDeals, isFetching } = useGetCrmDashboardActiveDeals({
    userIds,
    enabled,
  });

  const { data: conversionRates, isFetching: isFetchingConversionRates } = useGetCrmDashboardConversionRates({
    userIds,
    enabled,
  });

  const { data: dealOverview, isFetching: isFetchingDealOverview } = useGetCrmDashboardDealOverview({
    userIds,
    from: startDate && !isNaN(startDate.getTime()) ? format(startDate, DateFormat.YEAR_MONTH_DAY) : null,
    to: endDate && !isNaN(endDate.getTime()) ? format(endDate, DateFormat.YEAR_MONTH_DAY) : null,
    enabled,
  });

  const { data: pipelineSettlementAggregates, isFetching: isFetchingPipelineSettlementAggregates } =
    useGetPipelineSettlementAggregates({
      brokers: currentUser ? [currentUser.user] : [],
      lastMonth: filters.lastMonth ?? false,
      enabled,
    });

  const { data: pipelineNotSettledAggregates, isFetching: isFetchingPipelineNotSettledAggregates } =
    useGetPipelineNotSettledAggregates({
      brokers: currentUser ? [currentUser.user] : [],
      lastMonth: filters.lastMonth ?? false,
      enabled,
    });

  const { data: financialYear, isFetching: isFetchingFinancialYear } = useGetCrmDashboardFinancialYear({
    userIds,
    enabled,
  });

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
        <PageTitle
          title="Broker Dashboard"
          subtitle={
            <Typography variant={'h3'} mt={1}>
              {currentUser?.user.firstName}
            </Typography>
          }
        />
      </PageHeader>

      <PageContent gap={4}>
        <Stack spacing={3}>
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

          <Divider sx={{ mx: 1, my: 2 }} />

          <PipelineSection
            settlements={pipelineSettlementAggregates}
            isSettlementsLoading={isFetchingPipelineSettlementAggregates}
            onViewMoreSettlements={() =>
              navigate({
                pathname: paths.dashboard.broker.pipelineSettlements.href(),
                search: dashboardSerializer(filters),
              })
            }
            projected={pipelineNotSettledAggregates}
            isNotSettledLoading={isFetchingPipelineNotSettledAggregates}
            onViewMoreNotSettled={() =>
              navigate({
                pathname: paths.dashboard.broker.pipelineNotSettled.href(),
                search: dashboardSerializer(filters),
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

export default BrokerDashboard;
