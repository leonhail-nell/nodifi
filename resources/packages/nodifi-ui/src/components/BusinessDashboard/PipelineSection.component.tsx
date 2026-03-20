import CircularProgress from '@mui/material/CircularProgress';
import FormControlLabel from '@mui/material/FormControlLabel';
import Stack from '@mui/material/Stack';
import Switch from '@mui/material/Switch';
import Typography from '@mui/material/Typography';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { PipelineTable } from './PipelineTable.component';

interface PipelineSectionProps {
  settlements?: App.Crm.Dashboard.Data.Responses.PipelineAggregatedRowData[];
  isSettlementsLoading: boolean;
  onViewMoreSettlements: () => void;
  projected?: App.Crm.Dashboard.Data.Responses.PipelineAggregatedRowData[];
  isNotSettledLoading: boolean;
  onViewMoreNotSettled: () => void;
  lastMonth?: boolean;
  onLastMonthChange?: (value: boolean) => void;
}

export const PipelineSection = ({
  settlements,
  isSettlementsLoading,
  onViewMoreSettlements,
  projected,
  isNotSettledLoading,
  onViewMoreNotSettled,
  lastMonth = false,
  onLastMonthChange,
}: PipelineSectionProps) => {
  return (
    <Stack spacing={2}>
      <Stack direction="row" justifyContent="space-between" alignItems="center">
        <Typography variant="h3">
          Pipeline
          {(isSettlementsLoading || isNotSettledLoading) && <CircularProgress sx={{ marginLeft: 1 }} size="12px" />}
        </Typography>
        <FormControlLabel
          control={<Switch checked={lastMonth} onChange={(_e, checked) => onLastMonthChange?.(checked)} />}
          label="Last Month"
          labelPlacement="start"
        />
      </Stack>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, md: 6 }}>
        <PipelineTable
          title="Settlements"
          subtitle="Count and Commission Ex GST"
          rows={settlements ?? []}
          onViewMore={onViewMoreSettlements}
          isLoading={isSettlementsLoading}
        />

        <PipelineTable
          title="Projected - Not Settled"
          subtitle="Count and Commission Ex GST"
          rows={projected ?? []}
          onViewMore={onViewMoreNotSettled}
          isLoading={isNotSettledLoading}
        />
      </LayoutGrid>
    </Stack>
  );
};
