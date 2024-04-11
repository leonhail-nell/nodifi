import { TextEditorActionButtons, useTextEditorFieldContext } from '@/components';
import { Box, SxProps, Theme, styled } from '@mui/material';
import { EditorContent } from '@tiptap/react';
import { ForwardedRef, useCallback } from 'react';

const TextEditorContainer = styled(Box, {
  shouldForwardProp: (prop) => prop !== 'error' && prop !== 'sx',
})<{ error?: boolean; sx?: SxProps<Theme> }>(({ theme, error, sx }) => ({
  ...{ sx },
  border: '1px solid',
  borderRadius: theme.spacing(0.625),
  paddingLeft: theme.spacing(1.5),
  paddingRight: theme.spacing(1.5),
  paddingTop: theme.spacing(0.125),
  paddingBottom: theme.spacing(0.125),
  boxSizing: 'border-box',
  borderColor: error ? `${theme.palette.error.main} !important` : theme.palette.grey[300],
  overflow: 'auto',
  '&:hover': {
    borderColor: theme.palette.text.primary,
  },
  ':focus': {
    borderColor: theme.palette.primary.main,
    borderWidth: 2,
  },
  ':focus-within': {
    borderColor: theme.palette.primary.main,
    borderWidth: 2,
    paddingLeft: theme.spacing(1.375),
    paddingRight: theme.spacing(1.375),
    paddingTop: theme.spacing(0),
    paddingBottom: theme.spacing(0),
  },
  '& .ProseMirror': {
    paddingBottom: theme.spacing(1),
    outline: 'none',
    zIndex: 2,
    overflow: 'hidden',
    '& a': {
      color: theme.palette.primary.main,
      '&:hover': {
        textDecoration: 'underline',
      },
    },
  },
}));

interface TextEditorFieldContentProps {
  innerRef: ForwardedRef<HTMLDivElement | null>;
  error?: boolean;
}

export const TextEditorFieldContent = ({ error, innerRef, ...rest }: TextEditorFieldContentProps) => {
  const { editor } = useTextEditorFieldContext();

  const handleFocus = useCallback(() => editor?.commands.focus(), [editor]);

  return (
    <TextEditorContainer error={error} {...rest} onClick={handleFocus}>
      {editor && <TextEditorActionButtons />}

      <EditorContent innerRef={innerRef} editor={editor} />
    </TextEditorContainer>
  );
};
