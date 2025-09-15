import { useChat } from '@ai-sdk/react';
import Send from '@mui/icons-material/Send';
import { Box, Button, CircularProgress, Stack, TextField, Typography } from '@mui/material';
import { InsightsEnumsFeedbackRating, TypeOfInsightsEnumsFeedbackRating } from '@nodifi/types';
import { useIsFirstRender } from '@nodifi/ui';
import { DefaultChatTransport, UIMessage } from 'ai';
import { useCallback, useEffect, useRef, useState } from 'react';
import ReactMarkdown from 'react-markdown';
import { markdownComponents } from '../config/reactMarkdown';
import { TextMaxLength } from '../constants';
import { useCreateInteractionMessageFeedback } from '../hooks/useCreateInteractionMessageFeedback';
import { useUpdateInteractionMessageFeedback } from '../hooks/useUpdateInteractionMessageFeedback';
import { getCsrfToken } from '../utils/getCsrfToken';
import { MessageFeedbackActions } from './MessageFeedbackActions';
import { MessageFeedbackForm } from './MessageFeedbackForm';

type AiChatProps = {
  interactionId?: string;
  messageHistory?: UIMessage<App.Insights.Data.Responses.InteractionMessageMetadataData>[];
};

export const AiChat = ({ interactionId, messageHistory = [] }: AiChatProps) => {
  const [input, setInput] = useState('');
  const contentRef = useRef<HTMLDivElement>(null);
  const editPaneRef = useRef<HTMLDivElement>(null);
  const [editingMessageId, setEditingMessageId] = useState<string>();
  const isFirstRender = useIsFirstRender();
  const { mutate: createInteractionMessageFeedback } = useCreateInteractionMessageFeedback();
  const { mutate: updateInteractionMessageFeedback, isPending } = useUpdateInteractionMessageFeedback();

  const { messages, sendMessage, status, setMessages } = useChat({
    messages: messageHistory,
    transport: new DefaultChatTransport({
      api: `/api/v2/insights/interactions/${interactionId}/messages/retrieve-and-converse`,
      headers: {
        'X-XSRF-TOKEN': getCsrfToken(),
      },
      credentials: 'include',
      prepareSendMessagesRequest: ({ messages }) => {
        const message = messages[messages.length - 1].parts[0];
        return {
          body: {
            content: message.type === 'text' ? message.text : '',
          },
        };
      },
    }),
  });

  const handleCloseEditPane = useCallback(() => {
    setEditingMessageId(undefined);
  }, []);

  const handleUpdateInteractionMessageFeedback = useCallback(
    (comment: string) => {
      if (!editingMessageId) {
        return console.error('No message is being edited');
      }

      updateInteractionMessageFeedback(
        {
          interactionMessageId: editingMessageId,
          rating: InsightsEnumsFeedbackRating.Helpful,
          comment,
        },
        {
          onSuccess: () => handleCloseEditPane(),
        }
      );
    },
    [editingMessageId, handleCloseEditPane, updateInteractionMessageFeedback]
  );

  const scrollEditPaneIntoViewAndFocus = useCallback(() => {
    if (editPaneRef.current) {
      editPaneRef.current.scrollIntoView({
        block: 'center',
        behavior: 'smooth',
      });
    }

    setTimeout(() => {
      editPaneRef.current?.focus();
    }, 100);
  }, []);

  const handleCreateMessageFeedback = useCallback(
    (messageId: string, rating: TypeOfInsightsEnumsFeedbackRating) => {
      setEditingMessageId(messageId);

      setTimeout(() => {
        scrollEditPaneIntoViewAndFocus();
      }, 100);

      createInteractionMessageFeedback(
        {
          interactionMessageId: messageId,
          rating,
        },
        {
          onSuccess: () => {
            setMessages((prevMessages) =>
              prevMessages.map((msg) => (msg.id === messageId ? { ...msg, metadata: { rating } } : msg))
            );
          },
        }
      );
    },
    [createInteractionMessageFeedback, scrollEditPaneIntoViewAndFocus, setMessages]
  );

  useEffect(() => {
    if (
      (contentRef.current && isFirstRender) ||
      (contentRef.current && status === 'streaming') ||
      (contentRef.current && status === 'submitted')
    ) {
      setTimeout(() => {
        contentRef.current?.scrollTo({
          top: contentRef.current.scrollHeight,
          behavior: 'smooth',
        });
      }, 250);
    }
  }, [isFirstRender, messages, status]);

  useEffect(() => {
    if (editPaneRef.current) {
      editPaneRef.current.scrollIntoView({
        block: 'center',
        behavior: 'smooth',
      });
    }

    setTimeout(() => {
      editPaneRef.current?.focus();
    }, 500);
  }, [editingMessageId]);

  return (
    <Stack spacing={2} flexGrow={1} paddingBottom={2} overflow={'hidden'}>
      <Stack
        spacing={2}
        height={'100%'}
        sx={{
          backgroundColor: '#f8f9fc',
          borderColor: '#D4DAED',
          borderStyle: 'solid',
          borderWidth: '1px',
          borderRadius: 1,
          padding: 2,
        }}
      >
        <Stack direction={'row'} alignItems={'center'} spacing={1}>
          <Box sx={{ width: '40px', height: '40px' }}>
            <Box component={'img'} src={'/assets/img/nodifi-ai-icon.svg'} sx={{ width: '100%', height: '100%' }} />
          </Box>

          <Stack>
            <Typography
              sx={{
                color: '#4658CB',
                fontFamily: 'Rubik',
                fontSize: '20px',
                fontWeight: 500,
              }}
            >
              Nodifi Intelligence
            </Typography>

            <Typography variant={'body2'}>Interaction: {interactionId}</Typography>
          </Stack>
        </Stack>

        <Stack spacing={1} height={'100%'} overflow={'auto'} ref={contentRef}>
          <Box color={'#4658CB'} marginRight={8} fontFamily={'Rubik'}>
            Describe the lending scenario you want to find a lender for.
          </Box>

          {messages.map((message) => (
            <Box key={message.id}>
              {message.role === 'user'
                ? message.parts.map(
                    (part, index) =>
                      part.type === 'text' && (
                        <Box
                          key={index}
                          padding={1.5}
                          sx={(theme) => ({
                            backgroundColor: theme.palette.grey[200],
                            borderRadius: 1,
                            marginLeft: 3,
                            whiteSpace: 'pre-wrap',
                            wordBreak: 'break-word',
                          })}
                        >
                          {part.text}
                        </Box>
                      )
                  )
                : undefined}
              {message.role === 'assistant' ? (
                <>
                  {message.parts.map(
                    (part, index) =>
                      part.type === 'text' && (
                        <Box
                          key={index}
                          marginTop={1}
                          marginRight={8}
                          sx={{
                            color: '#4658CB',
                            fontFamily: 'Rubik',
                            '& *': {
                              color: 'inherit',
                              fontFamily: 'inherit',
                            },
                          }}
                        >
                          <ReactMarkdown components={markdownComponents}>{part.text}</ReactMarkdown>
                        </Box>
                      )
                  )}

                  <MessageFeedbackActions
                    message={message}
                    editingMessageId={editingMessageId}
                    feedbackType={message.metadata?.rating}
                    onClickFeedback={handleCreateMessageFeedback}
                  />

                  {editingMessageId === message.id && (
                    <MessageFeedbackForm
                      editPaneRef={editPaneRef}
                      onClose={handleCloseEditPane}
                      onSubmit={handleUpdateInteractionMessageFeedback}
                      isSubmitting={isPending}
                    />
                  )}
                </>
              ) : null}
            </Box>
          ))}
          {status === 'submitted' && (
            <Box sx={{ height: '75px', width: '75px', padding: 2 }}>
              <CircularProgress />
            </Box>
          )}
        </Stack>

        <Box
          component={'form'}
          onSubmit={(e) => {
            e.preventDefault();
            if (input.trim()) {
              sendMessage({ text: input });
              setInput('');
            }
          }}
        >
          <Stack spacing={2}>
            <TextField
              fullWidth
              value={input}
              onChange={(e) => setInput(e.target.value)}
              disabled={status !== 'ready'}
              placeholder="Your message..."
              multiline
              rows={3}
              sx={{
                backgroundColor: 'white',
              }}
              slotProps={{
                input: {
                  inputProps: {
                    maxLength: TextMaxLength,
                  },
                },
              }}
            />

            <Stack direction={'row'} justifyContent={'flex-end'}>
              <Button
                type="submit"
                variant={'light'}
                disabled={status !== 'ready'}
                sx={{ paddingLeft: 0, paddingRight: 0, minWidth: 40, backgroundColor: '#EBE7F8' }}
              >
                <Send sx={{ color: '#4658CB' }} />
              </Button>
            </Stack>
          </Stack>
        </Box>
      </Stack>
    </Stack>
  );
};
