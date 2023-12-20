import { ModalActions } from '@/providers';
import { Drawer, SxProps, Theme } from '@mui/material';
import { ComponentPropsWithoutRef, ReactElement } from 'react';

export interface BaseDrawerProps extends ComponentPropsWithoutRef<typeof Drawer> {
  children?: ReactElement;
  onClose: () => void;
  title?: string;
  actionsSx?: SxProps<Theme>;
  actions?: ModalActions[];
}
