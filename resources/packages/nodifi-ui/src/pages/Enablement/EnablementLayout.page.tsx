import { PageContainer } from '@/components';
import { enablementPages } from '@/constants';
import { useApplication, useFeatureAccess, useRouteMatch } from '@/hooks';
import { ApplicationError, getApplicationType } from '@/utils';
import { Box, Stack, Tab, Tabs, Typography } from '@mui/material';
import { ReactElement, useState } from 'react';
import { Link, Outlet, useParams } from 'react-router-dom';

export const EnablementLayout = (): ReactElement => {
  const { application } = useParams();
  const { data } = useApplication(application);
  const { routeMatch } = useRouteMatch(enablementPages.map((page) => page.route));
  const { isAccessible } = useFeatureAccess();

  if (!isAccessible('enablementV2')) {
    throw new ApplicationError('', { status: 404 });
  }

  const [currentTab, setCurrentTab] = useState<string | false>(routeMatch || false);

  return (
    <Stack direction="column" height={'100%'}>
      <Stack
        direction="row"
        justifyContent="space-between"
        sx={{
          borderBottom: 1,
          borderColor: 'divider',
          backgroundColor: 'white',
        }}
      >
        <Tabs value={currentTab} onChange={(_, value) => setCurrentTab(value)}>
          {enablementPages
            .filter(
              (page) =>
                data?.applicationType && page.applicationType.includes(getApplicationType(data?.applicationType))
            )
            .map((page) => (
              <Tab
                key={page.route}
                value={page.route}
                label={
                  <Stack direction={'row'} alignItems={'center'} justifyContent={'between'} spacing={2}>
                    <Box component={page.icon} />
                    <Typography color={'inherit'} textTransform={'capitalize'}>
                      {page.label}
                    </Typography>
                  </Stack>
                }
                component={Link}
                to={page.route}
              />
            ))}
        </Tabs>
      </Stack>

      <PageContainer sx={{ my: 2 }} disableGutters={false}>
        <Outlet />
      </PageContainer>
    </Stack>
  );
};
