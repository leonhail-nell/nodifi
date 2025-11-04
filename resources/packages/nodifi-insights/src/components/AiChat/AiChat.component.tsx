import { useChat } from '@ai-sdk/react';
import { Container, Stack, Typography } from '@mui/material';
import {
  InsightsEnumsRole,
  NodifiBrokerBibleEnumsApplicationType,
  TypeOfInsightsEnumsFeedbackRating,
  TypeOfNodifiBrokerBibleEnumsApplicationType,
} from '@nodifi/types';
import { useIsFirstRender } from '@nodifi/ui';
import { useQueryClient } from '@tanstack/react-query';
import { DefaultChatTransport, UIMessage } from 'ai';
import { FormEvent, KeyboardEvent, useCallback, useLayoutEffect, useRef, useState } from 'react';
import { ChatStatus } from '../../constants/insights';
import { useCreateInteractionMessageFeedback } from '../../hooks/useCreateInteractionMessageFeedback';
import { useDeleteInteractionMessageFeedback } from '../../hooks/useDeleteInteractionMessageFeedback';
import { useUpdateInteractionMessageFeedback } from '../../hooks/useUpdateInteractionMessageFeedback';
import { useKnowledgeBaseChat } from '../../providers/KnowledgeBaseChatProvider';
import { getCsrfToken } from '../../utils/getCsrfToken';
import { AiChatHeader } from './AiChatHeader.component';
import { AiChatInputForm } from './AiChatInputForm.component';
import { AiChatMessages } from './AiChatMessages.component';
import { AiChatWelcomeScreen } from './AiChatWelcomeScreen.component';
import { ConversationHistoryOverlay } from './ConversationHistoryOverlay.component';
import { OptionsOverlay } from './OptionsOverlay.component';
import { Panel } from './Panel.component';
import { PromptOverlay } from './PromptOverlay.component';

type AiChatProps = {
  interactionId?: string;
  messageHistory?: UIMessage<App.Insights.Data.Responses.InteractionMessageMetadataData>[];
};

export const AiChat = ({ interactionId, messageHistory = [] }: AiChatProps) => {
  const { isFullscreen, handleFullscreen, handleExitFullscreen, handleClose, setHasExistingConversation } =
    useKnowledgeBaseChat();
  const interactionIdRef = useRef(interactionId);
  const [hasSeenWelcome, setHasSeenWelcome] = useState(false);
  const [input, setInput] = useState('');
  const [applicationType, setApplicationType] = useState<TypeOfNodifiBrokerBibleEnumsApplicationType>(
    NodifiBrokerBibleEnumsApplicationType.ConsumerAsset
  );
  const contentRef = useRef<HTMLDivElement>(null);
  const editPaneRef = useRef<HTMLDivElement>(null);
  const [editingMessageId, setEditingMessageId] = useState<string>();
  const [isHistoryPanelOpen, setIsHistoryPanelOpen] = useState(false);
  const [isOptionsPanelOpen, setIsOptionsPanelOpen] = useState(false);
  const [isPromptPanelOpen, setIsPromptPanelOpen] = useState(false);
  const [settings, setSettings] = useState<{
    systemRole: string | null;
    taskPrompt: string | null;
    temperature: number;
  }>({
    systemRole: null,
    taskPrompt: null,
    temperature: 0,
  });
  const isFirstRender = useIsFirstRender();
  const { mutate: createInteractionMessageFeedback } = useCreateInteractionMessageFeedback();
  const { mutate: updateInteractionMessageFeedback, isPending } = useUpdateInteractionMessageFeedback();
  const { mutate: deleteInteractionMessageFeedback } = useDeleteInteractionMessageFeedback();
  const queryClient = useQueryClient();

  const { messages, sendMessage, status, setMessages, regenerate, stop } = useChat({
    messages: messageHistory,
    onFinish: ({ message, isAbort }) => {
      if (message.metadata?.interactionId !== interactionIdRef.current && !isAbort) {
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
        Accept: 'application/json',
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
          comment,
        },
        {
          onSuccess: () => handleCloseEditPane(),
        }
      );
    },
    [editingMessageId, handleCloseEditPane, updateInteractionMessageFeedback]
  );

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
    (newPrompts: { systemRole: string; taskPrompt: string; temperature: number }) => {
      setSettings(newPrompts);
    },
    []
  );

  const handleCreateMessageFeedback = useCallback(
    (messageId: string, rating: TypeOfInsightsEnumsFeedbackRating) => {
      setEditingMessageId(messageId);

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
    if (status === ChatStatus.Streaming || status === ChatStatus.Submitted) {
      stop();
    }
    interactionIdRef.current = undefined;
    setMessages([]);
    setInput('');
    setApplicationType(NodifiBrokerBibleEnumsApplicationType.ConsumerAsset);
    setSettings({ systemRole: null, taskPrompt: null, temperature: 0 });
    setHasSeenWelcome(false);
    setHasExistingConversation(false);
  }, [setMessages, status, stop, setHasExistingConversation]);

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

      stop();
      setApplicationType(interaction.applicationType ?? NodifiBrokerBibleEnumsApplicationType.ConsumerAsset);
      setMessages(messages);
      setSettings({
        systemRole: interaction.systemRole ?? null,
        taskPrompt: interaction.taskPrompt ?? null,
        temperature: interaction.temperature ?? 0,
      });
      interactionIdRef.current = interaction.id;
      setHasSeenWelcome(true);
      setHasExistingConversation(true);
    },
    [setMessages, stop, setHasExistingConversation]
  );

  const handleSubmitChatForm = useCallback(
    (e?: KeyboardEvent<HTMLDivElement> | FormEvent<HTMLFormElement>) => {
      e?.preventDefault();

      if (!hasSeenWelcome) {
        setHasSeenWelcome(true);
      }

      if (input.trim()) {
        sendMessage(
          {
            text: input,
          },
          {
            body: {
              ...(interactionIdRef.current ? { interactionId: interactionIdRef.current } : {}),
              ...(settings.systemRole ? { systemRole: settings.systemRole } : {}),
              ...(settings.taskPrompt ? { taskPrompt: settings.taskPrompt } : {}),
              applicationType,
              temperature: settings.temperature,
            },
          }
        );
        setInput('');
        setHasExistingConversation(true);
      }
    },
    [
      applicationType,
      hasSeenWelcome,
      input,
      sendMessage,
      settings.systemRole,
      settings.taskPrompt,
      settings.temperature,
      setHasExistingConversation,
    ]
  );

  const handleClickFeedback = useCallback(
    (messageId: string, rating: TypeOfInsightsEnumsFeedbackRating) => {
      const message = messages.find((msg) => msg.id === messageId);

      if (message?.metadata?.rating) {
        handleDeleteFeedback(messageId);
      } else {
        handleCreateMessageFeedback(messageId, rating);
      }
    },
    [messages, handleCreateMessageFeedback, handleDeleteFeedback]
  );

  useLayoutEffect(() => {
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
  }, [isFirstRender, messages, status, editingMessageId]);

  return (
    <Stack flexGrow={1} minHeight={0} height={'100%'} width={'100%'}>
      <Panel>
        {hasSeenWelcome ? (
          <Container
            component={Stack}
            spacing={2}
            height={'100%'}
            minHeight={0}
            disableGutters
            justifyContent={'center'}
          >
            <AiChatHeader
              applicationType={applicationType}
              isFullscreen={isFullscreen}
              onFullscreen={handleFullscreen}
              onExitFullscreen={handleExitFullscreen}
              onClose={handleClose}
            />

            <Stack spacing={1} ref={contentRef} flexGrow={1} overflow={'auto'}>
              <Stack marginRight={8} spacing={1}>
                <Typography>
                  Need to find a lender for your unique situation? Tell me about your scenario and I&apos;ll help you
                  find a match.
                </Typography>
              </Stack>

              <AiChatMessages
                messages={messages}
                status={status}
                editingMessageId={editingMessageId}
                editPaneRef={editPaneRef}
                isPending={isPending}
                onClickFeedback={handleClickFeedback}
                onCloseEditPane={handleCloseEditPane}
                onUpdateFeedback={handleUpdateInteractionMessageFeedback}
                onRetry={regenerate}
              />
            </Stack>

            <AiChatInputForm
              input={input}
              status={status}
              onInputChange={setInput}
              onSubmit={handleSubmitChatForm}
              onClickOptions={handleClickOptions}
              onClickHistory={handleClickConversationHistory}
              onClickNewConversation={handleNewConversation}
              onClickEditPrompt={handleClickPromptSettings}
            />
          </Container>
        ) : (
          <Container
            component={Stack}
            spacing={2}
            height={'100%'}
            minHeight={0}
            disableGutters
            justifyContent={'center'}
          >
            <AiChatHeader
              isFullscreen={isFullscreen}
              onFullscreen={handleFullscreen}
              onExitFullscreen={handleExitFullscreen}
              onClose={handleClose}
              hideTitle
            />

            <Stack flexGrow={1} spacing={1} overflow={'auto'} justifyContent={'center'}>
              <AiChatWelcomeScreen defaultSelection={applicationType} onChange={(value) => setApplicationType(value)} />

              <AiChatInputForm
                input={input}
                status={status}
                sx={{
                  mt: 5,
                }}
                hideDisclaimer
                onInputChange={setInput}
                onSubmit={handleSubmitChatForm}
                onClickOptions={handleClickOptions}
                onClickHistory={handleClickConversationHistory}
                onClickNewConversation={handleNewConversation}
                onClickEditPrompt={handleClickPromptSettings}
              />
            </Stack>
          </Container>
        )}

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
          systemRole={settings.systemRole}
          taskPrompt={settings.taskPrompt}
          temperature={settings.temperature}
        />
      </Panel>
    </Stack>
  );
};
