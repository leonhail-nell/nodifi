import { SvgIconComponent } from '@mui/icons-material';
import { BoxProps, Card } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

export interface NavigationCardProps extends ComponentPropsWithoutRef<typeof Card> {
  title: string;
  description?: string;
  icon?: SvgIconComponent;
  NavigationCardMenuProps?: NavigationCardMenuProps;
  type?: 'horizontal' | 'vertical';
  direction?: 'forward' | 'reverse';
  actions?: NavigationCardMenuItem[];
  route?: string;
  isLink?: boolean;
}

export interface NavigationCardMenuProps extends BoxProps {
  menuItems?: NavigationCardMenuItem[];
}

export interface NavigationCardMenuItem {
  icon: SvgIconComponent;
  text: string;
  onClick: () => void;
}
