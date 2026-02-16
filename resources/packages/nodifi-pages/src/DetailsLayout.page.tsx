import { Stack, useMediaQuery } from '@mui/material';
import { applications, applications as paths } from '@nodifi/paths/shared/applications.paths';
import { deals } from '@nodifi/paths/shared/deals.paths';
import { groups } from '@nodifi/paths/shared/groups.paths';
import { individuals } from '@nodifi/paths/shared/individuals.paths';
import { organisations } from '@nodifi/paths/shared/organisations.paths';
import { EnumsApplicationsApplicationFormType } from '@nodifi/types';
import {
  DetailsPageTitle,
  DetailsTab,
  DetailsTabs,
  groupsTabs,
  PageContainer,
  PageHeader,
  PrimaryBorrowerRequiredPrompt,
  useApplication,
  useApplicationTabs,
  useBusinessOrCommercialLayoutRoute,
  useIndividualTabs,
  useOrganisationTabs,
  usePlatformContext,
  useRoleTree,
  useRouteHandle,
} from '@nodifi/ui';
import { ReactElement, useMemo } from 'react';
import { Outlet, useParams } from 'react-router-dom';

const DetailsLayout = (): ReactElement => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const { data: roleTreeData } = useRoleTree(application);
  const { isAfx } = usePlatformContext();

  const { context, showTabs } = useRouteHandle();
  const isLargeOrSmaller = useMediaQuery((theme) => theme.breakpoints.down('lg'));
  const applicationTabs = useApplicationTabs();
  const individualTabs = useIndividualTabs();
  const organisationTabs = useOrganisationTabs();
  const { isRoute } = useBusinessOrCommercialLayoutRoute();

  const tabs: { [key: string]: DetailsTab[] } = useMemo(
    () => ({
      [applications.applications.path]: applicationTabs,
      [individuals.individuals.path]: individualTabs,
      [organisations.organisations.path]: organisationTabs,
      [groups.groups.path]: groupsTabs,
      [deals.deals.path]: applicationTabs,
    }),
    [applicationTabs, individualTabs, organisationTabs]
  );

  const isCommercialApplication = useMemo(
    () => applicationData?.applicationFormType === EnumsApplicationsApplicationFormType.Commercial,
    [applicationData?.applicationFormType]
  );

  const addPrimaryEntityPath = useMemo(
    () =>
      isCommercialApplication
        ? paths.applications.application.commercial.enquiry.primaryEntity.create.href(application || '')
        : paths.applications.application.business.entityStructure.addPrimaryBorrower.href(application),
    [isCommercialApplication, application]
  );

  return (
    <PageContainer size={false} disableGutters={true} sx={{ maxWidth: '100%', overflowX: 'hidden', pt: isAfx ? 3 : 0 }}>
      <PageHeader>
        <DetailsPageTitle />
      </PageHeader>

      {context && showTabs && (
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

      {isRoute && roleTreeData?.structures.length === 0 ? (
        <Stack width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
          <Stack alignContent={'center'} justifyContent={'center'} width={350}>
            <PrimaryBorrowerRequiredPrompt
              primaryButtonLink={addPrimaryEntityPath}
              showSecondaryButton={isCommercialApplication}
              secondaryButtonLink={paths.applications.application.commercial.enquiry.primaryIndividual.create.href(
                application || ''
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

export default DetailsLayout;
