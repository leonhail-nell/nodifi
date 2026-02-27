import { Stack, StackProps, TextField } from '@mui/material';
import { useCallback } from 'react';
import { useFormContext } from 'react-hook-form';
import { SMS_MAGIC_MAX_CHARACTER_COUNT } from '../../constants';
import { CreateSmsSchemaType } from '../../schemas';
import { CreateSmsContactDetails } from './CreateSmsContactDetails.component';
import { CreateSmsFooter } from './CreateSmsFooter.component';

interface CreateSmsProps extends StackProps {
  recipients?: App.SMS.Data.Responses.RecipientData[];
  senderId?: string;
  onClickSend?: () => void;
  onClickTemplate?: () => void;
  disableRecipientSelection?: boolean;
  disableSend?: boolean;
}

export const CreateSms = ({
  recipients = [],
  senderId = 'Nodifi',
  onClickSend,
  onClickTemplate,
  disableSend = false,
  disableRecipientSelection = false,
  ...rest
}: CreateSmsProps) => {
  const { register, watch } = useFormContext<CreateSmsSchemaType>();

  const handleSendOnEnterKeyPress = useCallback(
    (event: React.KeyboardEvent<HTMLDivElement>) => {
      if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        onClickSend?.();
      }
    },
    [onClickSend]
  );

  const [message, mobileNumber, recipientId] = watch(['message', 'mobileNumber', 'recipientId']);

  return (
    <Stack spacing={1.5} {...rest}>
      <CreateSmsContactDetails
        recipients={recipients}
        senderId={senderId}
        disableRecipientSelection={disableRecipientSelection}
      />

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

      <CreateSmsFooter
        onClickSend={onClickSend}
        onClickTemplate={onClickTemplate}
        messageContent={message}
        disableSend={disableSend || (!mobileNumber && !recipientId)}
      />
    </Stack>
  );
};
