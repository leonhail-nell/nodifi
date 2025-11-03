import CheckIcon from '@mui/icons-material/Check';
import CloseIcon from '@mui/icons-material/Close';
import { CardActions, CardContent, IconButton, Stack } from '@mui/material';
import { InsightsEnumsInsightType } from '@nodifi/types';
import { useMemo } from 'react';
import { NodifiInsightsCardProps } from '../types';
import { AccountInsightsContent } from './AccountInsightsContent.component';
import { AddressInsightContent } from './AddressInsightContent.component';
import { DefaultInsightsContent } from './DefaultInsightContent.component';
import { EmploymentInsightContent } from './EmploymentInsightContent.component';
import { NodifiInsightsStyledCard } from './NodifiInsightsStyledCard.component';

export const NodifiInsightsCard = ({ insight, onAccept, onReject }: NodifiInsightsCardProps) => {
  const InsightContent = useMemo(() => {
    switch (insight.type) {
      case InsightsEnumsInsightType.Address:
        return AddressInsightContent;
      case InsightsEnumsInsightType.Account:
        return AccountInsightsContent;
      case InsightsEnumsInsightType.Employment:
        return EmploymentInsightContent;
      default:
        return DefaultInsightsContent;
    }
  }, [insight]);

  return (
    <NodifiInsightsStyledCard elevation={2}>
      <CardContent sx={{ padding: 1.5, paddingTop: 0, paddingBottom: 0, flexGrow: 1 }}>
        <InsightContent insight={insight} />
      </CardContent>

      <CardActions>
        <Stack direction="row" spacing={0.5}>
          <IconButton
            size="small"
            onClick={() => onReject()}
            sx={{
              color: 'error.main',
              '&:hover': {
                backgroundColor: 'error.50',
              },
            }}
            aria-label="Reject and dismiss"
            data-dd-action-name="Equifax Insight Dismissed"
          >
            <CloseIcon fontSize="small" />
          </IconButton>
          <IconButton
            size="small"
            onClick={() => onAccept()}
            sx={{
              color: 'success.main',
              '&:hover': {
                backgroundColor: 'success.50',
              },
            }}
            aria-label="Accept and populate fields"
            data-dd-action-name="Equifax Insight Used"
          >
            <CheckIcon fontSize="small" />
          </IconButton>
        </Stack>
      </CardActions>
    </NodifiInsightsStyledCard>
  );
};
