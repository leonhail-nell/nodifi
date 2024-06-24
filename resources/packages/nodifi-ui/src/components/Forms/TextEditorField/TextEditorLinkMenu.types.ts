import { type PopperProps } from '@mui/material';
import { Editor } from '@tiptap/core';

export interface TextEditorLinkMenuProps extends PopperProps {
  editor: Editor;
}
