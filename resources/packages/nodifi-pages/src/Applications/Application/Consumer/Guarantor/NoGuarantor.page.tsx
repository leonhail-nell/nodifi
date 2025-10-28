import AddOutlinedIcon from '@mui/icons-material/AddOutlined';
import { Button, Stack, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { PageContainer, PageContent } from '@nodifi/ui';
import { useNavigate, useParams } from 'react-router-dom';

const NoGuarantor = () => {
  const { application } = useParams();
  const navigate = useNavigate();

  return (
    <PageContainer size="sm" disableGutters={false}>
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

export default NoGuarantor;
