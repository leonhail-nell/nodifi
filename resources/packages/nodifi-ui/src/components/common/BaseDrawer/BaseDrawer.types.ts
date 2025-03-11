import { ModalActions } from '@/types';
import { Theme } from '@emotion/react';
import { ButtonProps, Drawer, SxProps } from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { ResponsiveStyleValue } from '@mui/system';
import { Property } from 'csstype';
import { ComponentPropsWithoutRef, ReactNode } from 'react';

export type Action = {
  icon?: typeof SvgIcon;
  text: string;
  onClick: () => void;
};

export interface BaseDrawerProps extends ComponentPropsWithoutRef<typeof Drawer> {
  children?: ReactNode;
  onClose: () => void;
  title?: string;
  actionsSx?: SxProps<Theme>;
  actions?: ModalActions[];
  primaryAction?: Action & { buttonProps?: ButtonProps };
  secondaryAction?: Action & { buttonProps?: ButtonProps };
  tertiaryAction?: Action & { buttonProps?: ButtonProps };
  disableContentPadding?: boolean;
  size?: ResponsiveStyleValue<
    Property.Width<string | number> | readonly NonNullable<Property.Width<string | number> | undefined>[] | undefined
  >;
}
