import { PageActionsProps } from '@/components';
import { AppBar, Button, Divider, Toolbar } from '@mui/material';

export const PageActions = ({
  primaryAction,
  secondaryAction,
  tertiaryAction,
  quaternaryAction,
  ...rest
}: PageActionsProps) => {
  return (
    <AppBar
      position="sticky"
      sx={{ top: 'auto', bottom: 0, zIndex: 9999, boxShadow: '0px 5px 0px 5px white' }}
      color={rest?.color || 'default'}
      {...rest}
    >
      <Divider sx={{ display: { xs: 'none', sm: 'block' } }} />
      <Toolbar disableGutters sx={{ paddingX: 2, paddingY: 1, gap: 1, justifyContent: 'flex-end' }}>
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
        {quaternaryAction && (
          <>
            <Divider orientation={'vertical'} variant={'middle'} sx={{ height: 38 }} flexItem />
            <Button
              key={'stepper-quaternary-action'}
              variant={'contained'}
              {...(quaternaryAction.icon && { startIcon: <quaternaryAction.icon /> })}
              onClick={quaternaryAction.onClick}
              {...quaternaryAction.buttonProps}
              data-testid="quaternaryAction"
            >
              {quaternaryAction?.text}
            </Button>
          </>
        )}
      </Toolbar>
    </AppBar>
  );
};
