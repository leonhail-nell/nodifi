import { Editor } from '@tiptap/core';

export type TextEditorFieldProps = {
  content: string;
  editable: boolean;
  onChange?: (editor: Editor) => void;
};
