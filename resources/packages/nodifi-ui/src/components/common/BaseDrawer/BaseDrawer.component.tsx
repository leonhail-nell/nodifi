import { Theme } from '@emotion/react';
import { Alert, AlertProps, Box, Button, Drawer, Stack, SxProps, Typography } from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { ResponsiveStyleValue } from '@mui/system';
import { ButtonProps } from '@nodifi/types';
import { Property } from 'csstype';
import { ComponentPropsWithoutRef, ReactNode } from 'react';
import { ModalActions } from '../../../types';
import { BaseDrawerHeader } from './BaseDrawerHeader.component';

type Action = {
  icon?: typeof SvgIcon;
  text: string;
  onClick: () => void;
};

interface BaseDrawerProps extends ComponentPropsWithoutRef<typeof Drawer> {
  children?: ReactNode;
  onClose: () => void;
  title?: string;
  image?: ReactNode;
  description?: string;
  actionsSx?: SxProps<Theme>;
  actions?: ModalActions[];
  primaryAction?: Action & { buttonProps?: ButtonProps };
  secondaryAction?: Action & { buttonProps?: ButtonProps };
  tertiaryAction?: Action & { buttonProps?: ButtonProps };
  disableContentContainer?: boolean;
  disableContentPadding?: boolean;
  size?: ResponsiveStyleValue<
    Property.Width<string | number> | readonly NonNullable<Property.Width<string | number> | undefined>[] | undefined
  >;
  alertProps?: AlertProps;
  maxWidth?: number;
}

export const BaseDrawer = ({
  title,
  image,
  description,
  onClose,
  children,
  primaryAction,
  secondaryAction,
  tertiaryAction,
  disableContentContainer = false,
  disableContentPadding = false,
  size,
  maxWidth,
  alertProps,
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
          width: size ?? { xs: '100%', sm: '95%', md: '80%', lg: '50%', xl: '40%' },
          maxWidth: maxWidth !== undefined ? `${maxWidth}px` : undefined,
        },
      }}
      {...rest}
    >
      <Stack height={'100%'} direction={'column'}>
        <BaseDrawerHeader title={title} image={image} onClose={onClose} />

        {description && (
          <Stack paddingX={{ xs: 2, md: 3 }} paddingBottom={{ xs: 2, md: 3 }}>
            <Typography>{description}</Typography>
          </Stack>
        )}

        {disableContentContainer ? (
          children
        ) : (
          <Box
            flex={1}
            overflow={'auto'}
            paddingX={disableContentPadding ? { xs: 0 } : { xs: 2, md: 3 }}
            sx={{
              containerType: 'inline-size',
            }}
          >
            {children}
          </Box>
        )}

        {alertProps && (
          <Box paddingX={disableContentPadding ? { xs: 0 } : { xs: 2, md: 3 }}>
            <Alert severity={alertProps.severity}>{alertProps.children}</Alert>
          </Box>
        )}

        {hasAction && (
          <Stack
            padding={{ xs: 2, md: 3 }}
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
