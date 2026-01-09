import { Stack, useMediaQuery } from '@mui/material';
import { applications } from '@nodifi/paths/shared/applications.paths';
import { individuals } from '@nodifi/paths/shared/individuals.paths';
import { organisations } from '@nodifi/paths/shared/organisations.paths';
import {
  DetailsPageTitle,
  DetailsTab,
  DetailsTabs,
  individualsTabs,
  organisationsTabs,
  PageContainer,
  PageHeader,
  useApplicationTabs,
  useRouteHandle,
} from '@nodifi/ui';
import { ReactElement, useMemo } from 'react';
import { Outlet } from 'react-router-dom';

const DetailsLayout = (): ReactElement => {
  const isLargeOrSmaller = useMediaQuery((theme) => theme.breakpoints.down('lg'));
  const applicationTabs = useApplicationTabs();

  const { context } = useRouteHandle();

  const tabs: { [key: string]: DetailsTab[] } = useMemo(
    () => ({
      [applications.applications.path]: applicationTabs,
      [individuals.individuals.path]: individualsTabs,
      [organisations.organisations.path]: organisationsTabs,
    }),
    [applicationTabs]
  );

  return (
    <PageContainer size={false} disableGutters={true} sx={{ maxWidth: '100%', overflowX: 'hidden' }}>
      <PageHeader>
        <DetailsPageTitle />
      </PageHeader>

      {context && (
        <Stack
          direction="row"
          justifyContent="space-between"
          sx={{
            ...(isLargeOrSmaller && { borderTop: 1 }),
            borderBottom: 1,
            borderColor: 'divider',
            backgroundColor: 'white',
          }}
        >
          <DetailsTabs items={tabs[context]} />
        </Stack>
      )}

      <PageContainer disableGutters={false}>
        <Outlet />
      </PageContainer>
    </PageContainer>
  );
};

export default DetailsLayout;
