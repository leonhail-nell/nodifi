import { Box, Stack, Tab, Tabs, Typography } from '@mui/material';
import { ReactElement } from 'react';
import { Link } from 'react-router';
import { useRouteMatch } from '../../hooks/useRouteMatch';
import { DetailsTab } from '../../types';

export const DetailsTabs = ({ items }: { items: DetailsTab[] }): ReactElement => {
  const { routeMatch: currentTab } = useRouteMatch(items.map((page) => page.route));

  return (
    <Tabs value={currentTab ?? false} variant={'scrollable'} scrollButtons={false} sx={{ width: '100%' }}>
      {items.map((page) => (
        <Tab
          key={page.route}
          value={page.route}
          label={
            <Stack direction={'row'} alignItems={'center'} justifyContent={'between'} spacing={1}>
              {page.icon && <Box component={page.icon} />}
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
