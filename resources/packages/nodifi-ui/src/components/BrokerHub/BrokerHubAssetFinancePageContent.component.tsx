import { Stack } from '@mui/material';
import { GroupItem } from '@nodifi/types';
import { DEFAULT_INDEX } from '../../constants';
import { DataGroup } from '../Tables/DataGroup.component';
import { LoanTypeSelector } from './LoanTypeSelector.component';

interface BrokerHubAssetFinancePageContentProps {
  parsedLenders: GroupItem[];
}

export const BrokerHubAssetFinancePageContent = ({ parsedLenders }: BrokerHubAssetFinancePageContentProps) => {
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
