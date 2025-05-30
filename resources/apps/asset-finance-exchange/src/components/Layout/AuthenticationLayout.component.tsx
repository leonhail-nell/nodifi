import { Box, Stack, styled, Typography } from '@mui/material';
import { AuthFooter } from '@nodifi/ui';
import { Outlet } from 'react-router-dom';

const HighlightedLineTypography = styled(Typography)(() => ({
  display: 'inline',
  backgroundColor: 'transparent',
  boxDecorationBreak: 'clone',
  WebkitBoxDecorationBreak: 'clone',
  '& .highlight': {
    backgroundColor: '#53BC77',
    lineHeight: '78px',
    padding: '8px 20px',
    borderRadius: '4px',
    fontSize: '48px',
    fontWeight: '700',
    boxDecorationBreak: 'clone',
  },
}));

export const AuthenticationLayout = () => {
  return (
    <Stack direction={'row'} height={'100vh'}>
      <Box
        width={'30%'}
        sx={{
          backgroundColor: '#072221',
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
            background: 'url(/assets/img/afx-login-image.png)',
            backgroundRepeat: 'no-repeat',
            backgroundColor: '#414141',
            backgroundPosition: 'bottom',
          }}
        >
          <Stack
            direction={'column'}
            justifyContent={'center'}
            alignItems={'flex-start'}
            height={'50%'}
            padding={10}
            spacing={2}
          >
            <Typography color={'#fff'} sx={{ fontSize: '56px', fontWeight: '700', lineHeight: '56px' }}>
              One platform to connect you with
            </Typography>
            <div>
              <HighlightedLineTypography>
                <span className={'highlight'}>trusted referral partners.</span>
              </HighlightedLineTypography>
            </div>
          </Stack>
        </Box>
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
        <AuthFooter privacyPolicyLink={'https://assetfinanceexchange.com.au/privacy-policy/'} />
      </Stack>
    </Stack>
  );
};
