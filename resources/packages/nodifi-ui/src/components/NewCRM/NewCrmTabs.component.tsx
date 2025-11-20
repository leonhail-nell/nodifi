import { Box, Stack, Tab, Tabs, Typography } from '@mui/material';
import { Link } from 'react-router-dom';
import { IndividualsTabs } from '../../constants';
import { useRouteMatch } from '../../hooks/useRouteMatch';

export const NewCrmTabs = () => {
  const { routeMatch: currentTab } = useRouteMatch(IndividualsTabs.map((page) => page.route));

  return (
    <Tabs value={currentTab ?? false}>
      {IndividualsTabs.map((page) => (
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
