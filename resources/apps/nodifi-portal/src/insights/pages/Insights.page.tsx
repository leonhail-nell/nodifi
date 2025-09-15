import { AiChat } from '@/insights/components/AiChat.component';
import { useCreateInteraction } from '@/insights/hooks/useCreateInteraction';
import { useInteraction } from '@/insights/hooks/useInteraction';
import { useInteractions } from '@/insights/hooks/useInteractions';
import { insightsFormSchema, InsightsFormSchemaType } from '@/insights/schemas/InsightsForm.schema';
import { zodResolver } from '@hookform/resolvers/zod';
import {
  FormControlLabel,
  MenuItem,
  Radio,
  RadioGroup,
  Select,
  Stack,
  Tab,
  Tabs,
  TextField,
  Typography,
} from '@mui/material';
import {
  InsightsEnumsInsight,
  InsightsEnumsKnowledgeBase,
  InsightsEnumsLlmModel,
  InsightsEnumsRole,
} from '@nodifi/types';
import { FieldWrapper, PageActions, PageContainer } from '@nodifi/ui';
import { UIMessage } from 'ai';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { TextMaxLength } from '../constants';
import { useDefaultPrompts } from '../hooks/useDefaultPrompts';

const InteractionType = {
  CreateNew: 'create-new',
  UseExisting: 'use-existing',
} as const;

const InsightsTab = {
  Config: 'config',
  Chat: 'chat',
} as const;

const Insights = () => {
  const { data: defaultPromptsData } = useDefaultPrompts();
  const [interactionId, setInteractionId] = useState<string>();
  const [activeTab, setActiveTab] = useState<'config' | 'chat'>(InsightsTab.Config);
  const { data: interactions } = useInteractions();
  const { data: interaction } = useInteraction(interactionId);
  const { mutateAsync: createInteraction } = useCreateInteraction();

  const {
    control,
    handleSubmit,
    watch,
    register,
    setValue,
    reset,
    formState: { errors },
  } = useForm<InsightsFormSchemaType>({
    resolver: zodResolver(insightsFormSchema),
    defaultValues: {
      interactionType: InteractionType.CreateNew,
      systemRole: '',
      taskPrompt: '',
      model: InsightsEnumsLlmModel.ClaudeSonnet4,
      knowledgeBase: InsightsEnumsKnowledgeBase.LenderFacets,
      existingInteraction: '',
    },
  });

  const interactionType = watch('interactionType');

  const handleStartInteraction = useCallback(() => {
    if (
      (interactionType === InteractionType.UseExisting && !!interactionId) ||
      (interactionType === InteractionType.CreateNew && !!interactionId)
    ) {
      setActiveTab(InsightsTab.Chat);
      return;
    }

    return handleSubmit(
      (data) => {
        if (data.interactionType === InteractionType.CreateNew) {
          createInteraction(
            {
              insight: InsightsEnumsInsight.KnowledgeBase,
              llmModel: data.model,
              knowledgeBase: data.knowledgeBase,
              systemRole: data.systemRole,
              taskPrompt: data.taskPrompt,
            },
            {
              onSuccess: ({ id }) => {
                setInteractionId(id);
                setActiveTab(InsightsTab.Chat);
              },
            }
          );
        } else {
          if (data.existingInteraction === '') {
            console.error('No existing interaction selected');
            return;
          }
          setInteractionId(data.existingInteraction);
          setActiveTab(InsightsTab.Chat);
        }
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [interactionType, interactionId, handleSubmit, createInteraction]);

  const handleClickUseExisting = useCallback(() => {
    setValue('systemRole', '');
    setValue('taskPrompt', '');
  }, [setValue]);

  const handleReset = useCallback(() => {
    reset({
      interactionType: InteractionType.CreateNew,
      model: InsightsEnumsLlmModel.ClaudeSonnet4,
      knowledgeBase: InsightsEnumsKnowledgeBase.LenderFacets,
      existingInteraction: '',
      systemRole: defaultPromptsData?.systemRole ?? '',
      taskPrompt: defaultPromptsData?.taskPrompt ?? '',
    });

    setInteractionId(undefined);
    setActiveTab(InsightsTab.Config);
  }, [defaultPromptsData?.systemRole, defaultPromptsData?.taskPrompt, reset]);

  const transformedMessages = useMemo((): UIMessage<App.Insights.Data.Responses.InteractionMessageMetadataData>[] => {
    if (!interaction?.messages) return [];

    return interaction.messages.map((message) => ({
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
  }, [interaction?.messages]);

  useEffect(() => {
    if (interaction?.systemRole) {
      setValue('systemRole', interaction.systemRole);
    }
    if (interaction?.taskPrompt) {
      setValue('taskPrompt', interaction.taskPrompt);
    }
  }, [interaction, setValue]);

  useEffect(() => {
    if (defaultPromptsData?.systemRole) {
      setValue('systemRole', defaultPromptsData.systemRole);
    }
    if (defaultPromptsData?.taskPrompt) {
      setValue('taskPrompt', defaultPromptsData.taskPrompt);
    }
  }, [defaultPromptsData, setValue]);

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 2, maxHeight: '100%', overflow: 'hidden' }}>
      <Stack mb={2} spacing={2}>
        <Tabs value={activeTab} onChange={(_, value) => setActiveTab(value)}>
          <Tab label="Configuration" value={InsightsTab.Config} />
          <Tab label="Chat" value={InsightsTab.Chat} disabled={!interactionId} />
        </Tabs>
      </Stack>

      {activeTab === InsightsTab.Config && (
        <Stack spacing={2} flexGrow={1}>
          <Stack spacing={1}>
            <Controller
              control={control}
              name="interactionType"
              render={({ field: { onChange, value } }) => (
                <RadioGroup row name="interaction-selector" value={value} onChange={onChange}>
                  <FormControlLabel
                    value={InteractionType.CreateNew}
                    control={<Radio disabled={!!interactionId} />}
                    label="Create New"
                  />
                  <FormControlLabel
                    value={InteractionType.UseExisting}
                    onChange={handleClickUseExisting}
                    control={<Radio disabled={!!interactionId} />}
                    label="Use Existing"
                  />
                </RadioGroup>
              )}
            />

            {interactionType === InteractionType.UseExisting && (
              <FieldWrapper
                fieldId={'existingInteraction'}
                label={'Existing Interaction'}
                error={!!errors.existingInteraction}
                errorMessage={errors.existingInteraction?.message}
                renderField={() => (
                  <Controller
                    control={control}
                    name="existingInteraction"
                    render={({ field: { onChange, ...field } }) => (
                      <Select
                        id={'existingInteraction'}
                        {...field}
                        onChange={(e) => {
                          onChange(e.target.value);
                          setInteractionId(e.target.value);
                        }}
                      >
                        {interactions?.map((interaction) => (
                          <MenuItem key={interaction.id} value={interaction.id}>
                            <Stack>
                              <Typography variant={'body2'} fontWeight={500}>
                                {interaction.id}
                              </Typography>
                              <Typography variant={'small'} color={'text.secondary'}>
                                {interaction.insight} - {interaction.knowledgeBase} - {interaction.llmModel}
                              </Typography>
                            </Stack>
                          </MenuItem>
                        ))}
                      </Select>
                    )}
                  />
                )}
              />
            )}
          </Stack>

          <Stack>
            <FieldWrapper
              fieldId={'systemRole'}
              label={'System Role'}
              error={!!errors.systemRole}
              errorMessage={errors.systemRole?.message}
              renderField={() => (
                <TextField
                  id={'systemRole'}
                  {...register('systemRole')}
                  multiline
                  disabled={interactionType === InteractionType.UseExisting || !!interactionId}
                  rows={4}
                  slotProps={{
                    input: {
                      inputProps: {
                        maxLength: TextMaxLength,
                      },
                    },
                  }}
                  placeholder={
                    'Define a role by adding a system prompt. E.g. You are a seasoned data scientist at a Fortune 500 company.'
                  }
                />
              )}
            />

            <FieldWrapper
              fieldId={'taskPrompt'}
              label={'Task Prompt'}
              error={!!errors.taskPrompt}
              errorMessage={errors.taskPrompt?.message}
              renderField={() => (
                <TextField
                  id={'taskPrompt'}
                  {...register('taskPrompt')}
                  multiline
                  disabled={interactionType === InteractionType.UseExisting || !!interactionId}
                  rows={38}
                  slotProps={{
                    input: {
                      inputProps: {
                        maxLength: TextMaxLength,
                      },
                    },
                  }}
                  placeholder={'Define a task prompt'}
                />
              )}
            />
          </Stack>
        </Stack>
      )}

      {activeTab === InsightsTab.Chat && interaction && (
        <AiChat interactionId={interaction?.id} messageHistory={transformedMessages} />
      )}

      <PageActions
        primaryAction={{
          text: 'Start Interaction',
          onClick: handleStartInteraction,
        }}
        tertiaryAction={{
          text: 'Reset',
          onClick: handleReset,
          buttonProps: {
            color: 'error',
            variant: 'outlined',
            disabled: !interactionId,
          },
        }}
      />
    </PageContainer>
  );
};

export default Insights;
