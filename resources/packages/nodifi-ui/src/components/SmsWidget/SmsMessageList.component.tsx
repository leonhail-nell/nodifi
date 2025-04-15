import { Button, Stack, StackProps, Typography } from '@mui/material';
import { SmsBubble } from './SmsBubble.component';
import { SmsContactDetails } from './SmsContactDetails.component';

export interface SmsMessageListProps extends StackProps {
  showLoadMoreButton?: boolean;
  loadNextPage?: () => void;
  messages?: App.SMS.Data.Responses.SmsData[];
}

export const SmsMessageList = ({
  messages = [],
  loadNextPage,
  showLoadMoreButton = false,
  ...rest
}: SmsMessageListProps) => {
  if (messages.length === 0) {
    return (
      <Stack display={'flex'} paddingY={1} flexGrow={1} sx={{ flexDirection: 'column-reverse' }}>
        <Typography align={'center'} fontWeight={600} variant={'small'} color={'text.secondary'}>
          No Messages Sent
        </Typography>
      </Stack>
    );
  }

  return (
    <Stack spacing={1} display={'flex'} flexGrow={1} paddingTop={1} {...rest}>
      {messages.map((sms, index) => (
        <Stack key={index} spacing={1}>
          <SmsContactDetails sms={sms} />

          <Stack spacing={1} sx={{ overflow: 'auto', flexDirection: 'column-reverse' }}>
            {sms.messages.map((message) => (
              <SmsBubble key={message.id} sms={message} />
            ))}
          </Stack>
        </Stack>
      ))}

      {showLoadMoreButton ? (
        <Button variant={'light'} onClick={loadNextPage} sx={{ alignSelf: 'center' }}>
          Load More
        </Button>
      ) : (
        <Typography align={'center'} variant={'small'} color={'text.secondary'}>
          There are no more messages.
        </Typography>
      )}
    </Stack>
  );
};
