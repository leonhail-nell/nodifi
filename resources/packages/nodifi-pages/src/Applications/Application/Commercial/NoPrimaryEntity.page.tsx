import { Stack } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { EnumsApplicationsApplicationFormType, NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddBusinessToEntityStructureDrawerContainer,
  Modal,
  PageContainer,
  PrimaryBorrowerRequiredPrompt,
  useApplication,
  useCurrentUser,
  useModal,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { useNavigate } from 'react-router';

const NoPrimaryEntity = () => {
  const { application } = useValidatedParams(['application']);
  const { data: applicationData } = useApplication(application);
  const navigate = useNavigate();
  const { isNewCrm } = useCurrentUser();

  const isCommercialApplication = useMemo(
    () => applicationData?.applicationFormType === EnumsApplicationsApplicationFormType.Commercial,
    [applicationData?.applicationFormType]
  );

  const [openBusinessDrawer, closeBusinessDrawer, isBusinessDrawerOpen] = useModal(
    Modal.AddStructureOrganisationDrawer
  );

  const handleSuccess = useCallback(() => {
    closeBusinessDrawer();
    navigate(paths.applications.application.business.entityStructure.href(application));
  }, [closeBusinessDrawer, navigate, application]);

  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <Stack width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
        <Stack alignContent={'center'} justifyContent={'center'} width={350}>
          <PrimaryBorrowerRequiredPrompt
            primaryButtonLink={
              isCommercialApplication ? paths.applications.application.commercial.enquiry.href(application) : undefined
            }
            onButtonClick={!isCommercialApplication ? openBusinessDrawer : undefined}
          />
        </Stack>
      </Stack>

      {application && !isCommercialApplication && (
        <AddBusinessToEntityStructureDrawerContainer
          open={isBusinessDrawerOpen}
          onClose={closeBusinessDrawer}
          application={application}
          partKindId={NodifiEnumKindsPart.Applicant}
          onSuccess={handleSuccess}
          canAccessCrm={isNewCrm}
        />
      )}
    </PageContainer>
  );
};

export default NoPrimaryEntity;
