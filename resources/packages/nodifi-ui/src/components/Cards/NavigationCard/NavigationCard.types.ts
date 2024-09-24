import { ActionsProps } from '@/components/common';
import { SvgIconComponent } from '@mui/icons-material';
import { BoxProps, Card, ChipProps } from '@mui/material';
import { ComponentPropsWithoutRef, ElementType, ReactElement } from 'react';

export interface NavigationCardProps extends ComponentPropsWithoutRef<typeof Card> {
  title: string;
  noWrapText?: boolean;
  description?: string | ReactElement;
  icon?: SvgIconComponent;
  type?: 'horizontal' | 'vertical';
  direction?: 'forward' | 'reverse';
  isListSelection?: boolean;
  actions?: ActionsProps[];
  route?: string;
  isLink?: boolean;
  disabled?: boolean;
  chip?: Pick<ChipProps<ElementType<HTMLDivElement>>, 'sx' | 'label' | 'color'>;
}

export interface NavigationCardMenuProps extends BoxProps {
  menuItems?: NavigationCardMenuItem[];
}

export interface NavigationCardMenuItem {
  icon: SvgIconComponent;
  text: string;
  onClick: () => void;
}
