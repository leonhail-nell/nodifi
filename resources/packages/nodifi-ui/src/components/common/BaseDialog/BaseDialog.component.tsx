import { Box, Button, ButtonProps, Dialog, Stack, SxProps, Theme, TypographyProps } from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { ComponentPropsWithoutRef, ReactNode } from 'react';
import { ModalActions } from '../../../types';
import { BaseDialogHeader } from './BaseDialogHeader.component';

type Action = {
  icon?: typeof SvgIcon;
  text: string;
  onClick: () => void;
};

export interface BaseDialogProps extends ComponentPropsWithoutRef<typeof Dialog> {
  children?: ReactNode;
  onClose: () => void;
  title?: string;
  titleProps?: TypographyProps;
  actionsSx?: SxProps<Theme>;
  actions?: ModalActions[];
  primaryAction?: Action & { buttonProps?: ButtonProps };
  secondaryAction?: Action & { buttonProps?: ButtonProps };
  tertiaryAction?: Action & { buttonProps?: ButtonProps };
}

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
              <Button
                key={'primary-action'}
                data-testid={'primary-action'}
                variant={'contained'}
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
    </Dialog>
  );
};
