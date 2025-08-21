import { useChat } from '@ai-sdk/react';
import Send from '@mui/icons-material/Send';
import { Box, Button, CircularProgress, Stack, TextField, Typography } from '@mui/material';
import { DefaultChatTransport, UIMessage } from 'ai';
import { useEffect, useRef, useState } from 'react';
import { getCsrfToken } from '../utils/getCsrfToken';

type AiChatProps = {
  interactionId?: string;
  messageHistory?: UIMessage[];
};

export const AiChat = ({ interactionId, messageHistory = [] }: AiChatProps) => {
  const [input, setInput] = useState('');
  const contentRef = useRef<HTMLDivElement>(null);

  const { messages, sendMessage, status } = useChat({
    messages: messageHistory,
    transport: new DefaultChatTransport({
      api: `/api/v2/insights/interactions/${interactionId}/messages/retrieve-and-converse`,
      headers: {
        'X-XSRF-TOKEN': getCsrfToken(),
      },
      credentials: 'include',
      prepareSendMessagesRequest: ({ messages }) => {
        const message = messages[messages.length - 1].parts[0];
        return {
          body: {
            content: message.type === 'text' ? message.text : '',
          },
        };
      },
    }),
  });

  useEffect(() => {
    if (contentRef.current) {
      contentRef.current.scrollTo({
        top: contentRef.current.scrollHeight,
        behavior: 'smooth',
      });
    }
  }, [messages]);

  return (
    <Stack spacing={2} height={'100%'} overflow={'hidden'}>
      <Stack
        spacing={2}
        height={'100%'}
        sx={{
          backgroundColor: '#f8f9fc',
          borderColor: '#D4DAED',
          borderStyle: 'solid',
          borderWidth: '1px',
          borderRadius: 1,
          padding: 2,
        }}
      >
        <Stack direction={'row'} alignItems={'center'} spacing={1}>
          <Box sx={{ width: '40px', height: '40px' }}>
            <Box component={'img'} src={'/assets/img/nodifi-ai-icon.svg'} sx={{ width: '100%', height: '100%' }} />
          </Box>

          <Stack>
            <Typography
              sx={{
                color: '#4658CB',
                fontFamily: 'Rubik',
                fontSize: '20px',
                fontWeight: 500,
              }}
            >
              Nodifi Intelligence
            </Typography>

            <Typography variant={'body2'}>Interaction: {interactionId}</Typography>
          </Stack>
        </Stack>

        <Stack spacing={2} height={'100%'} overflow={'auto'} ref={contentRef}>
          <Box color={'#4658CB'} marginRight={8} fontFamily={'Rubik'}>
            Describe the lending scenario you want to find a lender for.
          </Box>

          {messages.map((message) => (
            <Box key={message.id}>
              {message.role === 'user'
                ? message.parts.map(
                    (part, index) =>
                      part.type === 'text' && (
                        <Box
                          key={index}
                          padding={1.5}
                          sx={(theme) => ({
                            backgroundColor: theme.palette.grey[200],
                            borderRadius: 1,
                            marginLeft: 3,
                            whiteSpace: 'pre-wrap',
                            wordBreak: 'break-word',
                          })}
                        >
                          {part.text}
                        </Box>
                      )
                  )
                : undefined}
              {message.role === 'assistant'
                ? message.parts.map(
                    (part, index) =>
                      part.type === 'text' && (
                        <Stack
                          spacing={2}
                          key={index}
                          color={'#4658CB'}
                          marginRight={8}
                          fontFamily={'Rubik'}
                          sx={{
                            whiteSpace: 'pre-wrap',
                            wordBreak: 'break-word',
                          }}
                        >
                          {part.text}
                        </Stack>
                      )
                  )
                : null}
            </Box>
          ))}
          {status === 'submitted' && (
            <Box sx={{ height: '75px', width: '75px', padding: 2 }}>
              <CircularProgress />
            </Box>
          )}
        </Stack>

        <Box
          component={'form'}
          onSubmit={(e) => {
            e.preventDefault();
            if (input.trim()) {
              sendMessage({ text: input });
              setInput('');
            }
          }}
        >
          <Stack spacing={2}>
            <TextField
              fullWidth
              value={input}
              onChange={(e) => setInput(e.target.value)}
              disabled={status !== 'ready'}
              placeholder="Your message..."
              multiline
              rows={3}
              sx={{
                backgroundColor: 'white',
              }}
            />

            <Stack direction={'row'} justifyContent={'flex-end'}>
              <Button
                type="submit"
                variant={'light'}
                disabled={status !== 'ready'}
                sx={{ paddingLeft: 0, paddingRight: 0, minWidth: 40, backgroundColor: '#EBE7F8' }}
              >
                <Send sx={{ color: '#4658CB' }} />
              </Button>
            </Stack>
          </Stack>
        </Box>
      </Stack>
    </Stack>
  );
};
