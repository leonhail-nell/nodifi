import { ActionsProps } from '@/components/common';
import { BoxProps, Card, ChipProps } from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { ComponentPropsWithoutRef, ElementType, ReactElement } from 'react';

export interface NavigationCardProps extends ComponentPropsWithoutRef<typeof Card> {
  title: string;
  noWrapText?: boolean;
  description?: string | ReactElement;
  icon?: typeof SvgIcon;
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
  icon: typeof SvgIcon;
  text: string;
  onClick: () => void;
}
