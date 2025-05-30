import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import FeedOutlined from '@mui/icons-material/FeedOutlined';
import { Box, Stack, Tab, Tabs, Typography } from '@mui/material';
import { ReactElement, useMemo } from 'react';
import { Link } from 'react-router-dom';
import { useRouteMatch } from '../../hooks/useRouteMatch';
import { ApplicationTab } from '../../types';

export const CreditPaperTabs = (): ReactElement => {
  const creditPaperTabItems: ApplicationTab[] = useMemo(() => {
    return [
      {
        label: 'Content',
        route: 'edit',
        icon: FeedOutlined,
      },
      {
        label: 'Export',
        route: 'export',
        icon: DescriptionOutlined,
      },
    ];
  }, []);
  const { routeMatch: currentTab } = useRouteMatch(creditPaperTabItems.map((page) => page.route));

  return (
    <Tabs value={currentTab ?? false}>
      {creditPaperTabItems.map((page) => (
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
