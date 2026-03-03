import { NavigationBack } from '@/components/common/NavigationBack.component';
import AddOutlinedIcon from '@mui/icons-material/AddOutlined';
import { Button, Stack, Typography } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddBusinessToEntityStructureDrawerContainer,
  AddPersonToEntityStructureDrawerContainer,
  Modal,
  PageContainer,
  PageContent,
  PageHeader,
  useModal,
  useNavigation,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { useNavigate } from 'react-router-dom';

const NoGuarantor = () => {
  const navigate = useNavigate();
  const { application } = useValidatedParams(['application']);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.application.individual.href(application)),
    navigateLabel: 'Application',
  });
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
    <PageContainer disableGutters={false} size={'md'}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />
      </PageHeader>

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
      />
      <AddPersonToEntityStructureDrawerContainer
        open={isIndividualDrawerOpen}
        onClose={closeIndividualDrawer}
        application={application}
        partKindId={NodifiEnumKindsPart.Guarantor}
        onSuccess={handleIndividualSuccess}
      />
    </PageContainer>
  );
};

export default NoGuarantor;
