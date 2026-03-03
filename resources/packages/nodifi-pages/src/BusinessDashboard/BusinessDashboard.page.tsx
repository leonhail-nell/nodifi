import Autocomplete from '@mui/material/Autocomplete';
import Chip from '@mui/material/Chip';
import TextField from '@mui/material/TextField';
import {
  ActiveDealsCard,
  type BrokerOption,
  ConversionRatesSection,
  DealOverviewSection,
  FinancialYearSection,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PipelineSection,
} from '@nodifi/ui';
import { useState } from 'react';

import {
  activeDeals,
  brokerOptions,
  conversionRates,
  dealOverview,
  financialYear,
  pipelineProjected,
  pipelineSettlements,
} from './businessDashboard.mockData';

const BusinessDashboard = () => {
  const [selectedBrokers, setSelectedBrokers] = useState<BrokerOption[]>([]);

  return (
    <PageContainer size="xl" disableGutters={false} sx={{ paddingTop: 4 }}>
      <PageHeader>
        <PageTitle title="Business Dashboard" />
      </PageHeader>

      <PageContent gap={4}>
        <Autocomplete
          multiple
          options={brokerOptions}
          getOptionLabel={(option) => option.name}
          value={selectedBrokers}
          onChange={(_event, newValue) => setSelectedBrokers(newValue)}
          renderTags={(value, getTagProps) =>
            value.map((option, index) => (
              <Chip label={option.name} size="small" {...getTagProps({ index })} key={option.id} />
            ))
          }
          renderInput={(params) => <TextField {...params} label="Filter by Broker" placeholder="Select brokers…" />}
        />

        <ActiveDealsCard data={activeDeals} />
        <ConversionRatesSection data={conversionRates} />
        <DealOverviewSection data={dealOverview} />
        <PipelineSection settlements={pipelineSettlements} projected={pipelineProjected} />
        <FinancialYearSection data={financialYear} />
      </PageContent>
    </PageContainer>
  );
};

export default BusinessDashboard;
