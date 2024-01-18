import { PageActionsProps } from '@/components';
import { LoadingButton } from '@mui/lab';
import { AppBar, Button, Divider, Toolbar } from '@mui/material';

export const PageActions = ({ primaryAction, secondaryAction, tertiaryAction, ...rest }: PageActionsProps) => {
  return (
    <AppBar position="sticky" sx={{ top: 'auto', bottom: 0 }} color={rest?.color || 'default'} {...rest}>
      <Divider />
      <Toolbar sx={{ gap: 1, justifyContent: 'flex-end' }}>
        {tertiaryAction && (
          <Button
            key={'stepper-tertiary-action'}
            variant={'contained'}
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
          <LoadingButton
            key={'stepper-primary-action'}
            variant={'contained'}
            {...(primaryAction.icon && { startIcon: <primaryAction.icon /> })}
            onClick={primaryAction.onClick}
            {...primaryAction.buttonProps}
            data-testid="primaryAction"
          >
            {primaryAction?.text}
          </LoadingButton>
        )}
      </Toolbar>
    </AppBar>
  );
};
