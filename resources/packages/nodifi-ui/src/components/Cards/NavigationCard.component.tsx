import ChevronLeft from '@mui/icons-material/ChevronLeft';
import ChevronRight from '@mui/icons-material/ChevronRight';
import {
  Box,
  Card,
  CardContent,
  CardProps,
  Chip,
  ChipProps,
  GridDirection,
  Stack,
  Typography,
  alpha,
  styled,
} from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { ComponentPropsWithoutRef, ElementType, ReactElement, isValidElement } from 'react';
import { ActionsMenu, ActionsProps } from '../common/ActionsMenu.component';
import { IconTile } from '../common/IconTile.component';

export interface NavigationCardProps extends ComponentPropsWithoutRef<typeof Card> {
  title: string;
  noWrapText?: boolean;
  description?: string | ReactElement;
  icon?: typeof SvgIcon;
  type?: 'horizontal' | 'vertical';
  direction?: 'forward' | 'reverse';
  isListSelection?: boolean;
  actions?: ActionsProps[];
  route?: string;
  isLink?: boolean;
  disabled?: boolean;
  chip?: Pick<ChipProps<ElementType<HTMLDivElement>>, 'sx' | 'label' | 'color'>;
}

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
  chip,
  disabled = false,
  sx,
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
      return <ActionsMenu sx={{ order: 3 }} size={2.5} actions={actions} />;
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
    <StyledCard
      variant={variant}
      {...rest}
      sx={{
        ...sx,
        pointerEvents: disabled ? 'none' : 'auto',
      }}
    >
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
            <Stack direction="row" spacing={2} alignItems="start" justifyContent="space-between">
              {icon && <IconTile icon={icon} bgColour={disabled ? 'grey.300' : 'primary.main'} />}
              {cardActions()}
              {chip && !hasActions && <Chip color={chip.color} label={chip.label} />}
            </Stack>
          )}

          {!isVertical && icon && (
            <IconTile sx={{ order: 1 }} icon={icon} bgColour={disabled ? 'grey.300' : 'primary.main'} />
          )}
          {!isVertical && cardActions()}
          <Box
            sx={{ flexGrow: 1, order: icon && type === 'vertical' ? 3 : hasActions ? 2 : 1 }}
            flexDirection={'column'}
            alignSelf={isVertical ? 'start' : 'center'}
            minWidth={0}
            width={'100%'}
          >
            <Typography variant="h6" noWrap={noWrapText} color={disabled ? 'text.secondary' : 'text.primary'}>
              {title}
            </Typography>
            {isValidElement(description) && description}
            {typeof description === 'string' && (
              <Typography variant="body1" noWrap={noWrapText} color={disabled ? 'text.secondary' : 'text.primary'}>
                {description}
              </Typography>
            )}
          </Box>
        </Stack>
      </CardContent>
    </StyledCard>
  );
};
