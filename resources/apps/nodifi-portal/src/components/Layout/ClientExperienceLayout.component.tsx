import { Box, Stack, Typography } from '@mui/material';
import { Logo, ThemeProvider } from '@nodifi/ui';
import { getColorSwatches } from '@nodifi/utils';
import { Outlet, useLoaderData } from 'react-router-dom';
import z from 'zod';

export const ClientExperienceLayout = () => {
  const data = useLoaderData();

  const clientExperienceDetails = z
    .object({
      brandLogo: z.string(),
      brandColour: z.string(),
      brokerName: z.string(),
      brokerEmail: z.string(),
      brokerPhone: z.string(),
      groupName: z.string(),
    })
    .parse(data);

  return (
    <ThemeProvider
      paletteOverride={{
        primary: getColorSwatches(clientExperienceDetails.brandColour),
        secondary: getColorSwatches(clientExperienceDetails.brandColour),
        tertiary: getColorSwatches(clientExperienceDetails.brandColour),
      }}
    >
      <Stack direction={{ md: 'row', xs: 'column' }} minHeight="100vh">
        <Box
          flexGrow={0}
          flexShrink={0}
          flexBasis={78}
          sx={(theme) => ({
            minHeight: '100vh',
            backgroundColor: theme.palette.primary.main,
            display: { md: 'block', xs: 'none' },
          })}
        ></Box>

        <Box
          flexGrow={0}
          flexShrink={0}
          flexBasis={300}
          sx={(theme) => ({
            height: '100vh',
            overflowY: 'auto',
            backgroundColor: theme.palette.grey[100],
            display: { md: 'block', xs: 'none' },
          })}
        >
          <Stack height="100%" sx={{ justifyContent: 'space-between' }}>
            <Stack spacing={4} p={3}>
              {clientExperienceDetails.brandLogo && (
                <Box height={64}>
                  <Logo
                    height={'auto'}
                    src={clientExperienceDetails.brandLogo}
                    alt={'Brand logo'}
                    maxHeight={'100%'}
                    maxWidth={'80%'}
                    mr={'auto'}
                  />
                </Box>
              )}
              <Stack spacing={3}>
                <Stack spacing={0.5}>
                  <Typography variant="body2">{clientExperienceDetails.brokerName}</Typography>
                  <Typography>{clientExperienceDetails.brokerEmail}</Typography>
                  <Typography>{clientExperienceDetails.brokerPhone}</Typography>
                </Stack>
                <Stack spacing={0.5}>
                  <Typography variant="body2">{clientExperienceDetails.groupName}</Typography>
                </Stack>
              </Stack>
            </Stack>
          </Stack>
        </Box>

        <Stack
          spacing={3}
          py={1}
          px={3}
          sx={(theme) => ({
            display: { md: 'none', xs: 'block' },
            position: 'sticky',
            backgroundColor: theme.palette.common.white,
            zIndex: 2,
            top: 0,
          })}
        >
          {clientExperienceDetails.brandLogo && (
            <Box height={32} textAlign={'right'} alignItems={'center'} justifyContent={'center'}>
              <Logo src={clientExperienceDetails.brandLogo} alt={'Brand logo'} height={'auto'} maxHeight={'100%'} />
            </Box>
          )}
        </Stack>

        <Stack
          height={{ sm: 'auto', md: '100vh' }}
          width={'100%'}
          overflow={{ sm: 'visible', md: 'auto' }}
          flexGrow={{ xs: 1, md: 0 }}
        >
          <Outlet />
        </Stack>
      </Stack>
    </ThemeProvider>
  );
};
