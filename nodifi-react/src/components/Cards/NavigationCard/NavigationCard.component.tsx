import { IconTile, NavigationCardProps } from '@/components';
import { ChevronLeft, ChevronRight } from '@mui/icons-material';
import { Box, Card, CardContent, CardProps, GridDirection, Stack, Typography, alpha, styled } from '@mui/material';
import { NavigationCardMenu } from './NavigationCardMenu.component';

const StyledCard = styled(Card)<CardProps>(({ theme }) => ({
  transitionProperty: 'all',
  transitionDuration: `${theme.transitions.duration.short}ms`,
  transitionTimingFunction: theme.transitions.easing.easeInOut,
  cursor: 'pointer',
  '&:hover': {
    borderColor: theme.palette.primary.main,
    backgroundColor: alpha(theme.palette.primary.main, 0.04),
  },
  '& .MuiCardContent-root': {
    '&:last-child': {
      paddingBottom: '16px',
    },
  },
}));

export const NavigationCard = ({
  title,
  description,
  type = 'horizontal',
  direction = 'forward',
  variant = 'outlined',
  noWrapText = false,
  icon,
  actions,
  isListSelection = false,
  ...rest
}: NavigationCardProps) => {
  const hasActions = actions?.length;
  const isVertical = type === 'vertical';

  const cardDirection = {
    horizontal: () => {
      return direction === 'forward' ? 'row' : 'row-reverse';
    },
    vertical: () => {
      return 'column';
    },
  };

  const cardActions = () => {
    if (hasActions) {
      return <NavigationCardMenu sx={{ order: 3 }} menuItems={actions} />;
    }

    if (!hasActions && isListSelection) {
      return direction === 'forward' ? (
        <ChevronRight sx={(theme) => ({ color: theme.palette.primary.dark, order: 3, alignSelf: 'center' })} />
      ) : (
        <ChevronLeft sx={(theme) => ({ color: theme.palette.primary.dark, order: 3, alignSelf: 'center' })} />
      );
    }
  };

  return (
    <StyledCard variant={variant} {...(rest as typeof Card)}>
      <CardContent>
        <Stack
          display="flex"
          direction={cardDirection[type]() as GridDirection}
          justifyContent="space-between"
          useFlexGap
          spacing={2}
          minWidth={0}
          width={'100%'}
        >
          {isVertical && (
            <Stack direction="row" spacing={2} alignItems="center" justifyContent="space-between">
              {icon && <IconTile icon={icon} />}
              {cardActions()}
            </Stack>
          )}

          {!isVertical && icon && <IconTile sx={{ order: 1 }} icon={icon} />}
          {!isVertical && cardActions()}

          <Box
            sx={{ flexGrow: 1, order: icon && type === 'vertical' ? 3 : hasActions ? 2 : 1 }}
            flexDirection={'column'}
            alignSelf={isVertical ? 'start' : 'center'}
            minWidth={0}
            width={'100%'}
          >
            <Typography variant="h6" noWrap={noWrapText}>
              {title}
            </Typography>
            <Typography variant="body1" noWrap={noWrapText}>
              {description}
            </Typography>
          </Box>
        </Stack>
      </CardContent>
    </StyledCard>
  );
};
