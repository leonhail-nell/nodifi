import { Autocomplete, Chip, Divider, Stack, TextField, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { CrmDashboardEnumsIntroducerFilterType, TypeOfCrmDashboardEnumsIntroducerFilterType } from '@nodifi/types';
import {
  ConversionRatesSection,
  DateFormat,
  DealOverviewSection,
  FinancialYearSection,
  IntroducerPipelineSection,
  LayoutGrid,
  LayoutGridItem,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StatCard,
  introducerDashboardConfig,
  introducerDashboardSerializer,
  useCurrentUser,
  useGetCrmDashboardActiveDeals,
  useGetCrmDashboardConversionRates,
  useGetCrmDashboardDealOverview,
  useGetCrmDashboardFinancialYear,
  useGetPipelineNotSettledIntroducerAggregates,
  useGetPipelineSettlementIntroducerAggregates,
  useIntroducerGroups,
} from '@nodifi/ui';
import { endOfDay, format, startOfMonth } from 'date-fns';
import { useQueryStates } from 'nuqs';
import { useMemo, useState } from 'react';
import { useNavigate } from 'react-router';

const IntroducerDashboard = () => {
  const navigate = useNavigate();
  const [filters, setFilters] = useQueryStates(introducerDashboardConfig);
  const { data: currentUser } = useCurrentUser();
  const isHubOwner = !!currentUser?.user?.defaultGroup?.isHubOwner;

  const introducerType =
    filters.introducerType ??
    (isHubOwner ? CrmDashboardEnumsIntroducerFilterType.Both : CrmDashboardEnumsIntroducerFilterType.PrivateIntroducer);
  const lastMonth = filters.lastMonth ?? false;
  const introducerGroupIds = useMemo(() => filters.introducerGroupIds ?? [], [filters.introducerGroupIds]);

  const [startDate, setStartDate] = useState<Date | null>(startOfMonth(new Date()));
  const [endDate, setEndDate] = useState<Date | null>(endOfDay(new Date()));

  const { data: introducerGroups } = useIntroducerGroups();

  const filteredGroups = useMemo(
    () =>
      introducerGroups?.filter((g) => {
        if (introducerType === CrmDashboardEnumsIntroducerFilterType.PrivateIntroducer) {
          return !g.isAfx;
        } else if (introducerType === CrmDashboardEnumsIntroducerFilterType.Afx) {
          return g.isAfx;
        }

        return false;
      }) ?? [],
    [introducerGroups, introducerType]
  );

  const selectedGroups = useMemo(
    () => filteredGroups.filter((g) => introducerGroupIds.includes(g.groupId)),
    [filteredGroups, introducerGroupIds]
  );

  const handleIntroducerTypeChange = (
    _: React.MouseEvent<HTMLElement>,
    newValue: TypeOfCrmDashboardEnumsIntroducerFilterType | null
  ) => {
    setFilters({
      introducerType: newValue,
      introducerGroupIds: null,
    });
  };

  const { data: activeDeals, isFetching } = useGetCrmDashboardActiveDeals({
    introducerType,
    introducerGroupIds,
    groupByIntroducer: true,
  });

  const { data: conversionRates, isFetching: isFetchingConversionRates } = useGetCrmDashboardConversionRates({
    introducerType,
    introducerGroupIds,
  });

  const { data: dealOverview, isFetching: isFetchingDealOverview } = useGetCrmDashboardDealOverview({
    introducerType,
    introducerGroupIds,
    groupByIntroducer: true,
    from: startDate && !isNaN(startDate.getTime()) ? format(startDate, DateFormat.YEAR_MONTH_DAY) : null,
    to: endDate && !isNaN(endDate.getTime()) ? format(endDate, DateFormat.YEAR_MONTH_DAY) : null,
  });

  const { data: pipelineSettlementAggregates, isFetching: isFetchingPipelineSettlementAggregates } =
    useGetPipelineSettlementIntroducerAggregates({
      lastMonth,
      introducerType,
      introducerGroupIds,
    });

  const { data: pipelineNotSettledAggregates, isFetching: isFetchingPipelineNotSettledAggregates } =
    useGetPipelineNotSettledIntroducerAggregates({
      lastMonth,
      introducerType,
      introducerGroupIds,
    });

  const { data: financialYear, isFetching: isFetchingFinancialYear } = useGetCrmDashboardFinancialYear({
    introducerType,
    introducerGroupIds,
    groupByIntroducer: true,
  });

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
        <PageTitle title="Business Introducer Dashboard" />
      </PageHeader>

      <PageContent gap={4}>
        <Stack spacing={3}>
          <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
            {isHubOwner && (
              <ToggleButtonGroup fullWidth exclusive value={introducerType} onChange={handleIntroducerTypeChange}>
                <ToggleButton value={CrmDashboardEnumsIntroducerFilterType.Afx}>AFX</ToggleButton>
                <ToggleButton value={CrmDashboardEnumsIntroducerFilterType.PrivateIntroducer}>
                  Private Introducer
                </ToggleButton>
              </ToggleButtonGroup>
            )}

            <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: isHubOwner ? 9 : 12 }}>
              <Autocomplete
                disabled={!introducerType || introducerType === CrmDashboardEnumsIntroducerFilterType.Both}
                multiple
                fullWidth
                sx={{ flexGrow: 1 }}
                options={filteredGroups}
                getOptionLabel={(option) => option.name}
                value={selectedGroups}
                onChange={(_, newValue) =>
                  setFilters({ introducerGroupIds: newValue.length ? newValue.map((g) => g.groupId) : null })
                }
                isOptionEqualToValue={(option, value) => option.groupId === value.groupId}
                renderInput={(params) => <TextField {...params} placeholder="Select introducers..." />}
                renderValue={(value, getTagProps) =>
                  value.map((option, index: number) => (
                    <Chip label={option.name} size="small" {...getTagProps({ index })} key={option.groupId} />
                  ))
                }
              />
            </LayoutGridItem>
          </LayoutGrid>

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

          <IntroducerPipelineSection
            settlements={pipelineSettlementAggregates}
            isSettlementsLoading={isFetchingPipelineSettlementAggregates}
            onViewMoreSettlements={() =>
              navigate({
                pathname: paths.dashboard.introducer.pipelineSettlements.href(),
                search: introducerDashboardSerializer(filters),
              })
            }
            projected={pipelineNotSettledAggregates}
            isNotSettledLoading={isFetchingPipelineNotSettledAggregates}
            onViewMoreNotSettled={() =>
              navigate({
                pathname: paths.dashboard.introducer.pipelineNotSettled.href(),
                search: introducerDashboardSerializer(filters),
              })
            }
            lastMonth={lastMonth}
            onLastMonthChange={(value) => setFilters({ lastMonth: value })}
          />

          <FinancialYearSection
            isLoading={isFetchingFinancialYear}
            data={financialYear}
            includeIntroducerReports={true}
          />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default IntroducerDashboard;
