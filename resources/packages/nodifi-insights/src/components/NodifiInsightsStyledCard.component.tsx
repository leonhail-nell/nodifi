import { Card, styled } from '@mui/material';

export const NodifiInsightsStyledCard = styled(Card)(({ theme }) => ({
  border: '1px solid',
  borderColor: 'white',
  backgroundColor: theme.palette.grey[50],
  borderRadius: 8,
  minWidth: 'fit-content',
  width: '100%',
  boxShadow: '0px 5px 16px -10px rgba(69, 63, 199, 0.5)',
  display: 'flex',
  flexDirection: 'row',
  justifyContent: 'space-between',
  alignItems: 'center',
}));
