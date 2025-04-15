import { Box, Card, CardProps, Typography, alpha, styled } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

interface EmptyCardProps extends ComponentPropsWithoutRef<typeof Card> {
  title?: string;
}

const StyledCard = styled(Card)<CardProps>(({ theme }) => ({
  transitionProperty: 'all',
  transitionDuration: `${theme.transitions.duration.short}ms`,
  transitionTimingFunction: theme.transitions.easing.easeInOut,
  borderColor: 'lightgray',
  borderStyle: 'dashed',
  cursor: 'pointer',
  '&:hover': {
    borderColor: theme.palette.primary.main,
    backgroundColor: alpha(theme.palette.primary.main, 0.04),
  },
}));

export const EmptyCard = ({ title, ...rest }: EmptyCardProps) => {
  return (
    <StyledCard variant="outlined" {...rest}>
      <Box
        display={'flex'}
        flexDirection={'column'}
        justifyContent={'center'}
        alignItems={'center'}
        minHeight={'inherit'}
        height={'inherit'}
      >
        <Typography>{title}</Typography>
      </Box>
    </StyledCard>
  );
};
