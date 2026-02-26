import Send from '@mui/icons-material/Send';
import SmsFailedOutlined from '@mui/icons-material/SmsFailedOutlined';
import { Button, Stack, Tooltip, Typography } from '@mui/material';
import { useMemo } from 'react';
import { SMS_MAGIC_MAX_CHARACTERS_PER_SMS } from '../../constants';

interface CreateSmsFooterProps {
  messageContent: string;
  onClickSend?: () => void;
  onClickTemplate?: () => void;
  disableSend?: boolean;
}

export const CreateSmsFooter = ({
  messageContent,
  onClickSend,
  onClickTemplate,
  disableSend,
}: CreateSmsFooterProps) => {
  const characterCount = useMemo(() => messageContent.length, [messageContent]);
  const smsCount = useMemo(() => Math.ceil(characterCount / SMS_MAGIC_MAX_CHARACTERS_PER_SMS), [characterCount]);

  return (
    <Stack direction={'row'} justifyContent={'space-between'} spacing={1}>
      <Stack direction={'row'} spacing={1} alignItems={'center'}>
        <Button color={'inherit'} size={'small'} startIcon={<SmsFailedOutlined />} onClick={onClickTemplate}>
          Template
        </Button>
        <Typography variant={'small'} color={'text.secondary'}>
          {characterCount} Char | {smsCount} Msg
        </Typography>
      </Stack>

      <Tooltip placement={'top'} title={disableSend ? 'A mobile phone number is required' : ''}>
        <span>
          <Button variant={'light'} onClick={onClickSend} sx={{ minWidth: 0, padding: 1 }} disabled={disableSend}>
            <Send color={'primary'} fontSize={'small'} />
          </Button>
        </span>
      </Tooltip>
    </Stack>
  );
};
