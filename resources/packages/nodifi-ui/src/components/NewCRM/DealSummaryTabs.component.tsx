import { Box, Stack, Tab, Tabs, Typography, styled } from '@mui/material';
import { Link } from 'react-router-dom';
import { useDealSummaryTabs, useRouteMatch } from '../../hooks';

const StyleTab = styled(Stack)<{ selected?: boolean }>(({ theme, selected }) => ({
  boxShadow: selected ? `0px 2px 0px 2px ${theme.palette.grey[100]}` : 'none',
  backgroundColor: selected ? 'white' : 'none',
  cursor: 'pointer',
  borderRadius: 4,
  margin: 8,
  paddingTop: 4,
  paddingBottom: 4,
  color: selected ? 'inherit' : theme.palette.grey[500],
}));

export const DealSummaryTabs = () => {
  const { mainTabs, subTabs } = useDealSummaryTabs();
  const { routeMatch: currentTab } = useRouteMatch(mainTabs.map((page) => page.route));

  return (
    <Stack>
      <Stack direction="row" justifyContent="space-between" sx={{ borderBottom: 1, borderColor: 'divider' }}>
        <Tabs value={currentTab ?? false}>
          {mainTabs.map((page) => (
            <Tab
              key={page.route}
              value={page.route}
              label={
                <Stack direction={'row'} alignItems={'center'} justifyContent={'between'} spacing={2}>
                  {page.icon && <Box component={page.icon} />}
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
      </Stack>
      {subTabs.length > 0 && (
        <Stack
          direction="row"
          justifyContent="flex-start"
          sx={(theme) => ({ backgroundColor: theme.palette.grey[50] })}
        >
          {subTabs.map((sub) => (
            <StyleTab
              key={sub.route}
              selected={sub.route === 'deal-summary'}
              direction={'row'}
              alignItems={'center'}
              justifyContent={'between'}
              spacing={1}
              paddingX={1.5}
            >
              {sub.icon && <Box component={sub.icon} color={sub.route === 'deal-summary' ? 'inherit' : 'gray'} />}
              <Typography textTransform={'capitalize'} variant={'label'}>
                {sub.label}
              </Typography>
            </StyleTab>
          ))}
        </Stack>
      )}
    </Stack>
  );
};
