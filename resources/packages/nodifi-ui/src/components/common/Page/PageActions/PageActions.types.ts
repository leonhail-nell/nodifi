import { ModalActions } from '@/types';
import { SvgIconComponent } from '@mui/icons-material';
import { LoadingButtonProps } from '@mui/lab';
import { AppBarProps, ButtonProps, SxProps, Theme } from '@mui/material';
import { ReactNode } from 'react';

export type ActionProps = {
  icon?: SvgIconComponent;
  text: string;
  onClick: () => void;
};

export interface PageActionsProps extends AppBarProps {
  children?: ReactNode;
  title?: string;
  actionsSx?: SxProps<Theme>;
  actions?: ModalActions[];
  primaryAction?: ActionProps & { buttonProps?: LoadingButtonProps };
  secondaryAction?: ActionProps & { buttonProps?: ButtonProps };
  tertiaryAction?: ActionProps & { buttonProps?: ButtonProps };
}
