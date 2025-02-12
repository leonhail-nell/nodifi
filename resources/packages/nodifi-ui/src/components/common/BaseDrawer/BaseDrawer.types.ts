import { KeyOfBaseDrawerSizes } from '@/constants';
import { ModalActions } from '@/types';
import { ButtonProps, Drawer, SxProps, Theme } from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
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
  size?: KeyOfBaseDrawerSizes;
}
