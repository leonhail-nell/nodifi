import { Autocomplete, Chip, Divider, Stack, TextField, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { CrmDashboardEnumsIntroducerFilterType, TypeOfCrmDashboardEnumsIntroducerFilterType } from '@nodifi/types';
import {
  ConversionRatesSection,
  DateFormat,
  DealOverviewSection,
  FinancialYearSection,
  LayoutGrid,
  LayoutGridItem,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StatCard,
  useGetCrmDashboardActiveDeals,
  useGetCrmDashboardConversionRates,
  useGetCrmDashboardDealOverview,
  useGetCrmDashboardFinancialYear,
  useIntroducerGroups,
} from '@nodifi/ui';
import { endOfDay, format, startOfMonth } from 'date-fns';
import { useMemo, useState } from 'react';

const IntroducerDashboard = () => {
  const [introducerType, setIntroducerType] = useState<TypeOfCrmDashboardEnumsIntroducerFilterType | undefined>(
    CrmDashboardEnumsIntroducerFilterType.Both
  );
  const [selectedGroups, setSelectedGroups] = useState<App.Crm.Deals.Data.Responses.IntroducerGroupData[]>([]);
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

  const introducerGroupIds = useMemo(
    () => (selectedGroups.length ? selectedGroups : filteredGroups).map((g) => g.groupId),
    [selectedGroups, filteredGroups]
  );

  const handleIntroducerTypeChange = (
    _: React.MouseEvent<HTMLElement>,
    newValue: TypeOfCrmDashboardEnumsIntroducerFilterType | null
  ) => {
    setIntroducerType(newValue !== null ? newValue : CrmDashboardEnumsIntroducerFilterType.Both);
    setSelectedGroups([]);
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
            <ToggleButtonGroup fullWidth exclusive value={introducerType} onChange={handleIntroducerTypeChange}>
              <ToggleButton value={CrmDashboardEnumsIntroducerFilterType.Afx}>AFX</ToggleButton>
              <ToggleButton value={CrmDashboardEnumsIntroducerFilterType.PrivateIntroducer}>
                Private Introducer
              </ToggleButton>
            </ToggleButtonGroup>

            <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 9 }}>
              <Autocomplete
                disabled={introducerType === CrmDashboardEnumsIntroducerFilterType.Both}
                multiple
                fullWidth
                sx={{ flexGrow: 1 }}
                options={filteredGroups}
                getOptionLabel={(option) => option.name}
                value={selectedGroups}
                onChange={(_, newValue) => setSelectedGroups(newValue)}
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

          <FinancialYearSection isLoading={isFetchingFinancialYear} data={financialYear} />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default IntroducerDashboard;
