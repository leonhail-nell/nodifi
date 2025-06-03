import { Box, Stack } from '@mui/material';
import { ReactNode } from 'react';

interface ClientExperienceHeroLayoutProps {
  children?: ReactNode;
}

export const ClientExperienceHeroLayout = ({ children = undefined }: ClientExperienceHeroLayoutProps) => {
  return (
    <Stack direction={'row'} height={'100%'}>
      <Box
        width={'30%'}
        sx={(theme) => ({
          backgroundColor: theme.palette.primary.main,
          display: {
            md: 'block',
            xs: 'none',
          },
        })}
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
            background: 'url(/assets/img/login-image.jpg)',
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
        <Stack height="100%" flex={1} alignItems="center" justifyContent="center">
          {children}
        </Stack>
      </Stack>
    </Stack>
  );
};
