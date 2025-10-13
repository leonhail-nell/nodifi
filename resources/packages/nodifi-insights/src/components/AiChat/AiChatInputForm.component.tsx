import Send from '@mui/icons-material/Send';
import { alpha, Box, BoxProps, Button, Stack, TextField, Typography } from '@mui/material';
import { FormEvent, KeyboardEvent } from 'react';
import { ChatStatus, TextMaxLength } from '../../constants/insights';
import { AiChatMenu } from './AiChatMenu.component';

interface AiChatInputFormProps {
  input: string;
  status: string;
  hideDisclaimer?: boolean;
  onInputChange: (value: string) => void;
  onSubmit: (e?: KeyboardEvent<HTMLDivElement> | FormEvent<HTMLFormElement>) => void;
  onClickOptions: () => void;
  onClickHistory: () => void;
  onClickNewConversation: () => void;
  onClickEditPrompt: () => void;
  sx?: BoxProps['sx'];
}

export const AiChatInputForm = ({
  input,
  status,
  hideDisclaimer = false,
  onInputChange,
  onSubmit,
  onClickOptions,
  onClickHistory,
  onClickNewConversation,
  onClickEditPrompt,
  sx,
}: AiChatInputFormProps) => {
  return (
    <Box name={'chat-input-form'} component={'form'} onSubmit={onSubmit} sx={sx}>
      <Stack spacing={1}>
        <Box sx={{ position: 'relative' }}>
          <TextField
            fullWidth
            value={input}
            onChange={(e) => onInputChange(e.target.value)}
            disabled={status !== ChatStatus.Ready}
            placeholder="Ask Nodifi Insights ..."
            multiline
            maxRows={5}
            onKeyDown={(e) => {
              if (e.key === 'Enter' && !e.shiftKey) {
                onSubmit(e);
              }
            }}
            slotProps={{
              input: {
                inputProps: {
                  maxLength: TextMaxLength,
                },
              },
            }}
            sx={(theme) => ({
              '& .MuiOutlinedInput-notchedOutline': {
                boxShadow: theme.customShadows.primary,
              },
              '& .MuiOutlinedInput-root': {
                borderRadius: 2,
                paddingRight: 7,
                '&:hover .MuiOutlinedInput-notchedOutline': {
                  borderColor: theme.palette.primary.main,
                  transition: 'all 0.3s',
                },
              },
            })}
          />

          <Button
            type="submit"
            size={'small'}
            sx={(theme) => ({
              position: 'absolute',
              top: 10,
              right: 10,
              height: 34,
              width: 34,
              borderRadius: 2,
              background: theme.palette.gradients.primary,
              boxShadow: theme.customShadows.primary,
              borderStyle: 'solid',
              borderColor: 'white',
              borderWidth: 2,
              border: '2px solid white',
              p: 1,
              minWidth: 'unset',
              zIndex: 20,
              '&:hover': {
                borderColor: theme.palette.primary.main,
                backgroundColor: alpha(theme.palette.primary.main, 0.15),
              },
            })}
            disabled={status !== ChatStatus.Ready}
          >
            <Send color={'primary'} fontSize={'small'} />
          </Button>
        </Box>

        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          {!hideDisclaimer && (
            <Typography variant={'small'}>
              This AI tool is to be used as a guide only and is not to be considered as formal advice.
            </Typography>
          )}

          <Box marginLeft={'auto'}>
            <AiChatMenu
              onClickOptions={onClickOptions}
              onClickHistory={onClickHistory}
              onClickNewConversation={onClickNewConversation}
              onClickEditPrompt={onClickEditPrompt}
            />
          </Box>
        </Stack>
      </Stack>
    </Box>
  );
};
