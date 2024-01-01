import { Modal } from '@/constants';
import { Theme } from '@emotion/react';
import { SvgIconComponent } from '@mui/icons-material';
import { ButtonProps, SxProps } from '@mui/material';
import { ReactNode } from 'react';

export interface LayoutProviderContext {
  modals: Modals | undefined;
  openModal: OpenModalFn;
  handleClose: CloseModalFn;
  registerModal: RegisterModalFn;
}

export interface LayoutProviderProps {
  children: ReactNode;
}

export type KeyOfModal = keyof typeof Modal;
export type TypeOfModal = (typeof Modal)[KeyOfModal];

export type Modals = {
  [key in TypeOfModal]: Modal;
};

export type OpenModalFn = (id: TypeOfModal) => void;

export type CloseModalFn = (id: TypeOfModal) => void;

export type RegisterModalFn = (id: TypeOfModal) => void;

export type Modal = {
  id: string;
  open: boolean;
};

export type ModalActions = {
  icon?: SvgIconComponent;
  text: string;
  onClick: () => void;
  sx?: SxProps<Theme>;
  buttonProps?: ButtonProps;
};
