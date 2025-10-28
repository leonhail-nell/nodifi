import { Box, Button, CardActions, CardContent, Stack, Typography } from '@mui/material';
import { useIsFirstRender } from '@nodifi/ui';
import { useEffect } from 'react';
import { NodifiInsightsNotificationProps } from '../types';
import { NodifiInsightsStyledCard } from './NodifiInsightsStyledCard.component';

export const NodifiInsightsNotification = ({ title, onClose, onRender }: NodifiInsightsNotificationProps) => {
  const isFirstRender = useIsFirstRender();

  useEffect(() => {
    if (isFirstRender) {
      onRender();
    }
  }, [isFirstRender, onRender]);

  return (
    <NodifiInsightsStyledCard elevation={2} sx={{ width: '100%' }}>
      <Stack>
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
      </Stack>

      <CardContent sx={{ padding: 1.5, paddingTop: 0, paddingBottom: 0, flexGrow: 1 }}>
        <Stack direction={'row'} spacing={1} alignItems="center">
          <Typography variant="body2" sx={{ whiteSpace: 'pre-line' }}>
            {title}
          </Typography>
        </Stack>
      </CardContent>

      <CardActions>
        <Stack direction="row" spacing={0.5}>
          <Button
            variant="text"
            onClick={() => onClose()}
            sx={{
              color: 'error.main',
              '&:hover': {
                backgroundColor: 'error.50',
              },
            }}
            aria-label="Reject and dismiss"
          >
            Close
          </Button>
        </Stack>
      </CardActions>
    </NodifiInsightsStyledCard>
  );
};
