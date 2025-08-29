import ChevronLeftIcon from '@mui/icons-material/ChevronLeft';
import Star from '@mui/icons-material/Star';
import { Box, IconButton, Stack, Typography } from '@mui/material';

type SidebarPreviewProps = {
  logos?: {
    small?: string;
    large?: string;
  };
  accentColour: string;
  sidebarMainColour: string;
  sidebarContrastColour: string;
  sidebarContrastTextColour: string;
};

export const SidebarPreview = ({
  logos,
  accentColour,
  sidebarMainColour,
  sidebarContrastColour,
  sidebarContrastTextColour,
}: SidebarPreviewProps) => {
  return (
    <Box
      sx={{
        backgroundColor: accentColour,
        height: '310px',
        width: '350px',
        paddingLeft: 5,
        paddingTop: 10,
        position: 'relative',
      }}
    >
      {logos?.small ? (
        <Box
          component={'img'}
          src={logos.small}
          sx={{ position: 'absolute', top: 17, left: 40, height: '46px', width: '46px', borderRadius: '8px' }}
        />
      ) : (
        <Box
          sx={(theme) => ({
            position: 'absolute',
            top: 17,
            left: 40,
            height: '46px',
            width: '46px',
            backgroundColor: theme.palette.grey[500],
            opacity: 0.4,
            borderRadius: 2,
          })}
        />
      )}

      <Box
        sx={{
          backgroundColor: sidebarMainColour,
          height: '100%',
          borderTopLeftRadius: '8px',
          paddingLeft: 4,
          paddingTop: 3,
          paddingRight: 4,
          position: 'relative',
        }}
      >
        <IconButton
          sx={(theme) => ({
            position: 'absolute',
            top: 25,
            left: -23,
            height: '46px',
            width: '46px',
            cursor: 'default',
            backgroundColor: theme.palette.grey[50],
            '&:hover': { backgroundColor: theme.palette.grey[50] },
          })}
        >
          <ChevronLeftIcon sx={{ alignSelf: 'auto', justifySelf: 'center' }} />
        </IconButton>

        <Stack spacing={2}>
          <Box display={'flex'} justifyContent={'center'} alignItems={'center'}>
            {logos?.large ? (
              <Box
                component={'img'}
                src={logos.large}
                sx={{
                  height: '100%',
                  minHeight: '45px',
                  maxHeight: '45px',
                  maxWidth: '200px',
                }}
              />
            ) : (
              <Box
                sx={(theme) => ({
                  height: '45px',
                  width: '200px',
                  backgroundColor: theme.palette.grey[500],
                  opacity: 0.4,
                  borderRadius: 2,
                })}
              />
            )}
          </Box>

          <Stack
            direction={'row'}
            spacing={2}
            sx={{
              p: 2,
              borderRadius: 1,
              backgroundColor: 'transparent',
              color: sidebarContrastTextColour,
              alignItems: 'center',
              justifyContent: 'start',
            }}
          >
            <Star />

            <Typography variant={'h6'} sx={{ fontSize: 14, lineHeight: 0 }}>
              Label
            </Typography>
          </Stack>

          <Stack
            direction={'row'}
            spacing={2}
            sx={{
              p: 2,
              borderRadius: 1,
              backgroundColor: sidebarContrastColour,
              color: sidebarMainColour,
              alignItems: 'center',
              justifyContent: 'start',
            }}
          >
            <Star />

            <Typography variant={'h6'} sx={{ fontSize: 14, lineHeight: 0 }}>
              Label
            </Typography>
          </Stack>
        </Stack>
      </Box>
    </Box>
  );
};
