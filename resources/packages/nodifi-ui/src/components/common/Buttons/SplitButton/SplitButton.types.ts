import { ButtonGroup, ButtonProps } from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { ComponentPropsWithoutRef } from 'react';

type Actions = {
  title: string;
  icon?: typeof SvgIcon;
  onClick?: () => void;
  disabled?: boolean;
};

export interface SplitButtonProps extends ComponentPropsWithoutRef<typeof ButtonGroup> {
  buttonText: string;
  buttonProps?: ButtonProps;
  actions?: Actions[];
}
