import CheckIcon from '@mui/icons-material/Check';
import CloseIcon from '@mui/icons-material/Close';
import { Card, CardActions, CardContent, IconButton, Stack, styled } from '@mui/material';
import { InsightsEnumsInsightType } from '@nodifi/types';
import { useMemo } from 'react';
import { NodifiInsightsCardProps } from '../types';
import { AddressInsightContent } from './AddressInsightContent.component';
import { DefaultInsightsContent } from './DefaultInsightContent.component';

const StyledCard = styled(Card)(({ theme }) => ({
  border: '1px solid',
  borderColor: 'white',
  backgroundColor: theme.palette.grey[50],
  borderRadius: 8,
  minWidth: 'fit-content',
  boxShadow: '0px 5px 16px -10px rgba(69, 63, 199, 0.5)',
  display: 'flex',
  flexDirection: 'row',
  justifyContent: 'space-between',
  alignItems: 'center',
}));

export const NodifiInsightsCard = ({ insight, onAccept, onReject }: NodifiInsightsCardProps) => {
  const InsightContent = useMemo(() => {
    switch (insight.type) {
      case InsightsEnumsInsightType.Address:
        return AddressInsightContent;
      default:
        return DefaultInsightsContent;
    }
  }, [insight]);

  return (
    <StyledCard elevation={2}>
      <CardContent sx={{ padding: 1.5, paddingTop: 0, paddingBottom: 0 }}>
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
          >
            <CheckIcon fontSize="small" />
          </IconButton>
        </Stack>
      </CardActions>
    </StyledCard>
  );
};
