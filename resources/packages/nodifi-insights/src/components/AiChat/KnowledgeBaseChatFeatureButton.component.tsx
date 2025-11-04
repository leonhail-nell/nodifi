import MenuOpen from '@mui/icons-material/MenuOpen';
import Send from '@mui/icons-material/Send';
import { Box, Button, Stack, Typography } from '@mui/material';

type KnowledgeBaseChatFeatureButtonProps = {
  onClick?: () => void;
  hasExistingConversation?: boolean;
};

export const KnowledgeBaseChatFeatureButton = ({
  onClick,
  hasExistingConversation,
}: KnowledgeBaseChatFeatureButtonProps) => {
  return (
    <Stack
      direction={'row'}
      spacing={2}
      sx={(theme) => ({
        cursor: 'pointer',
        height: 50,
        border: '2px solid #4E47D1',
        borderRadius: 2.5,
        alignItems: 'center',
        minWidth: 400,
        maxWidth: 600,
        backgroundColor: hasExistingConversation ? theme.palette.primary.main : theme.palette.background.paper,
      })}
      onClick={onClick}
    >
      <Stack
        direction={'row'}
        spacing={1}
        sx={{
          padding: 1.5,
          height: '100%',
          alignItems: 'center',
          backgroundColor: '#1D1A66',
          borderRadius: 2,
        }}
      >
        <Box component={'img'} src={'/assets/img/nodifi-ai-icon.svg'} sx={{ height: '100%' }} />

        <Typography
          sx={{
            fontWeight: 600,
            color: 'white',
          }}
        >
          Nodifi Insights
        </Typography>
      </Stack>

      <Stack direction={'row'} sx={{ alignItems: 'center', flexGrow: 1, paddingRight: 1 }}>
        <Typography
          sx={{
            flexGrow: 1,
            alignSelf: 'center',
            fontSize: 14,
            fontWeight: 500,
            color: hasExistingConversation ? 'white' : 'text.secondary',
            paddingRight: 2,
          }}
        >
          {hasExistingConversation ? 'Continue Conversation' : 'Ask me about lender policies...'}
        </Typography>

        <Button
          type="submit"
          size={'small'}
          sx={(theme) => ({
            height: 34,
            width: 34,
            borderRadius: 2,
            background: 'white',
            boxShadow: theme.customShadows.primary,
            borderStyle: 'solid',
            borderColor: 'white',
            borderWidth: 2,
            border: '2px solid white',
            p: 1,
            minWidth: 'unset',
          })}
        >
          {hasExistingConversation ? (
            <MenuOpen color={'primary'} fontSize={'small'} />
          ) : (
            <Send color={'primary'} fontSize={'small'} />
          )}
        </Button>
      </Stack>
    </Stack>
  );
};
