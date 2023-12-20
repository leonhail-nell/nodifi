import { ModalActions } from '@/providers';
import { Dialog, SxProps, Theme } from '@mui/material';
import { ComponentPropsWithoutRef, ReactElement } from 'react';

export interface BaseDialogProps extends ComponentPropsWithoutRef<typeof Dialog> {
  children?: ReactElement;
  onClose: () => void;
  title?: string;
  actionsSx?: SxProps<Theme>;
  actions?: ModalActions[];
}
