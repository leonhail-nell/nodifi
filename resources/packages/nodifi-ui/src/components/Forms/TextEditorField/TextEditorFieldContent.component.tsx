import { Box, Skeleton, Stack, SxProps, Theme, styled } from '@mui/material';
import { EditorContent } from '@tiptap/react';
import { ForwardedRef, ReactNode, useCallback } from 'react';
import { typography } from '../../../themes/typography';
import { TextEditorActionButtons } from './TextEditorActionButtons.component';
import { useTextEditorFieldContext } from './TextEditorFieldProvider.component';

const TextEditorContainer = styled(Box, {
  shouldForwardProp: (prop) => prop !== 'error' && prop !== 'sx' && prop !== 'isScratchPad',
})<{ error?: boolean; sx?: SxProps<Theme>; isScratchPad?: boolean }>(({ theme, error, sx, isScratchPad }) => ({
  ...{ sx },
  border: isScratchPad ? 'none' : '1px solid',
  borderRadius: theme.spacing(0.625),
  paddingLeft: isScratchPad ? 0 : theme.spacing(1.5),
  paddingRight: isScratchPad ? 0 : theme.spacing(1.5),
  paddingTop: theme.spacing(0.125),
  paddingBottom: theme.spacing(0.125),
  boxSizing: 'border-box',
  borderColor: error ? `${theme.palette.error.main} !important` : theme.palette.grey[300],
  overflow: 'auto',
  '&:hover': {
    borderColor: isScratchPad ? 'transparent' : theme.palette.text.primary,
  },
  ':focus': {
    borderColor: isScratchPad ? 'transparent' : theme.palette.primary.main,
    borderWidth: isScratchPad ? 0 : 2,
  },
  ':focus-within': {
    borderColor: isScratchPad ? 'transparent' : theme.palette.primary.main,
    borderWidth: isScratchPad ? 0 : 2,
    paddingLeft: isScratchPad ? 0 : theme.spacing(1.375),
    paddingRight: isScratchPad ? 0 : theme.spacing(1.375),
    paddingTop: theme.spacing(0),
    paddingBottom: theme.spacing(0),
  },
  '& .ProseMirror': {
    paddingBottom: theme.spacing(1),
    outline: 'none',
    zIndex: 2,
    overflow: 'hidden',
    overflowWrap: 'break-word',
    wordBreak: 'break-word',
    '& a': {
      color: theme.palette.primary.main,
      '&:hover': {
        textDecoration: 'underline',
      },
    },
  },
  '.tiptap': {
    marginTop: theme.spacing(2),
    'h1, h2, h3, h4, h5, h6': {
      marginTop: 0,
      marginBottom: '0.75rem',
      lineHeight: 1.2,
    },
    p: {
      margin: '0 0 1rem 0',
    },
    ul: {
      paddingInlineStart: '20px',
      listStyle: 'revert',
    },
    ol: {
      paddingInlineStart: '20px',
      listStyle: 'revert',
    },
    'li > *': {
      margin: 0,
    },
    'ul[data-type="taskList"]': {
      listStyle: 'none',
      padding: 0,
      '& li': {
        display: 'flex',
        alignItems: 'flex-start',
        paddingBlock: theme.spacing(0.5),
        '& > label': {
          marginRight: theme.spacing(1),
          userSelect: 'none',
        },
        '& > div': {
          flex: 1,
          '& > p': {
            margin: 0,
          },
        },
      },
    },
  },
  h1: typography.h1,
  h2: typography.h2,
  h3: typography.h3,
  h4: typography.h4,
  h5: typography.h5,
  h6: typography.h6,
}));

interface TextEditorFieldContentProps {
  innerRef: ForwardedRef<HTMLDivElement | null>;
  error?: boolean;
  isLoading?: boolean;
  toolbarAction?: ReactNode;
}

export const TextEditorFieldContent = ({
  error,
  isLoading,
  innerRef,
  toolbarAction,
  ...rest
}: TextEditorFieldContentProps) => {
  const { editor, isScratchPad } = useTextEditorFieldContext();

  const handleFocus = useCallback(() => editor?.commands.focus(), [editor]);

  return (
    <TextEditorContainer error={error} isScratchPad={isScratchPad} {...rest} onClick={handleFocus}>
      {editor && <TextEditorActionButtons toolbarAction={toolbarAction} />}

      {isLoading ? (
        <Stack spacing={1} sx={{ py: 1.75 }}>
          <Skeleton variant={'text'} sx={{ fontSize: '1rem' }} />
          <Skeleton variant={'text'} sx={{ fontSize: '1rem', width: '80%' }} />
          <Skeleton variant={'text'} sx={{ fontSize: '1rem', width: '60%' }} />
        </Stack>
      ) : (
        <EditorContent innerRef={innerRef} editor={editor} />
      )}
    </TextEditorContainer>
  );
};
