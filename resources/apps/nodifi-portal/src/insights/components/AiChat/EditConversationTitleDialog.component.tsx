import { useUpdateInteraction } from '@/insights/hooks/useUpdateInteraction';
import { Stack, TextField } from '@mui/material';
import { BaseDialog, BaseDialogProps } from '@nodifi/ui';
import { useForm } from 'react-hook-form';

export interface EditConversationTitleDialogProps extends BaseDialogProps {
  interaction?: App.Insights.Data.Responses.InteractionData;
  onClose: () => void;
  onRename?: () => void;
}

export const EditConversationTitleDialog = ({ interaction, onClose, ...rest }: EditConversationTitleDialogProps) => {
  const { register, handleSubmit } = useForm<{ title: string }>({
    defaultValues: {
      title: interaction?.title ?? '',
    },
    values: {
      title: interaction?.title ?? '',
    },
  });
  const { mutate: updateInteraction, isPending: updateInteractionIsPending } = useUpdateInteraction();

  const handleSave = () => {
    if (!interaction) {
      console.error('No interaction provided');
      return;
    }

    handleSubmit(
      ({ title }) => {
        updateInteraction(
          {
            interaction: interaction?.id,
            title,
          },
          {
            onSuccess: () => onClose(),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  return (
    <BaseDialog
      onClose={onClose}
      title={'Rename Conversation'}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'text',
          loading: updateInteractionIsPending,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: onClose,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      {...rest}
    >
      <Stack spacing={2}>
        <TextField fullWidth {...register('title')} />
      </Stack>
    </BaseDialog>
  );
};
