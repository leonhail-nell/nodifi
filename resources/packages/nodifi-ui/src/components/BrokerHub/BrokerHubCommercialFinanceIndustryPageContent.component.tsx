import { Stack, Typography } from '@mui/material';
import { DEFAULT_INDEX } from '../../constants';
import { useBrokerHubContext } from '../../providers';
import { DataGroup } from '../Tables/DataGroup.component';
import { IndustryCards } from './IndustryCards';
import { LoanTypeSelector } from './LoanTypeSelector.component';

export const BrokerHubCommercialFinanceIndustryPageContent = ({ industryParam }: { industryParam?: string }) => {
  const { parsedLenders } = useBrokerHubContext();

  if (!industryParam) {
    return (
      <Stack direction="column" spacing={2} useFlexGap>
        <Typography variant="body1">Please select a loan to view:</Typography>

        <IndustryCards />
      </Stack>
    );
  }

  return (
    <Stack flexGrow="1">
      <DataGroup
        keys={Object.keys(parsedLenders[DEFAULT_INDEX]?.items || [])}
        data={parsedLenders}
        filter={LoanTypeSelector}
      />
    </Stack>
  );
};
