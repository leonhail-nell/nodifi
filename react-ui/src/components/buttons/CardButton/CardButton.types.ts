import { ButtonProps } from '@mui/material';
import { ReactElement } from 'react';

export interface CardButtonProps extends ButtonProps {
  icon?: ReactElement;
  direction?: 'back' | 'forward';
}
