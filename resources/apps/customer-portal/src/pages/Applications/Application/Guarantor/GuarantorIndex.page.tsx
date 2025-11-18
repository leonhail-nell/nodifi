import { NavigationBack } from '@/components/common/NavigationBack.component';
import AddOutlinedIcon from '@mui/icons-material/AddOutlined';
import { Button, Stack, Typography } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  PageContainer,
  PageContent,
  PageHeader,
  useGuarantorRoleTree,
  useNavigation,
  useValidatedParams,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { redirect, useNavigate } from 'react-router-dom';

const GuarantorIndex = () => {
  const navigate = useNavigate();
  const { application } = useValidatedParams(['application']);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.application.individual.href(application)),
    navigateLabel: 'Application',
  });
  const { data: roleTree, isLoading } = useGuarantorRoleTree(application);

  const hasExistingGuarantors = useMemo(() => {
    return (roleTree?.structures.length ?? 0) > 0;
  }, [roleTree]);

  if (!isLoading && hasExistingGuarantors) {
    redirect(
      paths.applications.application.individual.guarantor.roleTree.structure.href(
        application,
        roleTree?.structures.at(0)?.id || ''
      )
    );
  }

  return (
    <PageContainer disableGutters={false} size={'md'}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />
      </PageHeader>

      <PageContent width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
        <Stack alignContent={'center'} justifyContent={'center'} width={350}>
          <Stack alignItems={'center'} spacing={2}>
            <Typography variant="h2">No Guarantor Set</Typography>
            <Typography textAlign={'center'}>
              Choose to add either an individual or business entity guarantor.
            </Typography>
            <Stack spacing={2} direction={'row'}>
              <Button
                variant={'contained'}
                color={'primary'}
                startIcon={<AddOutlinedIcon />}
                onClick={() =>
                  navigate(paths.applications.application.individual.guarantor.create.business.href(application))
                }
              >
                Business
              </Button>
              <Button
                variant={'contained'}
                color={'primary'}
                startIcon={<AddOutlinedIcon />}
                onClick={() =>
                  navigate(paths.applications.application.individual.guarantor.create.individual.href(application))
                }
              >
                Individual
              </Button>
            </Stack>
          </Stack>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default GuarantorIndex;
