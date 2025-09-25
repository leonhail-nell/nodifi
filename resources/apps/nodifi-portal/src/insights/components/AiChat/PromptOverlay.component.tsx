import { TextMaxLength } from '@/insights/constants/insights';
import { useDefaultPrompts } from '@/insights/hooks/useDefaultPrompts';
import { Button, Stack, TextField, Typography } from '@mui/material';
import { FieldWrapper } from '@nodifi/ui';
import { useCallback, useEffect } from 'react';
import { useForm } from 'react-hook-form';
import { Overlay } from './Overlay.component';

type PromptOverlayProps = {
  isOpen: boolean;
  onClose: () => void;
  onUpdate?: (prompts: { systemRole: string; taskPrompt: string }) => void;
  disabled?: boolean;
  systemRole?: string | null;
  taskPrompt?: string | null;
};

export const PromptOverlay = ({
  systemRole,
  taskPrompt,
  isOpen,
  onClose,
  onUpdate,
  disabled = false,
}: PromptOverlayProps) => {
  const { data: defaultPromptsData } = useDefaultPrompts();

  const {
    register,
    setValue,
    handleSubmit,
    formState: { errors },
  } = useForm({
    disabled,
    defaultValues: {
      systemRole: '',
      taskPrompt: '',
    },
    values: {
      systemRole: systemRole || defaultPromptsData?.systemRole || '',
      taskPrompt: taskPrompt || defaultPromptsData?.taskPrompt || '',
    },
  });

  const handleSubmitForm = useCallback(() => {
    handleSubmit(
      ({ systemRole, taskPrompt }) => {
        onUpdate?.({ systemRole, taskPrompt });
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

        <Stack direction={'row-reverse'}>
          <Button variant={'light'} disabled={disabled} onClick={handleSubmitForm}>
            Update
          </Button>
        </Stack>
      </Stack>
    </Overlay>
  );
};
