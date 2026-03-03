import FormControlLabel from '@mui/material/FormControlLabel';
import Stack from '@mui/material/Stack';
import Switch from '@mui/material/Switch';
import Typography from '@mui/material/Typography';
import { useState } from 'react';

import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import type { PipelineBrokerRow } from './businessDashboard.types';
import { PipelineTable } from './PipelineTable.component';

interface PipelineSectionProps {
  settlements: PipelineBrokerRow[];
  projected: PipelineBrokerRow[];
}

export const PipelineSection = ({ settlements, projected }: PipelineSectionProps) => {
  const [lastMonth, setLastMonth] = useState(false);

  return (
    <Stack spacing={2}>
      <Stack direction="row" justifyContent="space-between" alignItems="center">
        <Typography variant="h6">Pipeline</Typography>
        <FormControlLabel
          control={<Switch checked={lastMonth} onChange={(_e, checked) => setLastMonth(checked)} />}
          label="Last Month"
          labelPlacement="start"
        />
      </Stack>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, md: 6 }}>
        <PipelineTable title="Settlements" rows={settlements} />
        <PipelineTable title="Projected - Not Settled" rows={projected} />
      </LayoutGrid>
    </Stack>
  );
};
