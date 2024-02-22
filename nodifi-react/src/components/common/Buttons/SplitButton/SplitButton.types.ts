import { SvgIconComponent } from '@mui/icons-material';
import { ButtonGroup, ButtonProps } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

type Actions = {
  title: string;
  icon?: SvgIconComponent;
  onClick?: () => void;
};

export interface SplitButtonProps extends ComponentPropsWithoutRef<typeof ButtonGroup> {
  buttonText: string;
  buttonProps?: ButtonProps;
  actions?: Actions[];
}
