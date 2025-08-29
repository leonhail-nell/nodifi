import { Box, ButtonProps, Stack } from '@mui/material';
import { ReactNode } from 'react';
import { Logo } from '../common/Logo.component';
import { NavigationBack } from '../common/Navigation/NavigationBack.component';

interface ClientExperiencePageLayoutProps {
  brandLogo?: string;
  removePadding?: boolean;
  sidebarContent?: ReactNode;
  children?: ReactNode;
  showNavigationBack?: boolean;
  backButtonProps?: ButtonProps;
}

export const ClientExperiencePageLayout = ({
  brandLogo = '',
  removePadding = false,
  sidebarContent = undefined,
  children = undefined,
  showNavigationBack,
  backButtonProps,
}: ClientExperiencePageLayoutProps) => {
  return (
    <Stack direction={{ md: 'row', xs: 'column' }}>
      <Box
        sx={(theme) => ({
          width: 78,
          minHeight: '100vh',
          backgroundColor: theme.palette.primary.main,
          display: { md: 'block', xs: 'none' },
        })}
      ></Box>

      <Box
        sx={(theme) => ({
          width: 300,
          minHeight: '100vh',
          backgroundColor: theme.palette.grey[100],
          display: { md: 'block', xs: 'none' },
        })}
      >
        <Stack height="100%" sx={{ justifyContent: 'space-between' }}>
          <Stack spacing={3} p={3}>
            {brandLogo && (
              <Box height={64}>
                <Logo
                  height={'auto'}
                  src={brandLogo}
                  alt={'Brand logo'}
                  maxHeight={'100%'}
                  maxWidth={'80%'}
                  mr={'auto'}
                />
              </Box>
            )}
            {sidebarContent}
          </Stack>
        </Stack>
      </Box>

      <Stack
        spacing={3}
        p={3}
        sx={{
          display: { md: 'none', xs: 'block' },
        }}
      >
        {brandLogo && (
          <Stack
            direction={'row'}
            justifyContent={showNavigationBack ? 'space-between' : 'flex-end'}
            alignItems={'center'}
          >
            {showNavigationBack && <NavigationBack buttonProps={{ variant: 'text', ...backButtonProps }} />}
            <Box height={32} textAlign={'right'} alignItems={'center'} justifyContent={'center'}>
              <Logo src={brandLogo} alt={'Brand logo'} height={'auto'} maxHeight={'100%'} />
            </Box>
          </Stack>
        )}
      </Stack>

      <Box height="auto" flex={1} p={removePadding ? 0 : 3} m={0}>
        {children}
      </Box>
    </Stack>
  );
};
