import CircularProgress from '@mui/material/CircularProgress';
import FormControlLabel from '@mui/material/FormControlLabel';
import Stack from '@mui/material/Stack';
import Switch from '@mui/material/Switch';
import Typography from '@mui/material/Typography';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { IntroducerPipelineTable } from './IntroducerPipelineTable.component';

interface IntroducerPipelineSectionProps {
  settlements?: App.Crm.Dashboard.Data.Responses.PipelineIntroducerAggregatedRowData[];
  isSettlementsLoading: boolean;
  onViewMoreSettlements: () => void;
  projected?: App.Crm.Dashboard.Data.Responses.PipelineIntroducerAggregatedRowData[];
  isNotSettledLoading: boolean;
  onViewMoreNotSettled: () => void;
  lastMonth?: boolean;
  onLastMonthChange?: (value: boolean) => void;
}

export const IntroducerPipelineSection = ({
  settlements,
  isSettlementsLoading,
  onViewMoreSettlements,
  projected,
  isNotSettledLoading,
  onViewMoreNotSettled,
  lastMonth = false,
  onLastMonthChange,
}: IntroducerPipelineSectionProps) => {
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
        <IntroducerPipelineTable
          title="Settlements"
          subtitle="Count and Commission Ex GST"
          rows={settlements ?? []}
          onViewMore={onViewMoreSettlements}
          isLoading={isSettlementsLoading}
        />

        <IntroducerPipelineTable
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
