import { Stack, useMediaQuery } from '@mui/material';
import { applications, applications as paths } from '@nodifi/paths/shared/applications.paths';
import { dashboard } from '@nodifi/paths/shared/dashboard.paths';
import { groups } from '@nodifi/paths/shared/groups.paths';
import { individuals } from '@nodifi/paths/shared/individuals.paths';
import { organisations } from '@nodifi/paths/shared/organisations.paths';
import { EnumsApplicationsApplicationFormType, NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddBusinessToEntityStructureDrawerContainer,
  DetailsPageTitle,
  DetailsTab,
  DetailsTabs,
  groupsTabs,
  Modal,
  PageContainer,
  PageHeader,
  PrimaryBorrowerRequiredPrompt,
  useApplication,
  useApplicationTabs,
  useBusinessOrCommercialLayoutRoute,
  useCurrentUser,
  useFeatureAccess,
  useIndividualTabs,
  useModal,
  useOrganisationTabs,
  usePlatformContext,
  useRoleTree,
  useRouteHandle,
} from '@nodifi/ui';
import { ReactElement, useCallback, useMemo } from 'react';
import { Outlet, useNavigate, useParams } from 'react-router-dom';

const DetailsLayout = (): ReactElement => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { data: applicationData } = useApplication(application);
  const { data: roleTreeData } = useRoleTree(application);
  const { isAfx } = usePlatformContext();
  const { isNewCrm } = useCurrentUser();
  const { isAccessible } = useFeatureAccess();

  const { context, showTabs } = useRouteHandle();
  const isLargeOrSmaller = useMediaQuery((theme) => theme.breakpoints.down('lg'));
  const applicationTabs = useApplicationTabs();
  const individualTabs = useIndividualTabs();
  const organisationTabs = useOrganisationTabs();
  const { isRoute } = useBusinessOrCommercialLayoutRoute();

  const [openBusinessDrawer, closeBusinessDrawer, isBusinessDrawerOpen] = useModal(
    Modal.AddStructureOrganisationDrawer
  );

  const tabs: { [key: string]: DetailsTab[] } = useMemo(
    () => ({
      [applications.applications.path]: applicationTabs,
      [individuals.individuals.path]: individualTabs,
      [organisations.organisations.path]: organisationTabs,
      [groups.groups.path]: groupsTabs,
      [dashboard.dashboard.path]: [
        ...(isAccessible('canAccessBusinessDashboard')
          ? [{ label: 'Business', route: dashboard.dashboard.business.path }]
          : []),
        {
          label: 'Broker',
          route: dashboard.dashboard.broker.path,
        },
        {
          label: 'Introducer',
          route: dashboard.dashboard.introducer.path,
        },
      ],
    }),
    [applicationTabs, individualTabs, isAccessible, organisationTabs]
  );

  const isCommercialApplication = useMemo(
    () => applicationData?.applicationFormType === EnumsApplicationsApplicationFormType.Commercial,
    [applicationData?.applicationFormType]
  );

  const handleBusinessSuccess = useCallback(() => {
    closeBusinessDrawer();
    navigate(paths.applications.application.business.entityStructure.href(application));
  }, [closeBusinessDrawer, navigate, application]);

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
              primaryButtonLink={
                isCommercialApplication
                  ? paths.applications.application.commercial.enquiry.href(application)
                  : undefined
              }
              onButtonClick={!isCommercialApplication ? openBusinessDrawer : undefined}
            />
          </Stack>
        </Stack>
      ) : (
        <Outlet />
      )}

      {application && !isCommercialApplication && (
        <AddBusinessToEntityStructureDrawerContainer
          open={isBusinessDrawerOpen}
          onClose={closeBusinessDrawer}
          application={application}
          partKindId={NodifiEnumKindsPart.Applicant}
          onSuccess={handleBusinessSuccess}
          canAccessCrm={isNewCrm}
        />
      )}
    </PageContainer>
  );
};

export default DetailsLayout;
