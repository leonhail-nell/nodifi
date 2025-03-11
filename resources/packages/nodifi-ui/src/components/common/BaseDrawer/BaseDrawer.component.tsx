import { Box, Button, Drawer, Stack } from '@mui/material';
import { BaseDrawerProps } from './BaseDrawer.types';
import { BaseDrawerHeader } from './BaseDrawerHeader.component';

export const BaseDrawer = ({
  title,
  onClose,
  children,
  primaryAction,
  secondaryAction,
  tertiaryAction,
  disableContentPadding = false,
  size,
  ...rest
}: BaseDrawerProps) => {
  const hasAction = primaryAction || secondaryAction || tertiaryAction;

  return (
    <Drawer
      anchor={'right'}
      ModalProps={{
        onClose,
      }}
      PaperProps={{
        sx: {
          overflow: 'hidden',
          width: size ?? { xs: '100%', sm: '95%', md: '80%', lg: '50%', xl: '50%' },
        },
      }}
      {...rest}
    >
      <Stack height={'100%'} direction={'column'}>
        <BaseDrawerHeader title={title} onClose={onClose} />
        <Box
          flex={1}
          overflow={'auto'}
          paddingX={disableContentPadding ? 0 : 3}
          sx={{
            containerType: 'inline-size',
          }}
        >
          {children}
        </Box>
        {hasAction && (
          <Stack
            padding={3}
            gap={2}
            sx={{ flexDirection: 'row', justifyContent: 'flex-end' }}
            data-testid={'base-drawer-actions'}
          >
            {tertiaryAction && (
              <Button
                key={'tertiary-action'}
                variant={'light'}
                data-testid={'tertiaryAction'}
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
                variant={'light'}
                data-testid={'secondaryAction'}
                {...(secondaryAction.icon && { startIcon: <secondaryAction.icon /> })}
                onClick={secondaryAction.onClick}
                {...secondaryAction.buttonProps}
              >
                {secondaryAction?.text}
              </Button>
            )}
            {primaryAction && (
              <Button
                key={'primary-action'}
                variant={'contained'}
                data-testid={'primaryAction'}
                {...(primaryAction.icon && { startIcon: <primaryAction.icon /> })}
                onClick={primaryAction.onClick}
                {...primaryAction.buttonProps}
              >
                {primaryAction?.text}
              </Button>
            )}
          </Stack>
        )}
      </Stack>
    </Drawer>
  );
};
