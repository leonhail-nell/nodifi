import Close from '@mui/icons-material/Close';
import Fullscreen from '@mui/icons-material/Fullscreen';
import FullscreenExit from '@mui/icons-material/FullscreenExit';
import { Box, IconButton, Stack, styled, Typography } from '@mui/material';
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

const StyledFullscreenIcon = styled(IconButton)(({ theme }) => ({
  width: 34,
  height: 34,
  minWidth: 34,
  p: 1,
  background: 'white',
  boxShadow: theme.customShadows.primary,
  borderRadius: 8,
  border: '2px solid white',
}));

const StyledCloseIcon = styled(IconButton)(({ theme }) => ({
  width: 34,
  height: 34,
  minWidth: 34,
  p: 1,
  background: '#DC674A',
  boxShadow: theme.customShadows.primary,
  borderRadius: 8,
  border: `2px solid #E3856E`,
  color: 'white',
  ':hover': {
    backgroundColor: '#DC674A',
  },
}));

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

        <Stack direction={'row'} spacing={0.5} alignItems={'center'} ml={hideTitle ? 'auto' : 0}>
          {isFullscreen ? (
            <StyledFullscreenIcon onClick={onExitFullscreen} color={'primary'}>
              <FullscreenExit fontSize={'small'} />
            </StyledFullscreenIcon>
          ) : (
            <StyledFullscreenIcon onClick={onFullscreen} color={'primary'}>
              <Fullscreen fontSize={'small'} />
            </StyledFullscreenIcon>
          )}

          <StyledCloseIcon onClick={onClose} color={'error'}>
            <Close fontSize={'small'} />
          </StyledCloseIcon>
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
