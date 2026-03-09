import { Stack } from '@mui/material';
import TextField from '@mui/material/TextField';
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
import { useMemo, useState } from 'react';
import { dealOverview, financialYear, pipelineProjected, pipelineSettlements } from './businessDashboard.mockData';

const BusinessDashboard = () => {
  const [selectedBrokers, setSelectedBrokers] = useState<App.Data.UserListData[]>([]);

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
            onChange={(_, users) => setSelectedBrokers(users)}
            canOwnApplications
            renderInput={(params) => <TextField placeholder="Filter by broker..." {...params} />}
          />

          <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
            <ActiveDealsCard isLoading={isFetching} data={activeDeals} />
          </LayoutGrid>

          <ConversionRatesSection isLoading={isFetchingConversionRates} data={conversionRates} />

          <DealOverviewSection data={dealOverview} />
          <PipelineSection settlements={pipelineSettlements} projected={pipelineProjected} />
          <FinancialYearSection data={financialYear} />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default BusinessDashboard;
