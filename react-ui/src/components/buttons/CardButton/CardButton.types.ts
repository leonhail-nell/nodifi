import { SvgIconComponent } from '@mui/icons-material';
import { ButtonProps } from '@mui/material';

export interface CardButtonProps extends ButtonProps {
  icon?: SvgIconComponent;
  direction?: 'back' | 'forward';
}
