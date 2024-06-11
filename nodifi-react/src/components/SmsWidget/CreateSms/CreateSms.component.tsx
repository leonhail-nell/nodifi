import { CreateSmsContactDetails, CreateSmsFooter } from '@/components';
import { SMS_MAGIC_MAX_CHARACTER_COUNT } from '@/constants';
import { CreateSmsSchemaType } from '@/schemas';
import { Stack, TextField } from '@mui/material';
import { useCallback } from 'react';
import { useFormContext } from 'react-hook-form';

export interface CreateSmsProps {
  recipients?: App.SMS.Data.Responses.RecipientData[];
  senderId?: string;
  onClickSend?: (data: CreateSmsSchemaType) => void;
}

export const CreateSms = ({ recipients = [], senderId = 'Nodifi', onClickSend }: CreateSmsProps) => {
  const { register, handleSubmit, watch } = useFormContext<CreateSmsSchemaType>();

  const handleSendSmsMessage = useCallback(() => {
    handleSubmit((data) => {
      onClickSend?.(data);
    })();
  }, [onClickSend, handleSubmit]);

  const handleSendOnEnterKeyPress = useCallback(
    (event: React.KeyboardEvent<HTMLDivElement>) => {
      if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        handleSendSmsMessage();
      }
    },
    [handleSendSmsMessage]
  );

  const messageWatch = watch('message');

  return (
    <Stack spacing={1.5}>
      <CreateSmsContactDetails recipients={recipients} senderId={senderId} />

      <TextField
        multiline
        minRows={4}
        placeholder={'Your message....'}
        inputProps={{
          maxLength: SMS_MAGIC_MAX_CHARACTER_COUNT,
        }}
        onKeyDown={handleSendOnEnterKeyPress}
        {...register('message')}
      />

      <CreateSmsFooter onClickSend={handleSendSmsMessage} messageContent={messageWatch} />
    </Stack>
  );
};
