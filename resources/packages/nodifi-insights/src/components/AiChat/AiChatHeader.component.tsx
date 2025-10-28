import Close from '@mui/icons-material/Close';
import Fullscreen from '@mui/icons-material/Fullscreen';
import FullscreenExit from '@mui/icons-material/FullscreenExit';
import { Box, IconButton, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { TypeOfNodifiBrokerBibleEnumsApplicationType } from '../../../../nodifi-types/src';

type AiChatHeaderProps = {
  applicationType?: TypeOfNodifiBrokerBibleEnumsApplicationType;
  isFullscreen: boolean;
  onFullscreen: () => void;
  onExitFullscreen: () => void;
  onClose: () => void;
  hideTitle?: boolean;
};

export const AiChatHeader = ({
  isFullscreen,
  onFullscreen,
  onExitFullscreen,
  onClose,
  applicationType,
  hideTitle = false,
}: AiChatHeaderProps) => {
  return (
    <Stack>
      <Stack direction={'row'} alignItems={'center'} spacing={1}>
        {!hideTitle && (
          <>
            <Box sx={{ width: '24px', height: '24px' }}>
              <Box component={'img'} src={'/assets/img/nodifi-ai-icon.svg'} sx={{ width: '100%', height: '100%' }} />
            </Box>

            <Typography
              sx={(theme) => ({
                flexGrow: 1,
                fontSize: '20px',
                fontWeight: 600,
                color: theme.palette.primary.main,
              })}
            >
              Nodifi Insights
            </Typography>
          </>
        )}

        <Stack direction={'row'} spacing={1} alignItems={'center'} ml={hideTitle ? 'auto' : 0}>
          {isFullscreen ? (
            <IconButton onClick={onExitFullscreen}>
              <FullscreenExit />
            </IconButton>
          ) : (
            <IconButton onClick={onFullscreen}>
              <Fullscreen />
            </IconButton>
          )}

          <IconButton onClick={onClose}>
            <Close />
          </IconButton>
        </Stack>
      </Stack>

      {applicationType && (
        <Box>
          <Typography variant={'small'}>{t(`knowledgeBase:applicationType.${applicationType}`)}</Typography>
        </Box>
      )}
    </Stack>
  );
};
