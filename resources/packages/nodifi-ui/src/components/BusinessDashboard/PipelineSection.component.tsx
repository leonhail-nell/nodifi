import FormControlLabel from '@mui/material/FormControlLabel';
import Stack from '@mui/material/Stack';
import Switch from '@mui/material/Switch';
import Typography from '@mui/material/Typography';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import type { PipelineBrokerRow } from './businessDashboard.types';
import { PipelineTable } from './PipelineTable.component';

interface PipelineSectionProps {
  settlements: PipelineBrokerRow[];
  projected: PipelineBrokerRow[];
  lastMonth?: boolean;
  onLastMonthChange?: (value: boolean) => void;
  onViewMoreSettlements?: () => void;
}

export const PipelineSection = ({
  settlements,
  projected,
  lastMonth = false,
  onLastMonthChange,
  onViewMoreSettlements,
}: PipelineSectionProps) => {
  return (
    <Stack spacing={2}>
      <Stack direction="row" justifyContent="space-between" alignItems="center">
        <Typography variant="h6">Pipeline</Typography>
        <FormControlLabel
          control={<Switch checked={lastMonth} onChange={(_e, checked) => onLastMonthChange?.(checked)} />}
          label="Last Month"
          labelPlacement="start"
        />
      </Stack>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, md: 6 }}>
        <PipelineTable title="Settlements" rows={settlements} onViewMore={onViewMoreSettlements} />
        <PipelineTable title="Projected - Not Settled" rows={projected} />
      </LayoutGrid>
    </Stack>
  );
};
