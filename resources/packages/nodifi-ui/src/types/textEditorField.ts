import { SvgIconComponent } from '@mui/icons-material';
import { Level } from '@tiptap/extension-heading';
import { MouseEvent } from 'react';

export type TextEditorHeadings = Level | 'paragraph';

export type TextEditorHeadingOptions = {
  label: string;
  value: TextEditorHeadings;
};

export type TextEditorAlignOptions = {
  label: string;
  value: string;
  icon: SvgIconComponent;
};

export type TextEditorActionButtonOptions = {
  name: string;
  isActive: () => boolean | undefined;
  command: (event?: MouseEvent<HTMLElement>) => void;
  icon: () => SvgIconComponent | undefined;
  disabled?: boolean;
};
