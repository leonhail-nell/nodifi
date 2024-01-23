import { ActionsProps } from '@/components/common';
import { SvgIconComponent } from '@mui/icons-material';
import { BoxProps, Card } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

export interface NavigationCardProps extends ComponentPropsWithoutRef<typeof Card> {
  title: string;
  noWrapText?: boolean;
  description?: string;
  icon?: SvgIconComponent;
  type?: 'horizontal' | 'vertical';
  direction?: 'forward' | 'reverse';
  isListSelection?: boolean;
  actions?: ActionsProps[];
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
