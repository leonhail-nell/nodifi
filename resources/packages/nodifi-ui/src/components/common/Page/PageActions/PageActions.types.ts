import { ModalActions } from '@/types';
import { AppBarProps, ButtonProps, SxProps, Theme } from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { ReactNode } from 'react';

export type ActionProps = {
  icon?: typeof SvgIcon;
  text: string;
  onClick: () => void;
};

export interface PageActionsProps extends AppBarProps {
  children?: ReactNode;
  title?: string;
  actionsSx?: SxProps<Theme>;
  actions?: ModalActions[];
  primaryAction?: ActionProps & { buttonProps?: ButtonProps };
  secondaryAction?: ActionProps & { buttonProps?: ButtonProps };
  tertiaryAction?: ActionProps & { buttonProps?: ButtonProps };
  quaternaryAction?: ActionProps & { buttonProps?: ButtonProps };
}
