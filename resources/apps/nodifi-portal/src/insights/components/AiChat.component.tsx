import { useChat } from '@ai-sdk/react';
import Close from '@mui/icons-material/Close';
import Fullscreen from '@mui/icons-material/Fullscreen';
import FullscreenExit from '@mui/icons-material/FullscreenExit';
import Send from '@mui/icons-material/Send';
import { alpha, Box, Button, Container, IconButton, Stack, TextField, Typography } from '@mui/material';
import { InsightsEnumsFeedbackRating, InsightsEnumsRole, TypeOfInsightsEnumsFeedbackRating } from '@nodifi/types';
import { useIsFirstRender } from '@nodifi/ui';
import { useQueryClient } from '@tanstack/react-query';
import { DefaultChatTransport, UIMessage } from 'ai';
import { FormEvent, Fragment, useCallback, useEffect, useRef, useState } from 'react';
import { Streamdown } from 'streamdown';
import { markdownComponents } from '../config/reactMarkdown';
import {
  AiBoxShadow,
  AiGradient,
  AiPrimaryColour,
  ChatStatus,
  TextMaxLength,
  UiMessageRole,
} from '../constants/insights';
import { useCreateInteractionMessageFeedback } from '../hooks/useCreateInteractionMessageFeedback';
import { useDeleteInteractionMessageFeedback } from '../hooks/useDeleteInteractionMessageFeedback';
import { useUpdateInteractionMessageFeedback } from '../hooks/useUpdateInteractionMessageFeedback';
import { getCsrfToken } from '../utils/getCsrfToken';
import { AiChatMenu } from './AiChat/AiChatMenu.component';
import { ConversationHistoryOverlay } from './AiChat/ConversationHistoryOverlay.component';
import { OptionsOverlay } from './AiChat/OptionsOverlay.component';
import { Panel } from './AiChat/Panel.component';
import { PromptOverlay } from './AiChat/PromptOverlay.component';
import { ChatErrorMessage } from './ChatErrorMessage.component';
import { LoadingDots } from './LoadingDots.component';
import { MessageFeedbackActions } from './MessageFeedbackActions';
import { MessageFeedbackForm } from './MessageFeedbackForm';

type AiChatProps = {
  interactionId?: string;
  messageHistory?: UIMessage<App.Insights.Data.Responses.InteractionMessageMetadataData>[];
  onFullscreen?: () => void;
  onExitFullscreen?: () => void;
  onClose?: () => void;
  isFullscreen?: boolean;
};

export const AiChat = ({
  interactionId,
  onFullscreen,
  onExitFullscreen,
  isFullscreen,
  onClose,
  messageHistory = [],
}: AiChatProps) => {
  const interactionIdRef = useRef(interactionId);

  const [input, setInput] = useState('');
  const contentRef = useRef<HTMLDivElement>(null);
  const editPaneRef = useRef<HTMLDivElement>(null);
  const [editingMessageId, setEditingMessageId] = useState<string>();
  const [isHistoryPanelOpen, setIsHistoryPanelOpen] = useState(false);
  const [isOptionsPanelOpen, setIsOptionsPanelOpen] = useState(false);
  const [isPromptPanelOpen, setIsPromptPanelOpen] = useState(false);
  const [prompts, setPrompts] = useState<{ systemRole: string | null; taskPrompt: string | null }>({
    systemRole: null,
    taskPrompt: null,
  });
  const isFirstRender = useIsFirstRender();
  const { mutate: createInteractionMessageFeedback } = useCreateInteractionMessageFeedback();
  const { mutate: updateInteractionMessageFeedback, isPending } = useUpdateInteractionMessageFeedback();
  const { mutate: deleteInteractionMessageFeedback } = useDeleteInteractionMessageFeedback();
  const queryClient = useQueryClient();

  const { messages, sendMessage, status, setMessages, regenerate } = useChat({
    messages: messageHistory,
    onFinish: ({ message }) => {
      if (message.metadata?.interactionId !== interactionIdRef.current) {
        interactionIdRef.current = message.metadata?.interactionId;
      }

      queryClient.invalidateQueries({ queryKey: ['insights', 'interactions'] });
    },
    onError: (error) => {
      console.error('Error in AI chat:', error);
    },
    transport: new DefaultChatTransport({
      api: `/api/v2/insights/interactions/knowledge-base/chat`,
      headers: {
        'X-XSRF-TOKEN': getCsrfToken(),
      },
      credentials: 'include',
      prepareSendMessagesRequest: ({ messages, body }) => {
        const message = messages[messages.length - 1].parts[0];
        return {
          body: {
            ...body,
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

  // TODO: This appears to be causing issues with scrolling and focusing the input
  // const scrollEditPaneIntoViewAndFocus = useCallback(() => {
  //   if (editPaneRef.current) {
  //     editPaneRef.current.scrollIntoView({
  //       // block: 'start',
  //       // behavior: 'smooth',
  //     });
  //   }

  //   setTimeout(() => {
  //     editPaneRef.current?.focus();
  //   }, 50);
  // }, []);

  const handleDeleteFeedback = useCallback(
    (messageId: string) => {
      deleteInteractionMessageFeedback(
        {
          interactionMessageId: messageId,
        },
        {
          onSuccess: () => {
            setMessages((prevMessages) =>
              prevMessages.map((msg) =>
                msg.id === messageId
                  ? { ...msg, metadata: { rating: null, interactionId: msg.metadata?.interactionId ?? '' } }
                  : msg
              )
            );
            setEditingMessageId(undefined);
          },
        }
      );
    },
    [deleteInteractionMessageFeedback, setMessages]
  );

  const handleUpdatePrompts = useCallback(
    (newPrompts: { systemRole: string; taskPrompt: string }) => {
      setPrompts(newPrompts);
    },
    [setPrompts]
  );

  const handleCreateMessageFeedback = useCallback(
    (messageId: string, rating: TypeOfInsightsEnumsFeedbackRating) => {
      setEditingMessageId(messageId);

      // setTimeout(() => {
      //   scrollEditPaneIntoViewAndFocus();
      // }, 250);

      createInteractionMessageFeedback(
        {
          interactionMessageId: messageId,
          rating,
        },
        {
          onSuccess: () => {
            setMessages((prevMessages) =>
              prevMessages.map((msg) =>
                msg.id === messageId
                  ? { ...msg, metadata: { rating, interactionId: msg.metadata?.interactionId ?? '' } }
                  : msg
              )
            );
          },
        }
      );
    },
    [createInteractionMessageFeedback, setMessages]
  );

  const handleNewConversation = useCallback(() => {
    interactionIdRef.current = undefined;
    setMessages([]);
    setInput('');
    setPrompts({ systemRole: null, taskPrompt: null });
  }, [setMessages, setInput]);

  const handleClickPromptSettings = useCallback(() => {
    setIsPromptPanelOpen((prev) => !prev);
  }, []);

  const handleClickConversationHistory = useCallback(() => {
    setIsHistoryPanelOpen((prev) => !prev);
  }, []);

  const handleClickOptions = useCallback(() => {
    setIsOptionsPanelOpen((prev) => !prev);
  }, []);

  const handleChangeInteraction = useCallback(
    (interaction: App.Insights.Data.Responses.InteractionData) => {
      const messages: UIMessage<App.Insights.Data.Responses.InteractionMessageMetadataData>[] =
        interaction.messages.map((message) => ({
          id: message.id,
          role: message.role === InsightsEnumsRole.User ? 'user' : 'assistant',
          metadata: message.metadata,
          parts: [
            {
              type: 'text',
              text: message.content,
            },
          ],
          createdAt: message.createdAt ? new Date(message.createdAt) : undefined,
        }));

      setMessages(messages);
      setPrompts({
        systemRole: interaction.systemRole ?? null,
        taskPrompt: interaction.taskPrompt ?? null,
      });
      interactionIdRef.current = interaction.id;
    },
    [setMessages]
  );

  const handleSubmitChatForm = useCallback(
    (e?: FormEvent<HTMLFormElement>) => {
      e?.preventDefault();

      if (input.trim()) {
        sendMessage(
          {
            text: input,
          },
          {
            body: {
              ...(interactionIdRef.current ? { interactionId: interactionIdRef.current } : {}),
              ...(prompts.systemRole ? { systemRole: prompts.systemRole } : {}),
              ...(prompts.taskPrompt ? { taskPrompt: prompts.taskPrompt } : {}),
            },
          }
        );
        setInput('');
      }
    },
    [input, prompts, sendMessage]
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

  // TODO: commenting this out for now as it appears to be causing issues with scrolling and focusing the input
  // useEffect(() => {
  //   if (editPaneRef.current) {
  //     editPaneRef.current.scrollIntoView({
  //       block: 'center',
  //       behavior: 'smooth',
  //     });
  //   }
  //   setTimeout(() => {
  //     editPaneRef.current?.focus();
  //   }, 500);
  // }, [editingMessageId]);

  return (
    <Stack flex={1} minHeight={0} padding={2} height={'100%'} width={'100%'}>
      <Panel>
        <Container component={Stack} spacing={2} height={'100%'} minHeight={0} disableGutters>
          <Stack direction={'row'} alignItems={'center'} spacing={1}>
            <Box sx={{ width: '24px', height: '24px' }}>
              <Box component={'img'} src={'/assets/img/nodifi-ai-icon.svg'} sx={{ width: '100%', height: '100%' }} />
            </Box>

            <Typography
              sx={{
                flexGrow: 1,
                fontSize: '20px',
                fontWeight: 600,
                color: AiPrimaryColour,
              }}
            >
              Nodifi Insights
            </Typography>

            <Stack direction={'row'} spacing={1} alignItems={'center'}>
              {isFullscreen ? (
                <IconButton onClick={onExitFullscreen}>
                  <FullscreenExit />
                </IconButton>
              ) : (
                <IconButton onClick={onFullscreen}>
                  <Fullscreen />
                </IconButton>
              )}

              <IconButton onClick={onClose}>
                <Close />
              </IconButton>
            </Stack>
          </Stack>

          <Stack spacing={1} ref={contentRef} flex={1} overflow={'auto'}>
            <Box marginRight={8}>
              <Typography>
                Need to find a lender for your unique situation? Tell me about your scenario and I&apos;ll help you find
                a match.
              </Typography>
            </Box>

            <Stack id={'scrollable-area'} spacing={1}>
              {messages.map((message, index) => {
                if (message.role === UiMessageRole.User) {
                  return message.parts.map(
                    (part, index) =>
                      part.type === 'text' && (
                        <Box
                          key={index}
                          padding={1.5}
                          sx={(theme) => ({
                            backgroundColor: theme.palette.grey[200],
                            borderRadius: 1,
                            marginLeft: 2,
                            whiteSpace: 'pre-wrap',
                            wordBreak: 'break-word',
                          })}
                        >
                          {part.text}
                        </Box>
                      )
                  );
                }

                if (message.role === UiMessageRole.Assistant) {
                  return (
                    <Fragment key={message.id}>
                      {message.parts.map(
                        (part, index) =>
                          part.type === 'text' && (
                            <Box key={index} marginRight={8} marginY={1}>
                              <Streamdown components={markdownComponents}>{part.text}</Streamdown>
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

                      {/* {editingMessageId === message.id && ( */}
                      <MessageFeedbackForm
                        isOpen={editingMessageId === message.id}
                        editPaneRef={editPaneRef}
                        onClose={handleCloseEditPane}
                        onSubmit={handleUpdateInteractionMessageFeedback}
                        isSubmitting={isPending}
                      />
                      {/* )} */}
                    </Fragment>
                  );
                }
                return null;
              })}
            </Stack>

            {status === ChatStatus.Submitted && <LoadingDots />}

            {status === ChatStatus.Error && <ChatErrorMessage onRetry={regenerate} />}
          </Stack>

          <Box name={'chat-input-form'} component={'form'} onSubmit={handleSubmitChatForm}>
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
                      handleSubmitChatForm();
                    }
                  }}
                  slotProps={{
                    input: {
                      inputProps: {
                        maxLength: TextMaxLength,
                      },
                    },
                  }}
                  sx={{
                    '& .MuiOutlinedInput-notchedOutline': {
                      boxShadow: AiBoxShadow.primary,
                    },
                    '& .MuiOutlinedInput-root': {
                      borderRadius: 2,
                      paddingRight: 7,
                      '&:hover .MuiOutlinedInput-notchedOutline': {
                        borderColor: AiPrimaryColour,
                        transition: 'all 0.3s',
                      },
                    },
                  }}
                />

                <Button
                  type="submit"
                  size={'small'}
                  sx={{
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
                      borderColor: AiPrimaryColour,
                      backgroundColor: alpha(AiPrimaryColour, 0.15),
                    },
                  }}
                  disabled={status !== ChatStatus.Ready}
                >
                  <Send color={'primary'} fontSize={'small'} />
                </Button>
              </Box>

              <Stack direction={'row'} spacing={1} justifyContent={'space-between'} alignItems={'center'}>
                <Typography variant={'small'}>
                  This AI tool is to be used as a guide only and is not to be considered as formal advice.
                </Typography>

                <AiChatMenu
                  onClickOptions={handleClickOptions}
                  onClickHistory={handleClickConversationHistory}
                  onClickNewConversation={handleNewConversation}
                  onClickEditPrompt={handleClickPromptSettings}
                />
              </Stack>
            </Stack>
          </Box>
        </Container>

        <ConversationHistoryOverlay
          isOpen={isHistoryPanelOpen}
          onClose={() => setIsHistoryPanelOpen(false)}
          onSelectInteraction={handleChangeInteraction}
          onNewConversation={handleNewConversation}
        />

        <OptionsOverlay isOpen={isOptionsPanelOpen} onClose={() => setIsOptionsPanelOpen(false)} />

        <PromptOverlay
          disabled={!!interactionIdRef.current}
          isOpen={isPromptPanelOpen}
          onClose={() => setIsPromptPanelOpen(false)}
          onUpdate={handleUpdatePrompts}
          systemRole={prompts.systemRole}
          taskPrompt={prompts.taskPrompt}
        />
      </Panel>
    </Stack>
  );
};
