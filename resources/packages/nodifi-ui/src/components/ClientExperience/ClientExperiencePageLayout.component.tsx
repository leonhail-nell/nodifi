import { Box, Stack } from '@mui/material';
import { ReactNode } from 'react';
import { Logo } from '../common/Logo.component';

interface ClientExperiencePageLayoutProps {
  brandLogo?: string;
  removePadding?: boolean;
  sidebarContent?: ReactNode;
  children?: ReactNode;
}

export const ClientExperiencePageLayout = ({
  brandLogo = '',
  removePadding = false,
  sidebarContent = undefined,
  children = undefined,
}: ClientExperiencePageLayoutProps) => {
  return (
    <Stack minHeight="100vh" direction={{ md: 'row', xs: 'column' }}>
      <Box
        sx={(theme) => ({
          width: 78,
          height: '100%',
          backgroundColor: theme.palette.primary.main,
          display: { md: 'block', xs: 'none' },
        })}
      ></Box>

      <Box
        sx={(theme) => ({
          width: 300,
          height: '100%',
          backgroundColor: theme.palette.grey[100],
          display: { md: 'block', xs: 'none' },
        })}
      >
        <Stack height="100%" sx={{ justifyContent: 'space-between', overflowY: 'auto' }}>
          <Stack spacing={3} p={3}>
            {brandLogo && <Logo height={64} src={brandLogo} alt={'Brand logo'} maxWidth={'80%'} mr={'auto'} />}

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
        {brandLogo && <Logo height={64} src={brandLogo} alt={'Brand logo'} maxWidth={'80%'} mr={'auto'} />}
      </Stack>

      <Box height="100%" flex={1} padding={removePadding ? 0 : 3} margin={0} sx={{ overflowY: 'auto' }}>
        {children}
      </Box>
    </Stack>
  );
};
