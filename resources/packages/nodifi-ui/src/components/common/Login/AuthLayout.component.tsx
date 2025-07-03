import { Box, Stack, useTheme } from '@mui/material';
import { Outlet } from 'react-router-dom';

export const AuthLayout = () => {
  const theme = useTheme();

  return (
    <Stack direction={'row'} height={'100%'}>
      <Box
        width={'30%'}
        sx={{
          backgroundColor: theme.palette.tertiary.main,
          display: {
            md: 'block',
            xs: 'none',
          },
        }}
      />

      <Box
        className="hero-image-clip-path"
        sx={{
          position: 'absolute',
          left: '64px',
          top: '64px',
          zIndex: 1000,
          display: {
            lg: 'block',
            xs: 'none',
          },
          height: 'calc(100vh - 128px)',
          minWidth: '450px',
          width: '40%',
        }}
      >
        <Box
          sx={{
            height: '100%',
            width: '100%',
            background: `url(${theme.palette.branding.introducerPortalHeroImage})`,
            backgroundSize: 'cover',
            backgroundPosition: 'center',
          }}
        />
      </Box>

      <Box
        sx={{
          display: {
            lg: 'block',
            xs: 'none',
          },
          width: '15%',
        }}
      />

      <Stack
        direction={'column'}
        justifyContent={'center'}
        alignItems={'center'}
        flex={1}
        paddingX={13}
        sx={{
          paddingX: {
            md: 14,
            sm: 8,
            xs: 4,
          },
        }}
      >
        <Outlet />
      </Stack>
    </Stack>
  );
};
