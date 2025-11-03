import { Button, Stack, TextField, Typography } from '@mui/material';
import { FieldWrapper, MaskedNumberField } from '@nodifi/ui';
import { useCallback, useEffect } from 'react';
import { useForm } from 'react-hook-form';
import { TextMaxLength } from '../../constants/insights';
import { useDefaultPrompts } from '../../hooks/useDefaultPrompts';
import { Overlay } from './Overlay.component';

type PromptOverlayProps = {
  isOpen: boolean;
  onClose: () => void;
  onUpdate?: (prompts: { systemRole: string; taskPrompt: string; temperature: number }) => void;
  disabled?: boolean;
  systemRole?: string | null;
  taskPrompt?: string | null;
  temperature?: number;
};

export const PromptOverlay = ({
  systemRole,
  taskPrompt,
  temperature,
  isOpen,
  onClose,
  onUpdate,
  disabled = false,
}: PromptOverlayProps) => {
  const { data: defaultPromptsData } = useDefaultPrompts();

  const {
    register,
    control,
    setValue,
    handleSubmit,
    formState: { errors },
  } = useForm({
    disabled,
    defaultValues: {
      systemRole: '',
      taskPrompt: '',
      temperature: 0,
    },
    values: {
      systemRole: systemRole || defaultPromptsData?.systemRole || '',
      taskPrompt: taskPrompt || defaultPromptsData?.taskPrompt || '',
      temperature: temperature ?? 0,
    },
  });

  const handleSubmitForm = useCallback(() => {
    handleSubmit(
      ({ systemRole, taskPrompt, temperature }) => {
        onUpdate?.({ systemRole, taskPrompt, temperature });
      },
      (errors) => console.error('Form errors:', errors)
    )();

    onClose();
  }, [handleSubmit, onClose, onUpdate]);

  useEffect(() => {
    if (defaultPromptsData?.systemRole) {
      setValue('systemRole', defaultPromptsData.systemRole);
    }
    if (defaultPromptsData?.taskPrompt) {
      setValue('taskPrompt', defaultPromptsData.taskPrompt);
    }
  }, [defaultPromptsData, setValue]);

  return (
    <Overlay isOpen={isOpen} onClose={onClose}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems="center" paddingX={2} marginBottom={2}>
        <Typography variant="h6">Prompt Settings</Typography>
      </Stack>

      <Stack paddingX={2} height={'100%'}>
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
          sx={{
            height: '100%',
          }}
          renderField={() => (
            <TextField
              id={'taskPrompt'}
              {...register('taskPrompt')}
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
              placeholder={'Define a task prompt'}
            />
          )}
        />

        <FieldWrapper
          fieldId={'temperature'}
          label={'Temperature'}
          error={!!errors.temperature}
          errorMessage={errors.temperature?.message}
          helpText={'Temperature setting must be between 0 and 1. Default is 0'}
          renderField={(error, id) => (
            <MaskedNumberField
              id={id}
              error={error}
              control={control}
              name={'temperature'}
              decimalScale={2}
              maxValue={1}
              minValue={0}
              maxAllowedLength={3}
            />
          )}
        />

        <Stack direction={'row-reverse'}>
          <Button variant={'light'} disabled={disabled} onClick={handleSubmitForm}>
            Update
          </Button>
        </Stack>
      </Stack>
    </Overlay>
  );
};
