import { ApplicationHeader, IndividualDetails, PageContainer, PageContent, PageHeader, PageLoader } from '@/components';
import { enablementPages } from '@/constants';
import { useApplication, useFeatureAccess, useRouteMatch } from '@/hooks';
import { ApplicationError, getApplicationType } from '@/utils';
import { Box, Stack, Tab, Tabs, Typography } from '@mui/material';
import { ReactElement, useState } from 'react';
import { Link, Outlet, useParams } from 'react-router-dom';

export const ApplicationLayout = (): ReactElement => {
  const { application } = useParams();
  const { data: applicationData, isLoading } = useApplication(application);
  const { routeMatch } = useRouteMatch(enablementPages.map((page) => page.route));
  const { isAccessible } = useFeatureAccess();

  if (!isAccessible('enablementV2')) {
    throw new ApplicationError('', { status: 404 });
  }

  const [currentTab, setCurrentTab] = useState<string | false>(routeMatch || false);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <ApplicationHeader application={application} />
        <IndividualDetails application={application} applicationType={applicationData?.applicationType} />
      </PageHeader>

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
                applicationData?.applicationType &&
                page.applicationType.includes(getApplicationType(applicationData?.applicationType))
            )
            .map((page) => (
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
      </Stack>

      <PageContent>
        <Outlet />
      </PageContent>
    </PageContainer>
  );
};
