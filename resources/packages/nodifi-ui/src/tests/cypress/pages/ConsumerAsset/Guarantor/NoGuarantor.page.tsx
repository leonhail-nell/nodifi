import AddOutlinedIcon from '@mui/icons-material/AddOutlined';
import { Button, Stack, Typography } from '@mui/material';
import { useNavigate } from 'react-router-dom';
import { PageContainer, PageContent } from '../../../../../components';

export const NoGuarantor = () => {
  const navigate = useNavigate();

  return (
    <PageContainer size="sm">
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
                onClick={() => navigate('../create/business')}
              >
                Business
              </Button>
              <Button
                variant={'contained'}
                color={'primary'}
                startIcon={<AddOutlinedIcon />}
                onClick={() => navigate('../create/individual')}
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
