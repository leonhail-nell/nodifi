import {
  ApplicationHeader,
  ApplicationTabs,
  IndividualDetails,
  PageContainer,
  PageHeader,
  PageLoader,
  PrimaryEntityRequiredPrompt,
} from '@/components';
import { useApplication, useBusinessOrCommercialLayoutRoute, useRoleTree } from '@/hooks';
import { resolveApplicationPath } from '@/utils';
import { Stack } from '@mui/material';
import { ReactElement } from 'react';
import { Outlet, useParams } from 'react-router-dom';

export const ApplicationLayout = (): ReactElement => {
  const { application } = useParams();
  const { data: applicationData, isLoading } = useApplication(application);
  const { data: roleTreeData } = useRoleTree(application);
  const { isRoute } = useBusinessOrCommercialLayoutRoute();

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

      {isRoute && roleTreeData?.structures.length === 0 ? (
        <Stack width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
          <Stack alignContent={'center'} justifyContent={'center'} width={350}>
            <PrimaryEntityRequiredPrompt
              description={'Please add a primary entity prior to viewing the application.'}
              linkTo={`./${resolveApplicationPath(applicationData)}/enquiry/primary-entity/create`}
            />
          </Stack>
        </Stack>
      ) : (
        <Outlet />
      )}
    </PageContainer>
  );
};
