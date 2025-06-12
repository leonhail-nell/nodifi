import { SvgIcon } from '@mui/material';
import { ReactNode } from 'react';

export type NavigationItem = {
  route: string;
  label: string;
  icon: typeof SvgIcon;
};

export interface NavigationProps {
  logos: {
    small: { light: string; dark: string };
    large: { light: string; dark: string };
  };
  pattern?: string;
  items: NavigationItem[];
  open?: boolean;
  footer?: ReactNode;
  onLogout: () => void;
  gradient?: {
    to: string;
    from: string;
  };
}
