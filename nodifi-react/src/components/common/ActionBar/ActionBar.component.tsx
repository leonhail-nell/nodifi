import { LoadingButton } from '@mui/lab';
import { AppBar, Button, Divider, Toolbar } from '@mui/material';
import { ActionBarProps } from './ActionBar.types';

export const ActionBar = ({ primaryAction, secondaryAction, tertiaryAction, ...rest }: ActionBarProps) => {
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
          >
            {primaryAction?.text}
          </LoadingButton>
        )}
      </Toolbar>
    </AppBar>
  );
};
