import { Theme } from '@emotion/react';
import { SvgIconComponent } from '@mui/icons-material';
import { ButtonProps, DialogProps, DrawerProps, SxProps } from '@mui/material';
import { ReactElement, ReactNode } from 'react';

export interface LayoutProviderContext {
  createModal: CreateModalFn;
  handleClose: (id: string) => void;
  updateModalOptions: (id: string, options: ModalOptions<TypeOfModalType>) => void;
}

export interface LayoutProviderProps {
  children: ReactNode;
}

export const ModalType = {
  Drawer: 'drawer',
  Dialog: 'dialog',
} as const;

export type KeyOfModalType = keyof typeof ModalType;
export type TypeOfModalType = (typeof ModalType)[KeyOfModalType];

export type CreateModalFn = (
  id: string,
  component: ReactElement,
  type: TypeOfModalType,
  options: ModalOptions<typeof type>
) => {
  id: string;
};

export type ModalActions = {
  icon?: SvgIconComponent;
  text: string;
  onClick: () => void;
  sx?: SxProps<Theme>;
  buttonProps?: ButtonProps;
};

export type Modal<T extends TypeOfModalType> = {
  id: string;
  component: ReactElement;
  open: boolean;
  type: T;
  options: ModalOptions<T>;
};

type DrawerOrDialogProps<T extends TypeOfModalType> = T extends 'drawer'
  ? Omit<DrawerProps, 'ModalProps' | 'anchor' | 'open' | 'onClose'>
  : Omit<DialogProps, 'ModalProps' | 'open' | 'onClose'>;

export type ModalOptions<T extends TypeOfModalType> = {
  modalProps?: DrawerOrDialogProps<T>;
  title?: string;
  actions?: ModalActions[];
  actionsSx?: SxProps<Theme>;
};
