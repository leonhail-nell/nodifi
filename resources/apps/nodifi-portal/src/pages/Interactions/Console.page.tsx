import { useChat } from '@ai-sdk/react';
import { Autocomplete, Box, Button, Stack, TextField, Typography } from '@mui/material';
import {
  ChatErrorMessage,
  ChatStatus,
  getCsrfToken,
  LoadingDots,
  markdownComponents,
  UiMessageRole,
  useConsoleInteraction,
  useConsoleInteractions,
  useDefaultPrompts,
} from '@nodifi/insights';
import { TextMaxLength } from '@nodifi/insights/src/constants/insights';
import {
  InsightsEnumsRole,
  NodifiBrokerBibleEnumsApplicationType,
  TypeOfNodifiBrokerBibleEnumsApplicationType,
} from '@nodifi/types';
import { BaseDrawer, FieldWrapper, Modal, useModal } from '@nodifi/ui';
import { useQueryClient } from '@tanstack/react-query';
import { DefaultChatTransport, UIMessage } from 'ai';
import { FormEvent, KeyboardEvent, useCallback, useEffect, useState } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { Streamdown } from 'streamdown';

type FormType = {
  interaction: string | null;
  temperature: string;
  applicationType: TypeOfNodifiBrokerBibleEnumsApplicationType | null;
  numberOfRetrievalResults: string;
  systemRole: string;
  taskPrompt: string;
  userPrompt: string;
};

const InteractionsConsolePage = () => {
  const { data: interactions } = useConsoleInteractions();
  const { data: defaultPrompts, isSuccess: isDefaultPromptsSuccess } = useDefaultPrompts();
  const [open, close, isOpen] = useModal(Modal.InsightsInteractionConsoleDrawer);
  const [messageDetails, setMessageDetails] = useState<App.Insights.Data.Responses.Console.InteractionMessageData>();
  const [input, setInput] = useState('');
  const queryClient = useQueryClient();

  const { control, register, watch, reset, handleSubmit, setValue } = useForm<FormType>({
    defaultValues: {
      interaction: null,
      temperature: '',
      applicationType: NodifiBrokerBibleEnumsApplicationType.ConsumerAsset,
      numberOfRetrievalResults: '',
      systemRole: defaultPrompts?.systemRole ?? '',
      taskPrompt: defaultPrompts?.taskPrompt ?? '',
      userPrompt: '',
    },
  });

  const interactionId = watch('interaction') ?? '';
  const { data: interaction, isSuccess } = useConsoleInteraction(interactionId);

  const { messages, sendMessage, status, setMessages, regenerate, stop } = useChat<
    UIMessage<App.Insights.Data.Responses.Console.InteractionMessageMetadata>
  >({
    messages: [],
    onFinish: ({ message, isAbort }) => {
      if (message.metadata?.interactionId !== interactionId && !isAbort) {
        setValue('interaction', message.metadata?.interactionId ?? null);
      }

      queryClient.invalidateQueries({ queryKey: ['insights', 'interactions'] });
      queryClient.invalidateQueries({ queryKey: ['insights', 'interaction'] });
    },
    onError: (error) => {
      console.error('Error in AI chat:', error);
    },
    transport: new DefaultChatTransport({
      api: `/api/v2/insights/interactions/console/chat`,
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

  const handleSendMessage = useCallback(() => {
    if (input.trim()) {
      sendMessage(
        {
          text: input,
        },
        {
          body: {
            interactionId: interactionId,
          },
        }
      );
      setInput('');
    }
  }, [input, interactionId, sendMessage]);

  const handleCreateInteractionAndSendMessage = useCallback(() => {
    if (!input.trim()) {
      return;
    }

    handleSubmit(
      (data) => {
        sendMessage(
          {
            text: input,
          },
          {
            body: {
              applicationType: data.applicationType,
              temperature: data.temperature,
              numberOfRetrievalResults: data.numberOfRetrievalResults,
              systemRole: data.systemRole,
              taskPrompt: data.taskPrompt,
            },
          }
        );
        setInput('');
      },
      (errors) => console.error('Form validation errors:', errors)
    )();
  }, [handleSubmit, input, sendMessage]);

  const handleSubmitChatForm = useCallback(
    (e?: KeyboardEvent<HTMLDivElement> | FormEvent<HTMLFormElement>) => {
      e?.preventDefault();

      if (interactionId) {
        handleSendMessage();
      } else {
        handleCreateInteractionAndSendMessage();
      }
    },
    [handleCreateInteractionAndSendMessage, handleSendMessage, interactionId]
  );

  const handleChangeInteraction = useCallback(() => {
    stop();
    setMessages([]);
    reset({
      interaction: null,
      userPrompt: '',
    });
  }, [reset, setMessages, stop]);

  const handleClickMessageDetails = useCallback(
    (messageId: string) => {
      const interactionMessage = interaction?.messages.find((m) => m.id === messageId);

      console.log('interactionMessage', interactionMessage);

      setMessageDetails(interactionMessage);
      open();
    },
    [interaction?.messages, open]
  );

  useEffect(() => {
    if (interaction && isSuccess) {
      reset(() => ({
        interaction: interaction.id,
        temperature: String(interaction.temperature ?? ''),
        applicationType: interaction.applicationType,
        numberOfRetrievalResults: String(interaction.numberOfRetrievalResults ?? ''),
        systemRole: interaction.systemRole ?? defaultPrompts?.systemRole ?? '',
        taskPrompt: interaction.taskPrompt ?? defaultPrompts?.taskPrompt ?? '',
        userPrompt: '',
      }));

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
    }
  }, [
    defaultPrompts?.systemRole,
    defaultPrompts?.taskPrompt,
    interaction,
    reset,
    isSuccess,
    setMessages,
    defaultPrompts,
  ]);

  useEffect(() => {
    if (isDefaultPromptsSuccess) {
      setValue('taskPrompt', defaultPrompts.taskPrompt);
      setValue('systemRole', defaultPrompts.systemRole);
    }
  }, [defaultPrompts, isDefaultPromptsSuccess, setValue]);

  return (
    <>
      <Stack flex={1}>
        <Stack padding={1}>
          <FieldWrapper
            fieldId={'interaction'}
            label={'Interaction'}
            disableHelperText
            renderField={(_, id) => (
              <Controller
                name={'interaction'}
                control={control}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={id}
                    options={interactions ?? []}
                    getOptionKey={(option) => option.id}
                    getOptionLabel={(option) => `${option.title ?? 'Unknown Interaction'} - ${option.applicationType}`}
                    value={interactions?.find((i) => i.id === value) ?? null}
                    onChange={(_, data) => {
                      if (data === null) {
                        handleChangeInteraction();
                        onChange(null);
                        return;
                      }
                      onChange(data.id);
                    }}
                    renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </Stack>

        <Stack flex={1} direction={'row'} width={'100%'} padding={1} spacing={1} height={'80%'}>
          <Stack flex={1} spacing={2}>
            <Stack spacing={2}>
              <Stack direction={'row'} spacing={1}>
                <FieldWrapper
                  fieldId={'applicationType'}
                  label={'Application Type'}
                  disableHelperText
                  renderField={(_, id) => (
                    <Controller
                      control={control}
                      name={'applicationType'}
                      render={({ field: { ref, onChange, value, ...field } }) => (
                        <Autocomplete
                          id={id}
                          options={Object.values(NodifiBrokerBibleEnumsApplicationType)}
                          value={value}
                          onChange={(_, data) => {
                            onChange(data ?? null);
                          }}
                          renderInput={(params) => (
                            <TextField {...params} {...field} inputRef={ref} placeholder={'Consumer Asset'} />
                          )}
                        />
                      )}
                    />
                  )}
                />
                <FieldWrapper
                  fieldId={'temperature'}
                  label={'Temperature'}
                  disableHelperText
                  renderField={(_, id) => <TextField id={id} {...register('temperature')} placeholder={'0.2'} />}
                />
                <FieldWrapper
                  fieldId={'numberOfRetrievalResults'}
                  label={'Number Of Results'}
                  disableHelperText
                  renderField={(_, id) => (
                    <TextField id={id} {...register('numberOfRetrievalResults')} placeholder={'20'} />
                  )}
                />
              </Stack>
            </Stack>

            <Stack flex={1} spacing={2}>
              <FieldWrapper
                fieldId={'systemRole'}
                label={'System Role'}
                sx={{
                  height: '100%',
                  flexBasis: '10%',
                }}
                disableHelperText
                renderField={(_, id) => (
                  <TextField
                    id={id}
                    {...register('systemRole')}
                    placeholder={'Defaults to standard system role'}
                    multiline
                    sx={{
                      height: '100%',
                      '.MuiInputBase-root': {
                        height: '100%',
                      },
                      '.MuiInputBase-input': {
                        height: '100% !important',
                        overflow: 'auto !important',
                      },
                    }}
                    slotProps={{
                      input: {
                        inputProps: {
                          maxLength: TextMaxLength,
                        },
                      },
                    }}
                    spellCheck={false}
                  />
                )}
              />

              <FieldWrapper
                fieldId={'taskPrompt'}
                label={'Task Prompt'}
                sx={{
                  height: '100%',
                }}
                disableHelperText
                renderField={(_, id) => (
                  <TextField
                    id={id}
                    {...register('taskPrompt')}
                    placeholder={'Defaults to standard task prompt'}
                    multiline
                    sx={{
                      height: '100%',
                      '.MuiInputBase-root': {
                        height: '100%',
                      },
                      '.MuiInputBase-input': {
                        height: '100% !important',
                        overflow: 'auto !important',
                      },
                    }}
                    slotProps={{
                      input: {
                        inputProps: {
                          maxLength: TextMaxLength,
                        },
                      },
                    }}
                  />
                )}
              />
            </Stack>

            <Stack>
              <form onSubmit={handleSubmitChatForm}>
                <FieldWrapper
                  fieldId={'userPrompt'}
                  label={'User Prompt'}
                  disableHelperText
                  renderField={(_, id) => (
                    <TextField
                      id={id}
                      onChange={(e) => setInput(e.target.value)}
                      value={input}
                      multiline
                      onKeyDown={(e) => {
                        if (e.key === 'Enter' && !e.shiftKey) {
                          handleSubmitChatForm(e);
                        }
                      }}
                      sx={{
                        height: '100%',
                        '.MuiInputBase-root': {
                          height: '100%',
                        },
                        '.MuiInputBase-input': {
                          height: '100% !important',
                          overflow: 'auto !important',
                        },
                      }}
                    />
                  )}
                />

                <Button variant="light" sx={{ marginTop: 1 }} fullWidth type="submit">
                  Submit
                </Button>
              </form>
            </Stack>
          </Stack>

          <Stack
            flex={1}
            sx={{ border: '1px solid lightGrey', p: 2, borderRadius: 1, overflow: 'auto' }}
            height={'100%'}
          >
            <Stack id={'scrollable-area'} spacing={1} sx={{ height: '100%' }}>
              {messages.map((message) => {
                if (message.role === UiMessageRole.User) {
                  return message.parts.map(
                    (part, index) =>
                      part.type === 'text' && (
                        <Stack key={index} sx={{ marginLeft: 5 }} spacing={1}>
                          <Typography align="right" variant={'small'}>
                            User
                          </Typography>
                          <Box
                            padding={1.5}
                            sx={(theme) => ({
                              backgroundColor: theme.palette.lightBlue[50],
                              borderRadius: 1,
                              whiteSpace: 'pre-wrap',
                              wordBreak: 'break-word',
                            })}
                          >
                            {part.text}
                          </Box>

                          <Stack direction="row" justifyContent="flex-end">
                            <Button
                              variant="outlined"
                              size={'small'}
                              onClick={() => handleClickMessageDetails(message.id)}
                            >
                              Details
                            </Button>
                          </Stack>
                        </Stack>
                      )
                  );
                }

                if (message.role === UiMessageRole.Assistant) {
                  return (
                    <Stack key={message.id}>
                      <Typography align="right" variant={'small'}>
                        Assistant - {message.id}
                      </Typography>
                      {message.parts.map(
                        (part, index) =>
                          part.type === 'text' && (
                            <Box
                              key={index}
                              marginY={1}
                              sx={(theme) => ({
                                backgroundColor: theme.palette.grey[200],
                                borderRadius: 1,
                                padding: 1.5,
                              })}
                            >
                              <Streamdown components={markdownComponents}>{part.text}</Streamdown>
                            </Box>
                          )
                      )}
                    </Stack>
                  );
                }
                return null;
              })}

              {status === ChatStatus.Submitted && <LoadingDots />}

              {status === ChatStatus.Error && <ChatErrorMessage onRetry={regenerate} />}
            </Stack>
          </Stack>
        </Stack>
      </Stack>

      <BaseDrawer
        open={isOpen}
        title={'Details'}
        onClose={() => close()}
        primaryAction={{
          text: 'Close',
          buttonProps: {
            variant: 'light',
          },
          onClick: () => close(),
        }}
        size={{ xs: '100%' }}
      >
        <Stack height={'100%'} spacing={2}>
          <Stack spacing={0.5}>
            <Typography>Query Decomposition</Typography>

            <Box
              sx={{
                border: '1px solid lightGrey',
                borderRadius: 1,
                padding: 2,
                whiteSpace: 'pre-wrap',
                wordBreak: 'break-word',
                overflow: 'auto',
                height: '100%',
              }}
            >
              {messageDetails?.queryDecomposition ?? 'Not available'}
            </Box>
          </Stack>

          <Stack spacing={0.5}>
            <Typography>Scratchpad Content</Typography>

            <Box
              sx={{
                border: '1px solid lightGrey',
                borderRadius: 1,
                padding: 2,
                whiteSpace: 'pre-wrap',
                wordBreak: 'break-word',
                overflow: 'auto',
                height: '100%',
              }}
            >
              {messageDetails?.scratchpadContent ?? 'No scratchpad content available.'}
            </Box>
          </Stack>

          <Stack spacing={0.5} flex={1}>
            <Typography>Retrieval Results</Typography>

            <Box
              sx={{
                border: '1px solid lightGrey',
                borderRadius: 1,
                padding: 2,
                whiteSpace: 'pre-wrap',
                wordBreak: 'break-word',
                overflow: 'auto',
                height: '100%',
              }}
            >
              {messageDetails?.retrievalResults
                ?.map(
                  (result) =>
                    `<document sourceId=${result.metadata.sourceId} score=${result.score}>\n${result.text}\n</document>`
                )
                .join('\n\n')}
            </Box>
          </Stack>
        </Stack>
      </BaseDrawer>
    </>
  );
};

export default InteractionsConsolePage;
