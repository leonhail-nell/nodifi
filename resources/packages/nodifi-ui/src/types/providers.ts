import { Theme } from '@emotion/react';
import { type SxProps } from '@mui/material';
import { type ButtonProps } from '@mui/material/Button';
import SvgIcon from '@mui/material/SvgIcon';
import { TypeOfEnumsPlatform } from '@nodifi/types';
import { ReactNode } from 'react';

export type ModalActions = {
  icon?: typeof SvgIcon;
  text: string;
  onClick: () => void;
  sx?: SxProps<Theme>;
  buttonProps?: ButtonProps;
};

export interface PlatformProviderContext {
  platform: TypeOfEnumsPlatform;
  isNodifi: boolean;
  isIntroducerPortal: boolean;
  isCustomerPortal: boolean;
  isAfx: boolean;
}

export interface PlatformProviderProps {
  children: ReactNode;
  platform: TypeOfEnumsPlatform;
}

export type RoleTreeViewMode = 'list' | 'tree';

export interface RoleTreeViewModeProviderContext {
  viewMode: RoleTreeViewMode;
  setViewMode: (mode: RoleTreeViewMode) => void;
  isListView: boolean;
  isTreeView: boolean;
}

export interface RoleTreeViewModeProviderProps {
  children: ReactNode;
}
