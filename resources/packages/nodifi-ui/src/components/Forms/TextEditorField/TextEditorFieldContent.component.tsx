import { Box, SxProps, Theme, styled } from '@mui/material';
import { EditorContent } from '@tiptap/react';
import { ForwardedRef, useCallback } from 'react';
import { typography } from '../../../themes/typography';
import { TextEditorActionButtons } from './TextEditorActionButtons.component';
import { useTextEditorFieldContext } from './TextEditorFieldProvider.component';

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
  '.tiptap': {
    p: {
      margin: '14px 0',
    },
    ul: {
      paddingInlineStart: '20px',
      listStyle: 'revert',
    },
    ol: {
      paddingInlineStart: '20px',
      listStyle: 'revert',
    },
    h1: typography.h1,
    h2: typography.h2,
    h3: typography.h3,
    h4: typography.h4,
    h5: typography.h5,
    h6: typography.h6,
  },
}));

export interface TextEditorFieldContentProps {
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
