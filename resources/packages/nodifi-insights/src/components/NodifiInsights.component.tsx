import {
  Box,
  Checkbox,
  FormControlLabel,
  Stack,
  styled,
  Tooltip,
  tooltipClasses,
  TooltipProps,
  Typography,
} from '@mui/material';
import { LayoutGrid } from '@nodifi/ui';
import { useState } from 'react';
import { useNodifiInsightsReportData } from '../hooks/useNodifiInsightsReportData.hook';
import { NodifiInsightsItem, NodifiInsightsProps } from '../types';
import { NodifiInsightsCard } from './NodifiInsightsCard.component';
import { NodifiInsightsNotification } from './NodifiInsightsNotification.component';

const NodifiInsightsTooltip = styled(({ className, ...props }: TooltipProps) => (
  <Tooltip {...props} classes={{ popper: className }} />
))(({ theme }) => ({
  [`& .${tooltipClasses.tooltip}`]: {
    backgroundColor: theme.palette.primary.main,
  },
}));

export const NodifiInsights = ({ tooltip, application, filter, config }: NodifiInsightsProps) => {
  const { insightsItems, hasInsightsItems, handleAcceptData, handleRejectData, markAsSeen, showNotification } =
    useNodifiInsightsReportData({
      application,
      filter,
      config,
    });

  const [showHidden, setShowHidden] = useState(false);

  if (!hasInsightsItems) return null;

  return (
    <Stack direction="row" spacing={1}>
      {!showNotification && (
        <Stack>
          <NodifiInsightsTooltip title={tooltip} placement="top">
            <Box
              component={'img'}
              sx={{
                maxWidth: '24px',
                maxHeight: '24px',
                my: 1.5,
              }}
              src={`${import.meta.env.VITE_S3_URL}/img/nodifi-insights.svg`}
              alt="Nodifi Insights"
            />
          </NodifiInsightsTooltip>
        </Stack>
      )}
      <LayoutGrid breakPoints={{ xs: 12 }} spacing={1} width={'100%'} alignItems="center">
        {insightsItems
          .filter((insight) => showHidden || !insight.isHidden)
          .flatMap((insight) =>
            showNotification ? (
              <NodifiInsightsNotification
                title={insight?.label}
                onRender={() => markAsSeen(insight as NodifiInsightsItem)}
                onClose={() => handleRejectData(insight as NodifiInsightsItem)}
              />
            ) : (
              <NodifiInsightsCard
                key={insight.id}
                title={insight.label}
                insight={insight}
                onAccept={() => handleAcceptData(insight)}
                onReject={() => handleRejectData(insight)}
              />
            )
          )}

        {!showNotification && (
          <Stack direction="row" alignItems="center">
            <FormControlLabel
              control={
                <Checkbox
                  checked={showHidden}
                  size={'small'}
                  sx={{ '& svg': { color: 'lightgray' }, color: 'lightgray' }}
                  onClick={() => setShowHidden(!showHidden)}
                />
              }
              label={<Typography color={'lightgray'}>Show Hidden</Typography>}
            />
          </Stack>
        )}
      </LayoutGrid>
    </Stack>
  );
};
