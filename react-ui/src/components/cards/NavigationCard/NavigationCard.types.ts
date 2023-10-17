import { SvgIconComponent } from '@mui/icons-material';
import { Card } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

export interface NavigationCardProps extends ComponentPropsWithoutRef<typeof Card> {
  title: string;
  description?: string;
  icon?: SvgIconComponent;
  NavigationCardMenuProps?: NavigationCardMenuProps;
}

export interface NavigationCardMenuProps {
  menuItems?: NavigationCardMenuItem[];
}

export interface NavigationCardMenuItem {
  icon: SvgIconComponent;
  text: string;
  onClick: () => void;
}
