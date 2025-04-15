import { Card, CardProps, styled } from '@mui/material';

export const StyledCard = styled(Card)<CardProps>(({ theme }) => ({
  width: '100%',
  height: 'auto',
  padding: theme.spacing(3),
  gap: theme.spacing(2),
  border: `1px solid ${theme.palette.grey[300]}`,
  borderRadius: theme.spacing(1),
  boxShadow: 'none',
}));
