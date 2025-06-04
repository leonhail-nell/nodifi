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
    <Stack height="100vh" direction={{ lg: 'row', xs: 'column' }}>
      <Box
        sx={(theme) => ({
          width: 78,
          height: '100%',
          backgroundColor: theme.palette.primary.main,
          display: { lg: 'block', xs: 'none' },
        })}
      ></Box>

      <Box
        sx={{
          width: 300,
          height: '100%',
          backgroundColor: '#F5F5F5',
          display: { lg: 'block', xs: 'none' },
        }}
      >
        <Stack height="100%" sx={{ justifyContent: 'space-between' }}>
          <Stack spacing={3} margin={3}>
            {brandLogo && <Logo src={brandLogo} alt={'Brand logo'} maxWidth={260} />}

            {sidebarContent}
          </Stack>
        </Stack>
      </Box>

      <Stack
        spacing={3}
        margin={3}
        sx={{
          display: { lg: 'none', xs: 'block' },
        }}
      >
        {brandLogo && <Logo src={brandLogo} alt={'Brand logo'} maxWidth={260} />}
      </Stack>

      <Box height="100%" flex={1} padding={removePadding ? 0 : 3} margin={0}>
        {children}
      </Box>
    </Stack>
  );
};
