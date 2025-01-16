import { LoadingButtonProps } from '@mui/lab';
import { ButtonGroup } from '@mui/material';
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
  buttonProps?: LoadingButtonProps;
  actions?: Actions[];
}
