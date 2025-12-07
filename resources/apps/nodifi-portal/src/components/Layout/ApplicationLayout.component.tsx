import { Alert, Stack } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { EnumsApplicationsApplicationFormType } from '@nodifi/types';
import {
  ApplicationHeader,
  ApplicationTabs,
  IndividualDetails,
  PageContainer,
  PageHeader,
  PageLoader,
  useApplication,
  useBusinessOrCommercialLayoutRoute,
  useFeatureAccess,
  useRoleTree,
  useValidatedParams,
} from '@nodifi/ui';
import { PrimaryBorrowerRequiredPrompt } from '@nodifi/ui/src/components';
import { ReactElement, useMemo } from 'react';
import { Outlet } from 'react-router';

export const ApplicationLayout = (): ReactElement => {
  const { application } = useValidatedParams(['application']);
  const { data: applicationData, isLoading } = useApplication(application);
  const { data: roleTreeData } = useRoleTree(application);
  const { isRoute } = useBusinessOrCommercialLayoutRoute();
  const { isAccessible } = useFeatureAccess();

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
    <PageContainer disableGutters={false}>
      <PageHeader>
        <ApplicationHeader application={application} />
        {!isCommercialApplication && (
          <IndividualDetails application={application} applicantType={applicationData?.applicantType} />
        )}
        {!!applicationData?.applicationUserContext?.isEditApplicationDisabled && (
          <Alert severity={'info'}>This application is locked and can not been edited at this time.</Alert>
        )}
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
        <Outlet />
      )}
    </PageContainer>
  );
};
