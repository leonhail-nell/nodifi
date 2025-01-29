import { BaseDialogHeader, BaseDialogProps } from '@/components';
import { LoadingButton } from '@mui/lab';
import { Box, Button, Dialog, Stack } from '@mui/material';

export const BaseDialog = ({
  primaryAction,
  secondaryAction,
  tertiaryAction,
  title,
  titleProps,
  onClose,
  children,
  ...rest
}: BaseDialogProps) => {
  const hasAction = primaryAction || secondaryAction || tertiaryAction;

  return (
    <Dialog PaperProps={{ sx: { overflow: 'hidden', width: 500 } }} {...rest}>
      <Stack height={'100%'} direction={'column'}>
        <BaseDialogHeader title={title} titleProps={titleProps} onClose={onClose} />
        <Box flex={1} overflow={'auto'} paddingX={3}>
          {children}
        </Box>
        {hasAction && (
          <Stack padding={3} gap={2} sx={{ flexDirection: 'row', justifyContent: 'flex-end' }}>
            {tertiaryAction && (
              <Button
                key={'tertiary-action'}
                data-testid={'tertiary-action'}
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
                key={'secondary-action'}
                data-testid={'secondary-action'}
                variant={'contained'}
                {...(secondaryAction.icon && { startIcon: <secondaryAction.icon /> })}
                onClick={secondaryAction.onClick}
                {...secondaryAction.buttonProps}
              >
                {secondaryAction?.text}
              </Button>
            )}
            {primaryAction && (
              <LoadingButton
                key={'primary-action'}
                data-testid={'primary-action'}
                variant={'contained'}
                {...(primaryAction.icon && { startIcon: <primaryAction.icon /> })}
                onClick={primaryAction.onClick}
                {...primaryAction.buttonProps}
              >
                {primaryAction?.text}
              </LoadingButton>
            )}
          </Stack>
        )}
      </Stack>
    </Dialog>
  );
};
