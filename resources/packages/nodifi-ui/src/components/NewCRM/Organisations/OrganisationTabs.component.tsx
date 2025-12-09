import { Box, Stack, Tab, Tabs, Typography } from '@mui/material';
import { Link } from 'react-router-dom';
import { OrganisationsTabs } from '../../../constants';
import { useRouteMatch } from '../../../hooks';

export const OrganisationTabs = () => {
  const { routeMatch: currentTab } = useRouteMatch(OrganisationsTabs.map((page) => page.route));

  return (
    <Tabs value={currentTab ?? false}>
      {OrganisationsTabs.map((page) => (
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
          to={`../${page.route}`}
        />
      ))}
    </Tabs>
  );
};
