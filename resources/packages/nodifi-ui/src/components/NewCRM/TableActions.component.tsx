import {
  AppBar,
  AppBarProps,
  Button,
  ButtonProps,
  Divider,
  Stack,
  SvgIcon,
  Toolbar,
  Typography,
  useMediaQuery,
} from '@mui/material';
type ActionProps = {
  icon?: typeof SvgIcon;
  text: string;
  onClick: () => void;
};

interface TableActionsProps extends AppBarProps {
  primaryAction?: ActionProps & { buttonProps?: ButtonProps };
  secondaryAction?: ActionProps & { buttonProps?: ButtonProps };
  tertiaryAction?: ActionProps & { buttonProps?: ButtonProps };
  itemsSelected?: number;
  selectAllAction?: ActionProps & { buttonProps?: ButtonProps };
}

export const TableActions = ({
  primaryAction,
  secondaryAction,
  tertiaryAction,
  itemsSelected,
  selectAllAction,
  ...rest
}: TableActionsProps) => {
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('sm'));

  return (
    <AppBar
      position={isMobile ? 'fixed' : 'sticky'}
      sx={(theme) => ({
        top: 'auto',
        bottom: 0,
        zIndex: 4,
        boxShadow: isMobile ? theme.shadows[4] : '0px 5px 0px 5px white',
      })}
      color={rest?.color || 'default'}
      {...rest}
    >
      <Divider sx={{ display: { xs: 'none', sm: 'block' } }} />
      <Toolbar disableGutters sx={{ paddingX: 2, paddingY: 1, gap: 1, justifyContent: 'flex-end' }}>
        <Stack spacing={1} direction={'row'} alignItems={'center'} marginRight={'auto'}>
          {tertiaryAction && (
            <Button
              key={'stepper-tertiary-action'}
              variant={'light'}
              {...(tertiaryAction.icon && { startIcon: <tertiaryAction.icon /> })}
              onClick={tertiaryAction.onClick}
              {...tertiaryAction.buttonProps}
              sx={{ marginRight: 'auto' }}
              data-testid="tertiaryAction"
            >
              {tertiaryAction?.text}
            </Button>
          )}
          {itemsSelected && (
            <Stack spacing={2} direction={'row'} alignItems={'center'}>
              <Stack direction={'row'} spacing={1} alignItems={'center'}>
                <Typography color={'textSecondary'}>{itemsSelected}</Typography>
                <Typography color={'grey.500'}>items selected</Typography>
              </Stack>
              {selectAllAction && (
                <Button
                  key={'stepper-tertiary-action'}
                  variant={'light'}
                  {...(selectAllAction.icon && { startIcon: <selectAllAction.icon /> })}
                  onClick={selectAllAction.onClick}
                  {...selectAllAction.buttonProps}
                  sx={{ marginRight: 'auto' }}
                  data-testid="selectAllAction"
                >
                  {selectAllAction?.text}
                </Button>
              )}
            </Stack>
          )}
        </Stack>

        {secondaryAction && (
          <Button
            key={'stepper-secondary-action'}
            variant={'light'}
            {...(secondaryAction.icon && { startIcon: <secondaryAction.icon /> })}
            onClick={secondaryAction.onClick}
            {...secondaryAction.buttonProps}
            data-testid="secondaryAction"
          >
            {secondaryAction?.text}
          </Button>
        )}
        {primaryAction && (
          <Button
            key={'stepper-primary-action'}
            variant={'contained'}
            {...(primaryAction.icon && { startIcon: <primaryAction.icon /> })}
            onClick={primaryAction.onClick}
            {...primaryAction.buttonProps}
            data-testid="primaryAction"
          >
            {primaryAction?.text}
          </Button>
        )}
      </Toolbar>
    </AppBar>
  );
};
