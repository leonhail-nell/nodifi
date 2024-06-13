import { SmsBubble, SmsContactDetails } from '@/components';
import { Button, Stack, Typography } from '@mui/material';

export interface SmsMessageListProps {
  showLoadMoreButton?: boolean;
  loadNextPage?: () => void;
  messages?: App.SMS.Data.Responses.SmsData[];
}

export const SmsMessageList = ({ messages = [], loadNextPage, showLoadMoreButton = false }: SmsMessageListProps) => {
  if (messages.length === 0) {
    return (
      <Stack>
        <Typography align={'center'} fontWeight={600} variant={'small'} color={'text.secondary'}>
          No Messages Sent
        </Typography>
      </Stack>
    );
  }

  return (
    <Stack spacing={2}>
      {showLoadMoreButton ? (
        <Button variant={'light'} onClick={loadNextPage} sx={{ alignSelf: 'center' }}>
          Load More
        </Button>
      ) : (
        <Typography align={'center'} variant={'small'} color={'text.secondary'}>
          There are no more messages.
        </Typography>
      )}
      {messages.map((sms, index) => (
        <Stack key={index} spacing={1}>
          <SmsContactDetails sms={sms} />

          <Stack spacing={1}>
            {sms.messages.map((message) => (
              <SmsBubble key={message.id} sms={message} />
            ))}
          </Stack>
        </Stack>
      ))}
    </Stack>
  );
};
