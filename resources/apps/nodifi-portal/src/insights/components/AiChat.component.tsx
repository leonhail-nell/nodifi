import { useChat } from '@ai-sdk/react';
import History from '@mui/icons-material/History';
import Send from '@mui/icons-material/Send';
import Tune from '@mui/icons-material/Tune';
import { alpha, Box, Button, IconButton, Stack, TextField, Typography } from '@mui/material';
import { InsightsEnumsFeedbackRating, TypeOfInsightsEnumsFeedbackRating } from '@nodifi/types';
import { useIsFirstRender } from '@nodifi/ui';
import { DefaultChatTransport, UIMessage } from 'ai';
import { useCallback, useEffect, useRef, useState } from 'react';
import ReactMarkdown from 'react-markdown';
import { markdownComponents } from '../config/reactMarkdown';
import { TextMaxLength } from '../constants';
import { AiBoxShadow, AiGradient, AiPrimaryColour, ChatStatus, UiMessageRole } from '../constants/insights';
import { useCreateInteractionMessageFeedback } from '../hooks/useCreateInteractionMessageFeedback';
import { useDeleteInteractionMessageFeedback } from '../hooks/useDeleteInteractionMessageFeedback';
import { useUpdateInteractionMessageFeedback } from '../hooks/useUpdateInteractionMessageFeedback';
import { getCsrfToken } from '../utils/getCsrfToken';
import { ChatErrorMessage } from './ChatErrorMessage.component';
import { LoadingDots } from './LoadingDots.component';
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
  const { mutate: deleteInteractionMessageFeedback } = useDeleteInteractionMessageFeedback();

  const { messages, sendMessage, status, setMessages, regenerate } = useChat({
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

  const handleDeleteFeedback = useCallback(
    (messageId: string) => {
      deleteInteractionMessageFeedback(
        {
          interactionMessageId: messageId,
        },
        {
          onSuccess: () => {
            setMessages((prevMessages) =>
              prevMessages.map((msg) => (msg.id === messageId ? { ...msg, metadata: { rating: null } } : msg))
            );
            setEditingMessageId(undefined);
          },
        }
      );
    },
    [deleteInteractionMessageFeedback, setMessages]
  );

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
      (contentRef.current && status === ChatStatus.Streaming) ||
      (contentRef.current && status === ChatStatus.Submitted) ||
      (contentRef.current && status === ChatStatus.Error)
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
    <Stack spacing={2} flexGrow={1} padding={1.5} overflow={'hidden'}>
      <Stack
        spacing={2}
        height={'100%'}
        sx={(theme) => ({
          backgroundColor: theme.palette.grey[50],
          boxShadow: AiBoxShadow.primary,
          borderColor: 'white',
          borderStyle: 'solid',
          borderWidth: '3px',
          borderRadius: 1,
          padding: 2,
        })}
      >
        <Stack direction={'row'} alignItems={'center'} spacing={1}>
          <Box sx={{ width: '24px', height: '24px' }}>
            <Box component={'img'} src={'/assets/img/nodifi-ai-icon.svg'} sx={{ width: '100%', height: '100%' }} />
          </Box>

          <Typography
            sx={{
              fontSize: '20px',
              fontWeight: 600,
              color: AiPrimaryColour,
            }}
          >
            Nodifi Insights
          </Typography>
        </Stack>

        <Stack spacing={1} height={'100%'} overflow={'auto'} ref={contentRef}>
          <Box marginRight={8}>
            <Typography>
              Need to find a lender for your unique situation? Tell me about your scenario and I&apos;ll help you find a
              match.
            </Typography>
          </Box>

          <Stack spacing={2}>
            {messages.map((message, index) => (
              <Box key={message.id}>
                {message.role === UiMessageRole.User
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
                {message.role === UiMessageRole.Assistant ? (
                  <>
                    {message.parts.map(
                      (part, index) =>
                        part.type === 'text' && (
                          <Box key={index} marginRight={8} marginY={1}>
                            <ReactMarkdown components={markdownComponents}>{part.text}</ReactMarkdown>
                          </Box>
                        )
                    )}

                    {(status === ChatStatus.Ready || messages.length - 1 !== index) && (
                      <MessageFeedbackActions
                        message={message}
                        onClickCopyResponse={() => {
                          if (message.parts[0]?.type === 'text') {
                            navigator.clipboard.writeText(message.parts[0].text);
                          }
                        }}
                        onClickFeedback={(rating) =>
                          message.metadata?.rating
                            ? handleDeleteFeedback(message.id)
                            : handleCreateMessageFeedback(message.id, rating)
                        }
                      />
                    )}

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
          </Stack>

          {status === ChatStatus.Submitted && <LoadingDots />}

          {status === ChatStatus.Error && <ChatErrorMessage onRetry={regenerate} />}
        </Stack>

        <Box
          name={'chat-input-form'}
          component={'form'}
          onSubmit={(e) => {
            e.preventDefault();
            if (input.trim()) {
              sendMessage({ text: input });
              setInput('');
            }
          }}
        >
          <Stack spacing={1}>
            <Box sx={{ position: 'relative' }}>
              <TextField
                fullWidth
                value={input}
                onChange={(e) => setInput(e.target.value)}
                disabled={status !== ChatStatus.Ready}
                placeholder="Ask Nodifi Insights ..."
                multiline
                maxRows={5}
                onKeyDown={(e) => {
                  if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    if (input.trim()) {
                      sendMessage({ text: input });
                      setInput('');
                    }
                  }
                }}
                slotProps={{
                  input: {
                    inputProps: {
                      maxLength: TextMaxLength,
                    },
                  },
                }}
                sx={(theme) => ({
                  '& .MuiOutlinedInput-notchedOutline': {
                    boxShadow: AiBoxShadow.primary,
                  },
                  '& .MuiOutlinedInput-root': {
                    borderRadius: 2,
                    paddingRight: 7,
                    '&:hover .MuiOutlinedInput-notchedOutline': {
                      borderColor: theme.palette.primary.main,
                      transition: 'all 0.3s',
                    },
                  },
                })}
              />

              <Button
                type="submit"
                size={'small'}
                sx={(theme) => ({
                  position: 'absolute',
                  top: 10,
                  right: 10,
                  height: 34,
                  width: 34,
                  borderRadius: 2,
                  background: AiGradient.background,
                  boxShadow: AiBoxShadow.primary,
                  borderStyle: 'solid',
                  borderColor: 'white',
                  borderWidth: 2,
                  border: '2px solid white',
                  p: 1,
                  minWidth: 'unset',
                  zIndex: 20,
                  '&:hover': {
                    borderColor: theme.palette.primary.main,
                    backgroundColor: alpha(theme.palette.primary.main, 0.15),
                  },
                })}
                disabled={status !== ChatStatus.Ready}
              >
                <Send color={'primary'} fontSize={'small'} />
              </Button>
            </Box>

            <Stack direction={'row'} spacing={1} justifyContent={'space-between'}>
              <Typography variant={'small'}>
                This AI tool is to be used as a guide only and is not to be considered as formal advice.
              </Typography>

              <Box>
                <IconButton>
                  <History />
                </IconButton>

                <IconButton>
                  <Tune />
                </IconButton>
              </Box>
            </Stack>
          </Stack>
        </Box>
      </Stack>
    </Stack>
  );
};
