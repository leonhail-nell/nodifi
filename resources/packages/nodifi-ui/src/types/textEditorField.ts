import SvgIcon from '@mui/material/SvgIcon';
import { Level } from '@tiptap/extension-heading';
import { MouseEvent } from 'react';

export type TextEditorHeadingsType = Level | 'paragraph';

export type TextEditorHeadingOptions = {
  label: string;
  value: TextEditorHeadingsType;
};

export type TextEditorAlignOptions = {
  label: string;
  value: string;
  icon: typeof SvgIcon;
};

export type TextEditorActionButtonOptions = {
  name: string;
  isActive: () => boolean | undefined;
  command: (event?: MouseEvent<HTMLElement>) => void;
  icon: () => typeof SvgIcon | undefined;
  disabled?: boolean;
};
