import CheckIcon from '@mui/icons-material/Check';
import CloseIcon from '@mui/icons-material/Close';
import { Box, Card, CardActions, CardContent, IconButton, Stack, styled, Typography } from '@mui/material';
import { useMemo } from 'react';
import { NodifiInsightsCardProps } from '../types';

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
  const isGroupedInsight = useMemo(() => insight.items.length > 1, [insight.items]);

  return (
    <StyledCard elevation={2}>
      <CardContent sx={{ padding: 1.5, paddingTop: 0, paddingBottom: 0 }}>
        <Stack direction={'row'} spacing={1} alignItems="center">
          {isGroupedInsight ? (
            <>
              <Typography variant="body2">{insight.label}</Typography>
              <Stack direction="row" spacing={0.5} alignItems={'center'}>
                {insight.items.map((item, index) => (
                  <Box key={`insight-item-${index}`} px={1.5}>
                    <Typography variant={'caption'}>{item.label}</Typography>
                    <Typography variant={'body1'}>{item.value}</Typography>
                  </Box>
                ))}
              </Stack>
            </>
          ) : (
            <>
              <Typography variant="body2">{insight.items.at(0)?.label}</Typography>
              <Typography color="text.primary">{insight.items.at(0)?.value}</Typography>
            </>
          )}
        </Stack>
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
