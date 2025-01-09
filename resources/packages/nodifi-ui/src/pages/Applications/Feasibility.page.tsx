import { FeasibilityTable, PageContentActions } from '@/components';
import { Add } from '@mui/icons-material';
import { Button, Stack } from '@mui/material';
import { Link } from 'react-router-dom';

export const Feasibility = () => {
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
