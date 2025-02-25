import { useRouteMatch } from '@/hooks';
import { ApplicationTab } from '@/types';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import FeedOutlined from '@mui/icons-material/FeedOutlined';
import { Box, Stack, Tab, Tabs, Typography } from '@mui/material';
import { ReactElement, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';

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
  const { routeMatch } = useRouteMatch(creditPaperTabItems.map((page) => page.route));
  const [currentTab, setCurrentTab] = useState<string | false>(routeMatch || false);

  return (
    <Tabs value={currentTab} onChange={(_, value) => setCurrentTab(value)}>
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
