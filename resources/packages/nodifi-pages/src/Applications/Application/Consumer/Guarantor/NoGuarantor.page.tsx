import AddOutlinedIcon from '@mui/icons-material/AddOutlined';
import { Button, Stack, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddBusinessToEntityStructureDrawerContainer,
  AddPersonToEntityStructureDrawerContainer,
  Modal,
  PageContainer,
  PageContent,
  useCurrentUser,
  useModal,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { useNavigate } from 'react-router';

const NoGuarantor = () => {
  const { application } = useValidatedParams('application');
  const { isNewCrm } = useCurrentUser();
  const navigate = useNavigate();
  const [openBusinessDrawer, closeBusinessDrawer, isBusinessDrawerOpen] = useModal(
    Modal.AddStructureOrganisationDrawer
  );
  const [openIndividualDrawer, closeIndividualDrawer, isIndividualDrawerOpen] = useModal(
    Modal.AddStructureIndividualDrawer
  );

  const handleBusinessSuccess = useCallback(() => {
    closeBusinessDrawer();
    navigate(paths.applications.application.individual.guarantor.href(application));
  }, [closeBusinessDrawer, navigate, application]);

  const handleIndividualSuccess = useCallback(() => {
    closeIndividualDrawer();
    navigate(paths.applications.application.individual.guarantor.href(application));
  }, [closeIndividualDrawer, navigate, application]);

  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <PageContent width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
        <Stack alignContent={'center'} justifyContent={'center'} width={350}>
          <Stack alignItems={'center'} spacing={2}>
            <Typography variant={'h2'}>No Guarantor Set</Typography>
            <Typography textAlign={'center'}>
              Choose to add either an individual or business entity guarantor.
            </Typography>
            <Stack spacing={2} direction={'row'}>
              <Button
                variant={'contained'}
                color={'primary'}
                startIcon={<AddOutlinedIcon />}
                onClick={openBusinessDrawer}
              >
                Business
              </Button>
              <Button
                variant={'contained'}
                color={'primary'}
                startIcon={<AddOutlinedIcon />}
                onClick={openIndividualDrawer}
              >
                Individual
              </Button>
            </Stack>
          </Stack>
        </Stack>
      </PageContent>

      <AddBusinessToEntityStructureDrawerContainer
        open={isBusinessDrawerOpen}
        onClose={closeBusinessDrawer}
        application={application}
        partKindId={NodifiEnumKindsPart.Guarantor}
        onSuccess={handleBusinessSuccess}
        canAccessCrm={isNewCrm}
      />
      <AddPersonToEntityStructureDrawerContainer
        open={isIndividualDrawerOpen}
        onClose={closeIndividualDrawer}
        application={application}
        partKindId={NodifiEnumKindsPart.Guarantor}
        onSuccess={handleIndividualSuccess}
        canAccessCrm={isNewCrm}
      />
    </PageContainer>
  );
};

export default NoGuarantor;
