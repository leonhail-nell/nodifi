import { Box, Stack, Tab, Tabs, Typography } from '@mui/material';
import { ReactElement } from 'react';
import { Link } from 'react-router';
import { useApplicationTabs } from '../../hooks/useApplicationTabs';
import { useRouteMatch } from '../../hooks/useRouteMatch';

export const ApplicationTabs = (): ReactElement => {
  const applicationTabItems = useApplicationTabs();
  const { routeMatch: currentTab } = useRouteMatch(applicationTabItems.map((page) => page.route));

  return (
    <Tabs value={currentTab ?? false} variant={'scrollable'} scrollButtons={false} sx={{ width: '100%' }}>
      {applicationTabItems.map((page) => (
        <Tab
          key={page.route}
          value={page.route}
          label={
            <Stack direction={'row'} alignItems={'center'} justifyContent={'between'} spacing={2}>
              <Box component={page.icon} />
              <Typography color={'inherit'} textTransform={'capitalize'} variant={'label'}>
                {page.label}
              </Typography>
            </Stack>
          }
          component={Link}
          to={page.route}
        />
      ))}
    </Tabs>
  );
};
