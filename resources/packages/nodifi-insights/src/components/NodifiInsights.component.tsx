import { Box, Checkbox, Stack, Tooltip, Typography } from '@mui/material';
import { useState } from 'react';
import { useNodifiInsightsReportData } from '../hooks/useNodifiInsightsReportData.hook';
import { NodifiInsightsProps } from '../types';
import { NodifiInsightsCard } from './NodifiInsightsCard.component';

export const NodifiInsights = ({ tooltip, application, config }: NodifiInsightsProps) => {
  const { insightsItems, handleAcceptData, handleRejectData } = useNodifiInsightsReportData({
    application,
    config,
  });
  const [showHidden, setShowHidden] = useState(false);

  return (
    <Stack direction="row" spacing={1} flexWrap="wrap" mb={2} useFlexGap>
      <Stack>
        <Tooltip title={tooltip} placement="top">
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
        </Tooltip>
      </Stack>

      {insightsItems
        .filter((insight) => showHidden || !insight.isHidden)
        .flatMap((insight) => (
          <NodifiInsightsCard
            key={insight.id}
            title={insight.label}
            insight={insight}
            onAccept={() => handleAcceptData(insight)}
            onReject={() => handleRejectData(insight)}
          />
        ))}

      <Stack direction="row" alignItems="center">
        <Checkbox checked={showHidden} onClick={() => setShowHidden(!showHidden)} />
        <Typography variant="caption">Show Hidden</Typography>
      </Stack>
    </Stack>
  );
};
