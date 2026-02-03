import EmojiEventsOutlined from '@mui/icons-material/EmojiEventsOutlined';
import EngineeringOutlined from '@mui/icons-material/EngineeringOutlined';
import ExploreOutlined from '@mui/icons-material/ExploreOutlined';
import { Box, Stack, Typography, styled } from '@mui/material';
import { NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import { useApplication, usePrevious, useRouteMatch } from '@nodifi/ui';
import { ReactElement, useEffect, useMemo } from 'react';
import { Link, Outlet, useNavigate, useParams } from 'react-router';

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

const SummaryLayout = (): ReactElement => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const previousStatus = usePrevious(applicationData?.status);

  const tabs = useMemo(() => {
    if (applicationData?.status === NodifiEnumValuesApplicationStatus.New) {
      return [];
    }

    const baseTabs = [
      {
        label: 'Opportunity Summary',
        route: 'opportunity',
        icon: EngineeringOutlined,
      },
      {
        label: 'Enquiry Summary',
        route: 'enquiry',
        icon: ExploreOutlined,
      },
    ];

    if (applicationData?.status === NodifiEnumValuesApplicationStatus.ClosedWon) {
      return [
        {
          label: 'Deal Summary',
          route: 'deal',
          icon: EmojiEventsOutlined,
        },
        ...baseTabs,
      ];
    }

    return baseTabs;
  }, [applicationData?.status]);

  const { routeMatch: currentTab } = useRouteMatch(tabs.map((tab) => tab.route));
  const navigate = useNavigate();

  // Redirect to /summary when the status changes as the tabs are dependent on status
  useEffect(() => {
    if (!applicationData?.status) return;

    const statusChanged = previousStatus !== undefined && previousStatus !== applicationData.status;
    const noMatchedTab = tabs.length > 0 && !currentTab;

    if (statusChanged || noMatchedTab) {
      navigate('../summary', { replace: true });
    }
  }, [applicationData?.status, currentTab, tabs, navigate, previousStatus]);

  return (
    <Stack>
      {tabs.length > 0 && (
        <Stack
          direction="row"
          justifyContent="flex-start"
          sx={(theme) => ({
            backgroundColor: theme.palette.grey[50],
            position: 'sticky',
            top: 0,
            zIndex: 20,
          })}
        >
          {tabs.map((tab) => (
            <Link key={tab.route} to={tab.route} style={{ textDecoration: 'none' }}>
              <StyleTab
                selected={tab.route === currentTab}
                direction="row"
                alignItems="center"
                justifyContent="between"
                spacing={1}
                paddingX={1.5}
              >
                <Box component={tab.icon} color={tab.route === currentTab ? 'inherit' : 'gray'} />
                <Typography textTransform="capitalize" variant="label">
                  {tab.label}
                </Typography>
              </StyleTab>
            </Link>
          ))}
        </Stack>
      )}
      <Outlet />
    </Stack>
  );
};

export default SummaryLayout;
