import AspectRatio from '@mui/icons-material/AspectRatio';
import MenuOpen from '@mui/icons-material/MenuOpen';
import ViewSidebarOutlined from '@mui/icons-material/ViewSidebarOutlined';
import { Box, Stack, Typography } from '@mui/material';
import { RadioButton, RadioButtonField } from '@nodifi/ui';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { KnowledgeBaseChatLayout } from '../../constants/insights';
import { useKnowledgeBaseChat } from '../../providers/KnowledgeBaseChatProvider';

export const AiChatWelcomeScreen = () => {
  const { handleFullscreen, handleClose, handleExitFullscreen, isFullscreen, handleSetSeenWelcome, layout } =
    useKnowledgeBaseChat();

  const { control } = useForm({
    defaultValues: {
      defaultState: layout,
    },
  });

  const handleChange = useCallback(
    (value: string) => {
      switch (value) {
        case KnowledgeBaseChatLayout.Fullscreen:
          handleFullscreen();
          break;
        case KnowledgeBaseChatLayout.SideBySide:
          handleExitFullscreen();
          break;
        case KnowledgeBaseChatLayout.Minimised:
          handleClose();
          handleSetSeenWelcome();
          break;
      }
    },
    [handleClose, handleExitFullscreen, handleSetSeenWelcome, handleFullscreen]
  );

  return (
    <Box>
      <Box sx={{ width: '64px', height: '64px' }} marginBottom={5}>
        <Box component={'img'} src={'/assets/img/nodifi-ai-icon.svg'} sx={{ width: '100%', height: '100%' }} />
      </Box>

      <Stack spacing={1} marginBottom={5}>
        <Stack direction={'row'} alignItems={'center'} spacing={1}>
          <Typography variant={'h3'} fontWeight={300}>
            Asset Knowledge
          </Typography>
          <Typography variant={'h3'} fontWeight={400} color={'#D8BC79'}>
            X
          </Typography>
          <Typography variant={'h3'} fontWeight={700}>
            Nodifi Insights
          </Typography>
        </Stack>

        <Typography fontWeight={400} color={'text.secondary'}>
          Instant access to Knowledge so you can close deals faster, stay compliant, and empower your clients.
        </Typography>
      </Stack>

      <Stack spacing={1}>
        <Stack spacing={1} direction={'column'}>
          <RadioButtonField
            control={control}
            name="defaultState"
            onChange={handleChange}
            sx={{
              direction: isFullscreen ? 'row' : 'column',
              width: '100%',
            }}
          >
            <RadioButton value={KnowledgeBaseChatLayout.Fullscreen} title="Fullscreen Chat" endIcon={<AspectRatio />} />

            <RadioButton
              value={KnowledgeBaseChatLayout.SideBySide}
              title="Side by Side"
              endIcon={<ViewSidebarOutlined />}
            />

            <RadioButton value={KnowledgeBaseChatLayout.Minimised} title="Minimised Chat" endIcon={<MenuOpen />} />
          </RadioButtonField>
        </Stack>

        <Typography variant={'small'}>
          Choose how you would like to interact with Asset Knowledge and Nodifi insights, you can change your preference
          later by going to preferences{' '}
        </Typography>
      </Stack>
    </Box>
  );
};
