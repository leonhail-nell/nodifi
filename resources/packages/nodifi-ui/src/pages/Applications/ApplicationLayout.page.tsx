import {
  ApplicationHeader,
  ApplicationTabs,
  IndividualDetails,
  PageContainer,
  PageHeader,
  PageLoader,
} from '@/components';
import { useApplication } from '@/hooks';
import { Stack } from '@mui/material';
import { ReactElement } from 'react';
import { Outlet, useParams } from 'react-router-dom';

export const ApplicationLayout = (): ReactElement => {
  const { application } = useParams();
  const { data: applicationData, isLoading } = useApplication(application);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <ApplicationHeader application={application} />
        <IndividualDetails application={application} applicantType={applicationData?.applicantType} />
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
        <ApplicationTabs />
      </Stack>

      <Outlet />
    </PageContainer>
  );
};
