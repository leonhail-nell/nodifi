import { FeasibilityTable, PageContentActions, PageLoader, PrimaryEntityRequiredPrompt } from '@/components';
import { useRoleTree } from '@/hooks';
import { Add } from '@mui/icons-material';
import { Button, Stack } from '@mui/material';
import { Link, useParams } from 'react-router-dom';

export const Feasibility = () => {
  const { application } = useParams();
  const { data, isLoading } = useRoleTree(application);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  if (data?.structures.length === 0) {
    return (
      <Stack width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
        <Stack alignContent={'center'} justifyContent={'center'} width={350}>
          <PrimaryEntityRequiredPrompt
            description={'Please add a primary entity prior to adding feasibility tools.'}
            linkTo={'../commercial-lending/enquiry'}
          />
        </Stack>
      </Stack>
    );
  }

  return (
    <Stack spacing={2}>
      <PageContentActions marginTop={2}>
        <Link to={'../commercial-lending/feasibility/tools'}>
          <Button variant={'contained'} startIcon={<Add />}>
            Tool
          </Button>
        </Link>
      </PageContentActions>

      <FeasibilityTable />
    </Stack>
  );
};
