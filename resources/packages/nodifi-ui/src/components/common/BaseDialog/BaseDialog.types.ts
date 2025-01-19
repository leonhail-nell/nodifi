import { ModalActions } from '@/types';
import { ButtonProps, Dialog, SxProps, Theme, TypographyProps } from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { ComponentPropsWithoutRef, ReactNode } from 'react';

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
