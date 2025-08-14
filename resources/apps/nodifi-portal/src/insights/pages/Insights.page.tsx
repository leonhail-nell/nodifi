import { AiChat } from '@/insights/components/AiChat.component';
import { useCreateInteraction } from '@/insights/hooks/useCreateInteraction';
import { useInteraction } from '@/insights/hooks/useInteraction';
import { useInteractions } from '@/insights/hooks/useInteractions';
import { usePrompts } from '@/insights/hooks/usePrompts';
import { insightsFormSchema, InsightsFormSchemaType } from '@/insights/schemas/InsightsForm.schema';
import { zodResolver } from '@hookform/resolvers/zod';
import {
  Button,
  CircularProgress,
  FormControlLabel,
  MenuItem,
  Radio,
  RadioGroup,
  Select,
  Stack,
  Typography,
} from '@mui/material';
import {
  InsightsEnumsInsight,
  InsightsEnumsKnowledgeBase,
  InsightsEnumsLlmModel,
  InsightsEnumsRole,
} from '@nodifi/types';
import { FieldWrapper, PageContainer } from '@nodifi/ui';
import { UIMessage } from 'ai';
import { useCallback, useMemo, useState } from 'react';
import { Controller, useForm } from 'react-hook-form';

const Insights = () => {
  const [interactionId, setInteractionId] = useState<string>();

  const {
    control,
    handleSubmit,
    watch,
    reset,
    formState: { errors },
  } = useForm<InsightsFormSchemaType>({
    resolver: zodResolver(insightsFormSchema),
    defaultValues: {
      interactionType: 'create-new',
      prompt: '',
      model: '',
      knowledgeBase: '',
      existingInteraction: '',
    },
    disabled: !!interactionId,
  });

  const interactionType = watch('interactionType');

  const { data: promptData, isLoading: promptDataIsLoading } = usePrompts();
  const { data: interactions } = useInteractions();
  const { data: interaction } = useInteraction(interactionId);
  const { mutateAsync: createInteraction } = useCreateInteraction();

  const handleStartInteraction = useCallback(() => {
    return handleSubmit(
      (data) => {
        if (data.interactionType === 'create-new') {
          createInteraction(
            {
              insight: InsightsEnumsInsight.KnowledgeBase,
              promptId: data.prompt,
              llmModel: data.model,
              knowledgeBase: data.knowledgeBase,
            },
            {
              onSuccess: ({ id }) => setInteractionId(id),
            }
          );
        } else {
          if (data.existingInteraction === '') {
            console.error('No existing interaction selected');
            return;
          }
          setInteractionId(data.existingInteraction);
        }
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, createInteraction]);

  const handleReset = useCallback(() => {
    reset({
      interactionType: 'create-new',
      prompt: '',
      model: '',
      knowledgeBase: '',
      existingInteraction: '',
    });

    setInteractionId(undefined);
  }, [reset]);

  const transformedMessages = useMemo((): UIMessage[] => {
    if (!interaction?.messages) return [];

    return interaction.messages.map((message) => ({
      id: message.id,
      role: message.role === InsightsEnumsRole.User ? 'user' : 'assistant',
      parts: [
        {
          type: 'text',
          text: message.content,
        },
      ],
      createdAt: message.createdAt ? new Date(message.createdAt) : undefined,
    }));
  }, [interaction?.messages]);

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingY: 4, maxHeight: '100%', overflow: 'hidden' }}>
      <Stack mb={2} spacing={2}>
        <Stack mb={1} direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <Typography variant={'h4'}>Chat Settings</Typography>

          <Button variant={'outlined'} color={'error'} onClick={handleReset}>
            Reset
          </Button>
        </Stack>

        {promptDataIsLoading ? (
          <Stack direction={'row'} justifyContent={'center'}>
            <CircularProgress />
          </Stack>
        ) : (
          <Stack spacing={1}>
            <Controller
              control={control}
              name="interactionType"
              render={({ field }) => (
                <RadioGroup row name="interaction-selector" value={field.value} onChange={field.onChange}>
                  <FormControlLabel
                    value="create-new"
                    control={<Radio disabled={!!interactionId} />}
                    label="Create New"
                  />
                  <FormControlLabel
                    value="use-existing"
                    control={<Radio disabled={!!interactionId} />}
                    label="Use Existing"
                  />
                </RadioGroup>
              )}
            />

            {interactionType === 'create-new' ? (
              <Stack direction={'row'} spacing={2} alignItems={'center'}>
                <FieldWrapper
                  fieldId={'prompt'}
                  label={'Prompt'}
                  error={!!errors.prompt}
                  errorMessage={errors.prompt?.message}
                  renderField={() => (
                    <Controller
                      control={control}
                      name={'prompt'}
                      render={({ field }) => (
                        <Select id={'prompt'} {...field}>
                          {promptData?.map((prompt) => (
                            <MenuItem key={prompt.id} value={prompt.id}>
                              {prompt.name}
                            </MenuItem>
                          ))}
                        </Select>
                      )}
                    />
                  )}
                />

                <FieldWrapper
                  fieldId={'model'}
                  label={'Model'}
                  error={!!errors.model}
                  errorMessage={errors.model?.message}
                  renderField={() => (
                    <Controller
                      control={control}
                      name={'model'}
                      render={({ field }) => (
                        <Select id={'model'} {...field}>
                          {Object.values(InsightsEnumsLlmModel)?.map((value, index) => (
                            <MenuItem key={index} value={value}>
                              {value}
                            </MenuItem>
                          ))}
                        </Select>
                      )}
                    />
                  )}
                />

                <FieldWrapper
                  fieldId={'knowledgeBase'}
                  label={'Knowledge Base'}
                  error={!!errors.knowledgeBase}
                  errorMessage={errors.knowledgeBase?.message}
                  renderField={() => (
                    <Controller
                      control={control}
                      name={'knowledgeBase'}
                      render={({ field }) => (
                        <Select id={'knowledgeBase'} {...field}>
                          {Object.values(InsightsEnumsKnowledgeBase)?.map((value, index) => (
                            <MenuItem key={index} value={value}>
                              {value}
                            </MenuItem>
                          ))}
                        </Select>
                      )}
                    />
                  )}
                />
              </Stack>
            ) : (
              <FieldWrapper
                fieldId={'existingInteraction'}
                label={'Existing Interaction'}
                error={!!errors.existingInteraction}
                errorMessage={errors.existingInteraction?.message}
                renderField={() => (
                  <Controller
                    control={control}
                    name="existingInteraction"
                    render={({ field }) => (
                      <Select id={'existingInteraction'} {...field}>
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
        )}

        <Button onClick={handleStartInteraction} variant={'outlined'} disabled={!!interactionId}>
          Start Interaction
        </Button>
      </Stack>

      {interaction && <AiChat interactionId={interaction?.id} messageHistory={transformedMessages} />}
    </PageContainer>
  );
};

export default Insights;
