import { SMS_MAGIC_MAX_CHARACTERS_PER_SMS } from '@/constants';
import { Send } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { useMemo } from 'react';

export interface CreateSmsFooterProps {
  messageContent: string;
  onClickSend?: () => void;
  onClickTemplate?: () => void;
}

export const CreateSmsFooter = ({ messageContent, onClickSend }: CreateSmsFooterProps) => {
  const characterCount = useMemo(() => messageContent.length, [messageContent]);
  const smsCount = useMemo(() => Math.ceil(characterCount / SMS_MAGIC_MAX_CHARACTERS_PER_SMS), [characterCount]);

  return (
    <Stack direction={'row'} justifyContent={'space-between'} spacing={1}>
      <Stack direction={'row'} spacing={1} alignItems={'center'}>
        {/* Disabled by Simsy till Templates rewritten
        <Button color={'inherit'} size={'small'} startIcon={<SmsOutlined />} onClick={onClickTemplate}>
          Template
        </Button> */}
        <Typography variant={'small'} color={'text.secondary'}>
          {characterCount} Char | {smsCount} Msg
        </Typography>
      </Stack>
      <Button variant={'light'} onClick={onClickSend} sx={{ minWidth: 0, padding: 1 }}>
        <Send color={'primary'} fontSize={'small'} />
      </Button>
    </Stack>
  );
};
