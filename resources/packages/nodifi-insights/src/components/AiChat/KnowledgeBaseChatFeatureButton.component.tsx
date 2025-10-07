import Send from '@mui/icons-material/Send';
import { Box, Button, Stack, Typography } from '@mui/material';
import { AiBoxShadow, AiGradient } from '../../constants/insights';

type KnowledgeBaseChatFeatureButtonProps = {
  onClick?: () => void;
};

export const KnowledgeBaseChatFeatureButton = ({ onClick }: KnowledgeBaseChatFeatureButtonProps) => {
  return (
    <Stack
      direction={'row'}
      spacing={2}
      sx={{
        cursor: 'pointer',
        height: 50,
        border: '2px solid #4E47D1',
        borderRadius: 2,
        alignItems: 'center',
        maxWidth: 500,
      }}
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
          borderTopRightRadius: 8,
          borderBottomRightRadius: 8,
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
            color: 'text.secondary',
          }}
        >
          Ask me about lender policies...
        </Typography>

        <Button
          type="submit"
          size={'small'}
          sx={{
            height: 34,
            width: 34,
            borderRadius: 2,
            background: AiGradient.background,
            boxShadow: AiBoxShadow.primary,
            borderStyle: 'solid',
            borderColor: 'white',
            borderWidth: 2,
            border: '2px solid white',
            p: 1,
            minWidth: 'unset',
          }}
        >
          <Send color={'primary'} fontSize={'small'} />
        </Button>
      </Stack>
    </Stack>
  );
};
