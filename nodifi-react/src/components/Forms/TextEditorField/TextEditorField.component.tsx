import { TextEditorActionButtons, TextEditorFieldProps } from '@/components';
import { TextEditorExtensions } from '@/constants';
import { Box, styled } from '@mui/material';
import { Editor } from '@tiptap/core';
import { EditorProvider } from '@tiptap/react';
import { useCallback } from 'react';

export const TextEditorField = ({ editable = true, content = '', onChange }: TextEditorFieldProps) => {
  const TextEditorContainer = styled(Box)(({ theme }) => ({
    border: '1px solid',
    borderRadius: theme.spacing(0.625),
    paddingLeft: theme.spacing(1.5),
    paddingRight: theme.spacing(1.5),
    borderColor: theme.palette.grey[400],
    overflow: 'auto',
    width: '100%',
    '&:hover': {
      borderColor: editable ? '#000' : theme.palette.grey[400],
    },
    '& .ProseMirror': {
      paddingBottom: theme.spacing(1),
      outline: 'none',
      zIndex: 2,
      '& a': {
        color: theme.palette.primary.main,
        '&:hover': {
          textDecoration: 'underline',
        },
      },
    },
  }));

  const handleContentChange = useCallback(
    ({ editor }: { editor: Editor }) => {
      if (onChange) {
        onChange(editor);
      }
    },
    [onChange]
  );

  return (
    <TextEditorContainer>
      <EditorProvider
        editable={editable}
        slotBefore={<TextEditorActionButtons />}
        extensions={TextEditorExtensions}
        onUpdate={handleContentChange}
        content={content}
      >
        <></>
      </EditorProvider>
    </TextEditorContainer>
  );
};
