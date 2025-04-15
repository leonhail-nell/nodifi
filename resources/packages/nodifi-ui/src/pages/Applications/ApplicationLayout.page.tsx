import { Alert, Stack } from '@mui/material';
import { EnumsApplicationsApplicationFormType, NodifiEnumValuesApplicationType } from '@nodifi/types';
import { ReactElement, useMemo } from 'react';
import { Outlet, useParams } from 'react-router-dom';
import {
  ApplicationHeader,
  ApplicationTabs,
  IndividualDetails,
  PageContainer,
  PageHeader,
  PageLoader,
  PrimaryEntityRequiredPrompt,
} from '../../components';
import { useApplication, useBusinessOrCommercialLayoutRoute, useRoleTree } from '../../hooks';

export const ApplicationLayout = (): ReactElement => {
  const { application } = useParams();
  const { data: applicationData, isLoading } = useApplication(application);
  const { data: roleTreeData } = useRoleTree(application);
  const { isRoute } = useBusinessOrCommercialLayoutRoute();

  const addPrimaryEntityPath = useMemo(
    () =>
      applicationData?.applicationFormType === EnumsApplicationsApplicationFormType.Commercial
        ? '/enquiry/primary-entity/create'
        : '/entity-structure/add-primary-borrower',
    [applicationData?.applicationFormType]
  );

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <ApplicationHeader application={application} />
        <IndividualDetails application={application} applicantType={applicationData?.applicantType} />
        {!!applicationData?.applicationUserContext?.isEditApplicationDisabled && (
          <Alert severity={'info'}>This application is locked and can not been edited at this time.</Alert>
        )}

        {!applicationData?.applicationUserContext?.isEditApplicationDisabled &&
          applicationData?.applicationType !== NodifiEnumValuesApplicationType.CommercialLending && (
            <Alert severity={'info'}>
              “Securities” are now called “Purchases” and include the ability to also add insurance or warranty policies
              to the deal either as financed or upfront purchases. Please contact your BSM if you have any questions.
            </Alert>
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
            <PrimaryEntityRequiredPrompt
              description={'Please add a primary entity prior to viewing the application.'}
              linkTo={`./${applicationData?.applicationFormType}${addPrimaryEntityPath}`}
            />
          </Stack>
        </Stack>
      ) : (
        <Outlet />
      )}
    </PageContainer>
  );
};
