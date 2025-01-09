import { PageLoader, PrimaryEntityRequiredPrompt } from '@/components';
import { useRoleTree } from '@/hooks';
import { Stack } from '@mui/material';
import { Outlet, useParams } from 'react-router-dom';

export const CommercialApplicationLoader = () => {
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

  return <Outlet />;
};
