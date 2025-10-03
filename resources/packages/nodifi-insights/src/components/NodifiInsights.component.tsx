import { Box, Checkbox, Stack, Tooltip, Typography } from '@mui/material';
import { useState } from 'react';
import { useNodifiInsightsReportData } from '../hooks/useNodifiInsightsReportData.hook';
import { NodifiInsightsItem, NodifiInsightsProps } from '../types';
import { NodifiInsightsCard } from './NodifiInsightsCard.component';
import { NodifiInsightsNotification } from './NodifiInsightsNotification.component';

export const NodifiInsights = ({ tooltip, application, config }: NodifiInsightsProps) => {
  const { insightsItems, hasInsightsItems, handleAcceptData, handleRejectData, showNotification } =
    useNodifiInsightsReportData({
      application,
      config,
    });

  const [showHidden, setShowHidden] = useState(false);

  if (!hasInsightsItems) return null;

  return (
    <Stack direction="row" spacing={1} flexWrap="wrap" useFlexGap>
      {!showNotification && (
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
      )}

      {insightsItems
        .filter((insight) => showHidden || !insight.isHidden)
        .flatMap((insight) =>
          showNotification ? (
            <NodifiInsightsNotification
              title={insight?.label}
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
          <Checkbox checked={showHidden} onClick={() => setShowHidden(!showHidden)} />
          <Typography variant="caption">Show Hidden</Typography>
        </Stack>
      )}
    </Stack>
  );
};
