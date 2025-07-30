import { Box, Stack } from '@mui/material';
import { AuthFooter } from '@nodifi/ui';
import { Outlet } from 'react-router-dom';

export const AuthenticationLayout = () => {
  return (
    <Stack direction={'row'} height={'100vh'}>
      <Box
        width={'30%'}
        sx={{
          backgroundColor: '#009CDE',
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
          minWidth: '440',
          width: '40%',
        }}
      >
        <Box
          sx={{
            height: '100%',
            width: '100%',
            background: 'url(/assets/img/login-image.jpg)',
            backgroundRepeat: 'no-repeat',
            backgroundColor: '#414141',
            backgroundSize: 'cover',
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
        <AuthFooter
          privacyPolicyLink={'https://lmg.broker/asset/privacy-policy'}
          termsOfUseLink={'https://lmg.broker/asset/terms-and-conditions'}
        />
      </Stack>
    </Stack>
  );
};
