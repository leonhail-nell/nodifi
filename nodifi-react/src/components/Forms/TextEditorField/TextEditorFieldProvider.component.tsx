import { TextEditorExtensions } from '@/constants';
import { Editor, EditorEvents, useEditor } from '@tiptap/react';
import { ReactNode, createContext, useCallback, useContext, useMemo } from 'react';
import { TextEditorFieldProps } from './TextEditorField.types';

interface TextEditorFieldContextInterface {
  editor: Editor | null;
}

interface TextEditorFieldProviderProps extends TextEditorFieldProps {
  children: ReactNode;
}

export const TextEditorFieldContext = createContext<TextEditorFieldContextInterface | null>(null);

export const TextEditorFieldProvider = ({
  children,
  onChange,
  onBlur,
  editable,
  value,
}: TextEditorFieldProviderProps) => {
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
    content: value,
    onUpdate: handleContentChange,
    onBlur: handleBlur,
  });

  const contextValue = useMemo(
    () => ({
      editor,
    }),
    [editor]
  );

  return <TextEditorFieldContext.Provider value={contextValue}>{children}</TextEditorFieldContext.Provider>;
};

export const useTextEditorFieldContext = () => {
  const context = useContext(TextEditorFieldContext);

  if (!context) {
    throw new Error('useTextEditorFieldContext must be used within a TextEditorFieldProvider');
  }

  return context;
};
