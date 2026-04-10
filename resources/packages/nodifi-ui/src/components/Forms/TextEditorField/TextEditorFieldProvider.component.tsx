import Link from '@tiptap/extension-link';
import TaskItem from '@tiptap/extension-task-item';
import TaskList from '@tiptap/extension-task-list';
import TextAlign from '@tiptap/extension-text-align';
import Underline from '@tiptap/extension-underline';
import { Editor, EditorEvents, useEditor } from '@tiptap/react';
import StarterKit from '@tiptap/starter-kit';
import { ReactNode, createContext, useCallback, useContext, useEffect } from 'react';
import { LinkMenuHandler } from './TextEditorCustomExtensions';
import { TextEditorFieldProps } from './TextEditorField.component';

interface TextEditorFieldContextInterface {
  editor: Editor | null;
  isScratchPad?: boolean;
}

interface TextEditorFieldProviderProps extends TextEditorFieldProps {
  children: ReactNode;
}

const TextEditorFieldContext = createContext<TextEditorFieldContextInterface | null>(null);

export const TextEditorFieldProvider = ({
  children,
  onChange,
  onBlur,
  editable,
  value,
  isScratchPad,
}: TextEditorFieldProviderProps) => {
  const TextEditorExtensions = [
    StarterKit.configure(),
    Underline,
    TextAlign.configure({
      types: ['heading', 'paragraph'],
    }),
    Link,
    LinkMenuHandler,
    TaskList,
    TaskItem.configure({
      nested: true,
    }),
  ];

  const handleContentChange = useCallback(
    (props: EditorEvents['update']) => {
      onChange?.(props.editor?.getHTML());
    },
    [onChange]
  );

  const handleBlur = useCallback(() => {
    onBlur?.();
  }, [onBlur]);

  const editor = useEditor({
    extensions: TextEditorExtensions,
    editable: editable,
    onUpdate: handleContentChange,
    onBlur: handleBlur,
  });

  // Support disabling the editor during certain loading states
  useEffect(() => {
    if (editor && editor.isEditable !== editable) {
      editor.setEditable(editable ?? true);
    }
  }, [editor, editable]);

  useEffect(() => {
    if (!editor) return;
    const { from, to } = editor.state.selection;

    editor.commands.setContent(value || '', false, {
      preserveWhitespace: 'full',
    });

    editor.commands.setTextSelection({ from, to });
  }, [editor, value]);

  return <TextEditorFieldContext.Provider value={{ editor, isScratchPad }}>{children}</TextEditorFieldContext.Provider>;
};

export const useTextEditorFieldContext = () => {
  const context = useContext(TextEditorFieldContext);

  if (!context) {
    throw new Error('useTextEditorFieldContext must be used within a TextEditorFieldProvider');
  }

  return context;
};
