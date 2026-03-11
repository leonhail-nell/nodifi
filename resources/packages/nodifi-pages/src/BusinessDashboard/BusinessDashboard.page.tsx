import { Stack } from '@mui/material';
import TextField from '@mui/material/TextField';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  ActiveDealsCard,
  ConversionRatesSection,
  DealOverviewSection,
  FinancialYearSection,
  LayoutGrid,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PipelineSection,
  useGetCrmDashboardActiveDeals,
  useGetCrmDashboardConversionRates,
} from '@nodifi/ui';
import { MultipleAccessibleUsersField } from '@nodifi/ui/src/components/Forms/MultipleAccessibleUsersField.component';
import { useQueryStates } from 'nuqs';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';
import {
  businessDashboardConfig,
  businessDashboardSerializer,
  filterOptionToUser,
  userToFilterOption,
} from './businessDashboard.config';
import { dealOverview, financialYear, pipelineProjected, pipelineSettlements } from './businessDashboard.mockData';

const BusinessDashboard = () => {
  const navigate = useNavigate();
  const [filters, setFilters] = useQueryStates(businessDashboardConfig);

  const selectedBrokers = (filters.brokers ?? []).map(filterOptionToUser);

  const userIds = useMemo(() => selectedBrokers.map((o) => o.id), [selectedBrokers]);

  const { data: activeDeals, isFetching } = useGetCrmDashboardActiveDeals({ userIds });

  const { data: conversionRates, isFetching: isFetchingConversionRates } = useGetCrmDashboardConversionRates({
    userIds,
  });

  return (
    <PageContainer size="xl" disableGutters={false} sx={{ paddingTop: 4 }}>
      <PageHeader>
        <PageTitle title="Business Dashboard" />
      </PageHeader>

      <PageContent gap={4}>
        <Stack spacing={3}>
          <MultipleAccessibleUsersField
            defaultSelectedUsers={selectedBrokers}
            onChange={(_, users) => setFilters({ brokers: users.map(userToFilterOption) })}
            canOwnApplications
            renderInput={(params) => <TextField placeholder="Filter by broker..." {...params} />}
          />

          <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
            <ActiveDealsCard isLoading={isFetching} data={activeDeals} />
          </LayoutGrid>

          <ConversionRatesSection isLoading={isFetchingConversionRates} data={conversionRates} />

          <DealOverviewSection data={dealOverview} />
          <PipelineSection
            settlements={pipelineSettlements}
            projected={pipelineProjected}
            lastMonth={filters.lastMonth ?? false}
            onLastMonthChange={(value) => setFilters({ lastMonth: value || null })}
            onViewMoreSettlements={() =>
              navigate({
                pathname: paths.businessDashboard.pipelineSettlements.href(),
                search: businessDashboardSerializer(filters),
              })
            }
          />
          <FinancialYearSection data={financialYear} />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default BusinessDashboard;
