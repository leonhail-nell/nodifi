import { Stack, useMediaQuery } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { EnumsApplicationsApplicationFormType } from '@nodifi/types';
import {
  ApplicationHeader,
  PageContainer,
  PageHeader,
  PageLoader,
  useApplication,
  useApplicationTabs,
  useBusinessOrCommercialLayoutRoute,
  useFeatureAccess,
  useRoleTree,
  useValidatedParams,
} from '@nodifi/ui';
import { DetailsTabs, PrimaryBorrowerRequiredPrompt } from '@nodifi/ui/src/components';
import { ReactElement, useMemo } from 'react';
import { Outlet } from 'react-router';

const ApplicationLayout = (): ReactElement => {
  const { application } = useValidatedParams(['application']);
  const applicationTabs = useApplicationTabs();
  const { data: applicationData, isLoading } = useApplication(application);
  const { data: roleTreeData } = useRoleTree(application);
  const { isRoute } = useBusinessOrCommercialLayoutRoute();
  const { isAccessible } = useFeatureAccess();
  const isLargeOrSmaller = useMediaQuery((theme) => theme.breakpoints.down('lg'));

  const isCommercialApplication = useMemo(
    () => applicationData?.applicationFormType === EnumsApplicationsApplicationFormType.Commercial,
    [applicationData?.applicationFormType]
  );

  const addPrimaryEntityPath = useMemo(
    () =>
      isCommercialApplication
        ? paths.applications.application.commercial.enquiry.primaryEntity.create.href(application)
        : paths.applications.application.business.entityStructure.addPrimaryBorrower.href(application),
    [isCommercialApplication, application]
  );

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={false} disableGutters={true} sx={{ maxWidth: '100%', overflowX: 'hidden' }}>
      <PageHeader>
        <ApplicationHeader application={application} />
      </PageHeader>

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
        <DetailsTabs items={applicationTabs} />
      </Stack>

      {isRoute && roleTreeData?.structures.length === 0 ? (
        <Stack width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
          <Stack alignContent={'center'} justifyContent={'center'} width={350}>
            <PrimaryBorrowerRequiredPrompt
              primaryButtonLink={addPrimaryEntityPath}
              showSecondaryButton={isCommercialApplication && isAccessible('commercialSoleTrader')}
              secondaryButtonLink={paths.applications.application.commercial.enquiry.primaryIndividual.create.href(
                application
              )}
            />
          </Stack>
        </Stack>
      ) : (
        <PageContainer disableGutters={false}>
          <Outlet />
        </PageContainer>
      )}
    </PageContainer>
  );
};

export default ApplicationLayout;
